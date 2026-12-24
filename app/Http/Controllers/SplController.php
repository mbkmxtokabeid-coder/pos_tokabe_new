<?php

namespace App\Http\Controllers;

use App\Models\Spl;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class SplController extends Controller
{
    public const DEFAULT_HAL = 'Penawaran Lokasi OOH Billboard';

    public const DEFAULT_KEPADA_YTH = "Bapak Yohanis Wulang\nPT Pegadaian Kantor Wilayah (Kanwil) I Medan\nDitempat";

    public function index()
    {
        // Auto-lock SPL yang sudah dibuka lebih dari 6 jam
        Spl::where('approval', 'Unlock')
            ->whereNotNull('approved_at')
            ->where('approved_at', '<', now()->subHours(6))
            ->update([
                'approval' => 'Lock',
                'approved_at' => null,
                'request_status' => null,
                'request_type' => null,
            ]);

        $splList = Spl::with(['penandatangan', 'requester', 'approver'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();
        $totalSpl = $splList->count();
        $splBulanIni = Spl::whereYear('tanggal', date('Y'))->whereMonth('tanggal', date('m'))->count();
        $pendingRequestsCount = $splList->where('request_status', 'pending')->count();
        $isOwner = Auth::check() && Auth::user()->isOwner();

        return view('pages.SPL.daftar-spl', compact('splList', 'totalSpl', 'splBulanIni', 'pendingRequestsCount', 'isOwner'));
    }

    public function create()
    {
        $now = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $today = $now->format('Y-m-d');
        $nomorSpl = $this->generateNomorSpl($today);
        $defaultHal = self::DEFAULT_HAL;
        $defaultKepadaYth = self::DEFAULT_KEPADA_YTH;
        $defaultIsiSurat = $this->buildDefaultIsiSuratHtml();
        $karyawan = User::where('status', 'Aktif')->where('role', '!=', 'Developer')->orderBy('nama')->get();

        return view('pages.SPL.tambah-spl', compact(
            'today',
            'nomorSpl',
            'defaultHal',
            'defaultKepadaYth',
            'defaultIsiSurat',
            'karyawan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nomor_spl' => 'required|string|max:120',
            'hal' => 'required|string|max:255',
            'kepada_yth' => 'required|string',
            'isi_surat' => 'required|string',
            'penandatangan_id' => 'nullable|integer|exists:users,id',
            'jabatan_penandatangan' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal surat wajib diisi.',
            'nomor_spl.required' => 'Nomor surat wajib diisi.',
            'hal.required' => 'Hal surat wajib diisi.',
            'kepada_yth.required' => 'Kepada Yth. wajib diisi.',
            'isi_surat.required' => 'Isi surat wajib diisi.',
        ]);

        $signerName = null;
        if (! empty($validated['penandatangan_id'])) {
            $signer = User::find($validated['penandatangan_id']);
            $signerName = $signer ? $signer->nama : null;
        }

        $spl = Spl::create([
            'nomor_spl' => trim($validated['nomor_spl']),
            'tanggal' => $validated['tanggal'],
            'hal' => trim($validated['hal']),
            'kepada_yth' => trim($validated['kepada_yth']),
            'isi_surat' => $validated['isi_surat'],
            'penandatangan_id' => $validated['penandatangan_id'] ?? null,
            'nama_penandatangan' => $signerName,
            'jabatan_penandatangan' => trim((string) ($validated['jabatan_penandatangan'] ?? '')),
            'created_by' => Auth::id(),
        ]);

        Alert::success('Berhasil', 'SPL berhasil disimpan.');

        if ($request->input('action') === 'save_and_print') {
            return redirect()->route('spl.cetak', $spl->id);
        }

        return redirect()->route('spl.index');
    }

    public function edit($id)
    {
        $spl = Spl::findOrFail($id);
        $isOwner = Auth::check() && Auth::user()->isOwner();

        if (! $isOwner) {
            if ($spl->approval === 'Unlock' && $spl->approved_at && Carbon::parse($spl->approved_at)->lt(now()->subHours(6))) {
                $spl->update(['approval' => 'Lock', 'approved_at' => null, 'request_status' => null, 'request_type' => null]);
                $spl->refresh();
            }

            $canEdit = ($spl->approval === 'Unlock' && $spl->request_status === 'approved' && $spl->request_type === 'edit');
            if (! $canEdit) {
                Alert::error('Akses Terkunci', 'Anda harus mengajukan request Edit ke Owner (WhatsApp) dan menunggu persetujuan terlebih dahulu.');

                return redirect()->route('spl.index');
            }
        }

        $karyawan = User::where('status', 'Aktif')->where('role', '!=', 'Developer')
            ->orWhere('id', $spl->penandatangan_id)
            ->orderBy('nama')
            ->get();
        $defaultIsiSurat = $this->buildDefaultIsiSuratHtml();

        return view('pages.SPL.edit-spl', compact('spl', 'karyawan', 'defaultIsiSurat'));
    }

    public function update(Request $request, $id)
    {
        $spl = Spl::findOrFail($id);
        $isOwner = Auth::check() && Auth::user()->isOwner();

        if (! $isOwner) {
            $canEdit = ($spl->approval === 'Unlock' && $spl->request_status === 'approved' && $spl->request_type === 'edit');
            if (! $canEdit) {
                Alert::error('Akses Ditolak', 'SPL berstatus Terkunci. Ajukan request Edit ke Owner terlebih dahulu.');

                return redirect()->route('spl.index');
            }
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nomor_spl' => 'required|string|max:120',
            'hal' => 'required|string|max:255',
            'kepada_yth' => 'required|string',
            'isi_surat' => 'required|string',
            'penandatangan_id' => 'nullable|integer|exists:users,id',
            'jabatan_penandatangan' => 'nullable|string|max:255',
        ]);

        $signerName = $spl->nama_penandatangan;
        if (! empty($validated['penandatangan_id'])) {
            $signer = User::find($validated['penandatangan_id']);
            $signerName = $signer ? $signer->nama : $signerName;
        } else {
            $signerName = null;
        }

        $payload = [
            'nomor_spl' => trim($validated['nomor_spl']),
            'tanggal' => $validated['tanggal'],
            'hal' => trim($validated['hal']),
            'kepada_yth' => trim($validated['kepada_yth']),
            'isi_surat' => $validated['isi_surat'],
            'penandatangan_id' => $validated['penandatangan_id'] ?? null,
            'nama_penandatangan' => $signerName,
            'jabatan_penandatangan' => trim((string) ($validated['jabatan_penandatangan'] ?? '')),
        ];

        // Setelah non-Pemilik selesai mengedit, kunci kembali otomatis
        if (! $isOwner) {
            $payload['approval'] = 'Lock';
            $payload['approved_at'] = null;
            $payload['request_status'] = null;
            $payload['request_type'] = null;
        }

        $spl->update($payload);

        Alert::success('Berhasil', 'SPL berhasil diperbarui.');

        if ($request->input('action') === 'save_and_print') {
            return redirect()->route('spl.cetak', $spl->id);
        }

        return redirect()->route('spl.index');
    }

    public function cancel(Request $request, $id)
    {
        $spl = Spl::findOrFail($id);
        $isOwner = Auth::check() && Auth::user()->isOwner();

        if (! $isOwner) {
            $canCancel = ($spl->approval === 'Unlock' && $spl->request_status === 'approved' && $spl->request_type === 'cancel');
            if (! $canCancel) {
                Alert::error('Akses Ditolak', 'Anda harus mengajukan request Batal ke Owner (WhatsApp) dan menunggu persetujuan terlebih dahulu.');

                return redirect()->route('spl.index');
            }
        } else {
            $request->validate([
                'alasan_batal' => 'required|string|min:3|max:1000',
            ], [
                'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
                'alasan_batal.min' => 'Alasan pembatalan minimal 3 karakter.',
            ]);
        }

        $alasan = trim((string) $request->input('alasan_batal', ''));
        $payload = [
            'status' => 'Batal',
            'approval' => 'Lock',
            'request_type' => 'cancel',
            'request_status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ];
        if ($alasan !== '') {
            $payload['request_reason'] = $alasan;
        }
        $spl->update($payload);

        Alert::success('Dibatalkan', "SPL {$spl->nomor_spl} berhasil dibatalkan.");

        return redirect()->route('spl.index');
    }

    public function submitRequest(Request $request, $id)
    {
        $spl = Spl::findOrFail($id);

        $validated = $request->validate([
            'request_type' => 'required|in:edit,cancel',
            'request_reason' => 'required_if:request_type,cancel|nullable|string|max:1000',
        ], [
            'request_type.required' => 'Jenis permintaan wajib dipilih.',
            'request_reason.required_if' => 'Alasan pembatalan wajib diisi.',
        ]);

        $user = Auth::user();
        $isCancel = $validated['request_type'] === 'cancel';
        $reason = $isCancel ? trim((string) ($validated['request_reason'] ?? '')) : null;

        if ($isCancel && mb_strlen($reason) < 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alasan pembatalan minimal 3 karakter.',
            ], 422);
        }

        $spl->update([
            'approval' => 'Lock',
            'request_type' => $validated['request_type'],
            'request_reason' => $reason,
            'request_status' => 'pending',
            'requested_by' => $user ? $user->id : null,
            'requested_at' => now(),
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $aksiLabel = $isCancel ? 'BATAL' : 'EDIT';
        $pengaju = $user ? $user->nama : 'Staff';
        $approvalLink = route('spl.approval.page', $spl->id);

        $waMessage = "Halo Owner, saya *{$pengaju}* mengajukan permintaan *{$aksiLabel}* untuk SPL berikut:\n\n"
            ."• *Nomor SPL:* {$spl->nomor_spl}\n"
            ."• *Hal:* {$spl->hal}\n"
            ."• *Jenis Request:* {$aksiLabel}\n";

        if ($isCancel && ! empty($reason)) {
            $waMessage .= "• *Alasan Batal:* {$reason}\n";
        }

        $waMessage .= "\nSilakan klik link berikut untuk menyetujui atau menolak permintaan:\n"
            .$approvalLink;

        $waUrl = 'https://wa.me/628116029999?text='.urlencode($waMessage);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'wa_url' => $waUrl,
                'message' => 'Permintaan berhasil dicatat. Mengarahkan ke WhatsApp Owner...',
            ]);
        }

        return redirect()->away($waUrl);
    }

    public function approvalPage($id)
    {
        if (! Auth::check() || ! Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Halaman persetujuan SPL hanya dapat diakses oleh Pemilik (Owner).');

            return redirect()->route('spl.index');
        }

        $spl = Spl::with(['requester', 'approver', 'penandatangan'])->findOrFail($id);

        return view('pages.SPL.approval-spl', compact('spl'));
    }

    public function approveRequest(Request $request, $id)
    {
        if (! Auth::check() || ! Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menyetujui permintaan.');

            return redirect()->route('spl.index');
        }

        $spl = Spl::findOrFail($id);
        $type = $spl->request_type ?: $request->input('request_type', 'edit');

        if ($type === 'cancel' && $request->boolean('execute_cancel')) {
            $spl->update([
                'status' => 'Batal',
                'approval' => 'Lock',
                'request_status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
            Alert::success('Disetujui & Dibatalkan', "Permintaan batal disetujui. SPL {$spl->nomor_spl} berstatus Batal.");

            return redirect()->route('spl.index');
        }

        $spl->update([
            'approval' => 'Unlock',
            'request_type' => $type,
            'request_status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $aksiLabel = $type === 'cancel' ? 'Batal' : 'Edit';
        Alert::success('Disetujui', "Akses {$aksiLabel} untuk SPL {$spl->nomor_spl} telah dibuka (berlaku 6 jam).");

        return redirect()->route('spl.index');
    }

    public function rejectRequest($id)
    {
        if (! Auth::check() || ! Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menolak permintaan.');

            return redirect()->route('spl.index');
        }

        $spl = Spl::findOrFail($id);
        $spl->update([
            'approval' => 'Lock',
            'request_status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => null,
        ]);

        Alert::info('Ditolak', "Permintaan untuk SPL {$spl->nomor_spl} telah ditolak dan tetap terkunci.");

        return redirect()->route('spl.index');
    }

    public function lockSpl($id)
    {
        if (! Auth::check() || ! Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat mengunci SPL.');

            return redirect()->route('spl.index');
        }

        $spl = Spl::findOrFail($id);
        $spl->update([
            'approval' => 'Lock',
            'request_status' => null,
            'request_type' => null,
            'approved_at' => null,
        ]);

        Alert::success('Terkunci', "SPL {$spl->nomor_spl} berhasil dikunci kembali.");

        return redirect()->route('spl.index');
    }

    public function cetak($id)
    {
        Carbon::setLocale('id');
        $spl = Spl::with('penandatangan')->findOrFail($id);
        $tanggalIndo = Carbon::parse($spl->tanggal)->isoFormat('DD MMMM YYYY');
        $signerName = $spl->nama_penandatangan ?: ($spl->penandatangan->nama ?? '');
        $signerPosition = $spl->jabatan_penandatangan ?: '';

        return view('pages.SPL.cetak-spl', compact('spl', 'tanggalIndo', 'signerName', 'signerPosition'));
    }

    public function downloadPdf(Request $request, $id)
    {
        $paper = strtolower($request->query('paper', 'a4'));
        if (! in_array($paper, ['a4', 'a5', 'a6'])) {
            $paper = 'a4';
        }
        $orientation = strtolower($request->query('orientation', 'portrait'));
        if (! in_array($orientation, ['portrait', 'landscape'])) {
            $orientation = 'portrait';
        }

        Carbon::setLocale('id');
        $spl = Spl::with('penandatangan')->findOrFail($id);
        $tanggalIndo = Carbon::parse($spl->tanggal)->isoFormat('DD MMMM YYYY');
        $signerName = $spl->nama_penandatangan ?: ($spl->penandatangan->nama ?? '');
        $signerPosition = $spl->jabatan_penandatangan ?: '';

        $logoBase64 = null;
        $logoPath = public_path('images/LogoTKB.png');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath));
        }

        $stempelBase64 = null;
        $stempelPath = public_path('images/stempel-tkb.jpg');
        if (file_exists($stempelPath)) {
            $stempelBase64 = 'data:image/jpeg;base64,'.base64_encode(file_get_contents($stempelPath));
        }

        $pdf = Pdf::loadView('pages.SPL.pdf-spl', compact(
            'spl',
            'tanggalIndo',
            'signerName',
            'signerPosition',
            'logoBase64',
            'stempelBase64',
            'paper',
            'orientation'
        ))
            ->setPaper($paper, $orientation)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi' => 96,
                'defaultFont' => 'Plus Jakarta Sans',
                'fontDir' => storage_path('fonts'),
                'fontCache' => storage_path('fonts'),
                'chroot' => [public_path(), storage_path('fonts')],
            ]);

        $safeNo = preg_replace('/[^A-Za-z0-9\-_]/', '_', $spl->nomor_spl ?? 'SPL_'.$id);
        $filename = "SPL_{$safeNo}_".strtoupper($paper).'_'.ucfirst($orientation).'.pdf';

        return $pdf->download($filename);
    }

    public function generateNumberAjax(Request $request)
    {
        $tanggal = $request->query('tanggal', date('Y-m-d'));

        return response()->json([
            'nomor_spl' => $this->generateNomorSpl($tanggal),
        ]);
    }

    public function generateNomorSpl(string $tanggal): string
    {
        $dt = Carbon::parse($tanggal);
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $bulanRomawi = $romawi[(int) $dt->format('n')] ?? 'I';
        $tahun = $dt->format('Y');
        $suffix = "/SPL-TKB/{$bulanRomawi}/{$tahun}";

        $existing = Spl::withTrashed()
            ->where('nomor_spl', 'like', "%{$suffix}")
            ->pluck('nomor_spl');

        $maxSeq = 0;
        foreach ($existing as $num) {
            if (preg_match('/^(\d+)\//', trim((string) $num), $m)) {
                $val = (int) $m[1];
                if ($val > $maxSeq) {
                    $maxSeq = $val;
                }
            }
        }

        $nextSeq = str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);

        return "{$nextSeq}{$suffix}";
    }

    public function buildDefaultIsiSuratHtml(): string
    {
        $rows = self::getDefaultLokasiRows();
        $tbody = '';
        foreach ($rows as $r) {
            $tbody .= '<tr>'
                .'<td>'.e($r[0]).'</td>'
                .'<td>'.e($r[1]).'</td>'
                .'<td>'.e($r[2]).'</td>'
                .'<td>'.e($r[3]).'</td>'
                .'<td>'.e($r[4]).'</td>'
                .'<td>'.e($r[5]).'</td>'
                .'</tr>';
        }

        return '<p>Lokasi yang tepat membuat pesan promosi lebih mudah terlihat dan diingat. Sejalan dengan kebutuhan promosi berkelanjutan dan perluasan jangkauan komunikasi <strong>Pegadaian</strong>, kami <strong>TOKABE.ID (PT Total Karya Berkah)</strong>, perusahaan yang bergerak di bidang <em>advertising</em>, mengajukan penawaran lokasi <strong>OOH Billboard di wilayah Sumatera Utara</strong>.</p>'
            .'<p>Pilihan lokasi ini ditawarkan untuk mendukung promosi produk dan layanan, memperkuat citra Pegadaian, serta meningkatkan pemahaman masyarakat mengenai layanan gadai, pembiayaan, dan investasi emas melalui kehadiran yang konsisten di jalur perjalanan dan pusat aktivitas masyarakat.</p>'
            .'<p>Berikut dilampirkan lokasi-lokasi yang ditawarkan :</p>'
            .'<figure class="table"><table>'
            .'<thead><tr>'
            .'<th>NO</th>'
            .'<th>Kota / Kabupaten</th>'
            .'<th>Alamat</th>'
            .'<th>Ukuran (M)</th>'
            .'<th>Tipe Reklame</th>'
            .'<th>Horizontal/Vertikal</th>'
            .'</tr></thead>'
            .'<tbody>'.$tbody.'</tbody>'
            .'</table></figure>'
            .'<p>Demikian surat penawaran lokasi ini kami sampaikan. Besar harapan kami penawaran ini dapat menjadi pertimbangan dan langkah awal terjalinnya kerja sama yang baik. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>';
    }

    public static function getDefaultLokasiRows(): array
    {
        return [
            ['1', 'Langkat', 'Jl. Tambang Minyak, depan Bank Sumut, Pangkalan Susu, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['2', 'Langkat', 'Jl. Tambang Minyak,Pangkalan Susu, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['3', 'Langkat', 'Jl. Thamrin, depan Kantor Pertamina, Pangkalan Brandan, Langkat', '4 x 6', 'Billboard', 'Vertikal'],
            ['4', 'Langkat', 'Jl. Wahidin, Pangkalan Brandan, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['5', 'Langkat', 'Jl. Sudirman simpang Jl. Gudang,Tanjung Pura, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['6', 'Langkat', 'Jl. Sudirman, Tanjung Pura, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['7', 'Langkat', 'Jl. S. Abdul Wahab, Tanjung Pura, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['8', 'Langkat', 'Jl. Sudirman simpang Jl. Sawit Seberang, Hinai, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['9', 'Langkat', 'Jl. Zainul Arifin, Simpang Bundaran, Stabat, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['10', 'Langkat', 'Jl. KH. H. Zainul Arifin simpang Jl. Proklamasi, Stabat, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['11', 'Binjai', 'Jl. T. Amir Hamzah simpang Kebun Lada, Binjai', '4 x 6', 'Baliho', 'Vertikal'],
            ['12', 'Binjai', 'Jl. Perintis Kemerdekaan, Pasar Pagi Kebun Lada, Binjai', '4 x 6', 'Billboard', 'Horizontal'],
            ['13', 'Binjai', 'Jl. Jend. Sudirman simp. Jl. Veteran, Depan Kantor Wali Kota Binjai', '4 x 6', 'Billboard', 'Horizontal'],
            ['14', 'Binjai', 'Jl. Jenderal Sudirman, Binjai', '5 x 10', 'Billboard', 'Horizontal'],
            ['15', 'Langkat', 'Jl. H. Agus Salim, Pekan Selesai, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['16', 'Langkat', 'Jl. Gajah Mada, Pasar Kuala, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['17', 'Langkat', 'Jl. Gajah Mada, Bekiun, Kuala, Langkat', '4 x 6', 'Baliho', 'Vertikal'],
            ['18', 'Deli Serdang', 'Jl. Selamet Ketaren simpang UNIMED', '4 x 8', 'Billboard', 'Vertikal'],
            ['19', 'Deli Serdang', 'Jl. Besar Delitua, Simpang Pamah, Deli Serdang', '5 x 10', 'Billboard', 'Horizontal'],
            ['20', 'Deli Serdang', 'Jl. Perintis Kemerdekaan simpang Jl. Pertumbukan', '4 x 6', 'Baliho', 'Vertikal'],
            ['21', 'Deli Serdang', 'Jl. Irian, Sebelum Tugu Bambu, Tanjung Morawa', '6 x 12', 'Billboard', 'Vertikal'],
            ['22', 'Deli Serdang', 'Jl. Pahlawan, Sebelum Tugu Bambu, Tanjung Morawa', '4 x 6', 'Billboard', 'Vertikal'],
            ['23', 'Tanjung Morawa', 'Jl. Irian Simpang Jl.Pahlawan, Tanjung Morawa, Deli Serdang', '4 x 6', 'Billboard', 'Vertikal'],
            ['24', 'Deli Serdang', 'Jl. Medan - Tanjung Morawa, Simpang Permina', '8 x 16', 'Billboard', 'Horizontal'],
            ['25', 'Deli Serdang', 'Jl. Tanjung Morawa - Batang kuis, Desa Sena', '4 x 8', 'Billboard', 'Vertikal'],
            ['26', 'Deli Serdang', 'Jl. Tengku Fachrudin, depan Lapangan Merdeka, Lubuk Pakam', '4 x 6', 'Billboard', 'Horizontal'],
            ['27', 'Deli Serdang', 'Jl. Imam Bonjol, dekat Tugu Timbangan, Lubuk Pakam, Deli Serdang', '5 x 10', 'Billboard', 'Horizontal'],
            ['28', 'Serdang Berdagai', 'Jl. Lintas Sumatera, Serba Jadi, Simpang Desa Kuala Bali, Serdang Bedagai', '4 x 6', 'Baliho', 'Vertikal'],
            ['29', 'Serdang Berdagai', 'Jl. Perintis Kemerdekaan, Simpang Pantai Cermin Perbaungan, Serdang Bedagai', '4 x 8', 'Billboard', 'Horizontal'],
            ['30', 'Serdang Berdagai', 'Jl. Serdang simpang Jl. Sena, Perbaungan, Serdang Bedagai', '4 x 8', 'Billboard', 'Horizontal'],
            ['31', 'Serdang Berdagai', 'Jl. Lintas Sumatera, Simpang Sultan Serdang, Perbaungan', '4 x 6', 'Baliho', 'Vertikal'],
            ['32', 'Serdang Berdagai', 'Jl. Lintas Pasar Bengkel, Perbaungan', '4 x 6', 'Baliho', 'Vertikal'],
            ['33', 'Serdang Berdagai', 'Jl. Lintas Timur Sumatera, Pasar Bengkel, Perbaungan', '5 x 10', 'Billboard', 'Vertikal'],
            ['34', 'Serdang Berdagai', 'Jl. Lintas Sumatera, Pasar Kampung Pon, Serdang Bedagai', '4 x 6', 'Baliho', 'Vertikal'],
            ['35', 'Serdang Berdagai', 'Jl. Pasar Melati, Perbaungan, Serdang Bedagai', '4 x 6', 'Baliho', 'Vertikal'],
            ['36', 'Serdang Berdagai', 'Akses Exit Tol Perbaungan, Serdang Bedagai', '4 x 6', 'Billboard', 'Vertikal'],
            ['37', 'Serdang Berdagai', 'Jl. Perintis Kemerdekaan, Dolok Masihul', '4 x 6', 'Billboard', 'Vertikal'],
            ['38', 'Serdang Berdagai', 'Jl. Perjuangan, Simpang Desa Krapu, Dolok Masihul', '4 x 6', 'Baliho', 'Vertikal'],
            ['39', 'Tebing Tinggi', 'Jl. A. Yani Sp. Jl. Prof. Dr. Hamka, Tebing Tinggi', '4 x 6', 'Baliho', 'Vertikal'],
            ['40', 'Tebing Tinggi', 'Jl. Sudirman Depan Kantor PLN, Tebing Tinggi', '4 x 6', 'Baliho', 'Vertikal'],
            ['41', 'Tebing Tinggi', 'Jl. Jend. Sudirman Sp. Jl. Bunga Bahagia (Depan Ramayana), Tebing Tinggi', '4 x 6', 'Baliho', 'Vertikal'],
            ['42', 'Tebing Tinggi', 'Jl. A. Yani Sp. Jl. Rao, Tebing Tinggi', '4 x 6', 'Baliho', 'Vertikal'],
            ['43', 'Batu Bara', 'Jl. Lintas Sumatera simpang Inalum, Desa Kebun Kopi, Batu Bara', '4 x 8', 'Billboard', 'Horizontal'],
            ['44', 'Batu Bara', 'Jl. Merdeka simpang Jl. Kampung Lalang, Tanjung Tiram, Batu Bara', '4 x 6', 'Baliho', 'Vertikal'],
            ['45', 'Batu Bara', 'Jl. Sudirman, depan isi ulang Aqua, Indrapura, Batu Bara', '4 x 6', 'Baliho', 'Vertikal'],
            ['46', 'Batu Bara', 'Jl. Lintas Indrapura, lewat jembatan, dekat halte bus, Batu Bara', '4 x 6', 'Baliho', 'Vertikal'],
            ['47', 'Kisaran (Asahan)', 'Jl. Air Joman Simpang Jl. PTPN, Kisaran', '4 x 6', 'Baliho', 'Vertikal'],
            ['48', 'Kisaran (Asahan)', 'Jl. Jend. A. Yani Sp. Jl. Tj. Alam, Kisaran', '4 x 6', 'Baliho', 'Vertikal'],
            ['49', 'Asahan', 'Jl. Lintas Sumatera Dekat rel KA, Sentang, Kisaran, Asahan', '5 x 10', 'Billboard', 'Horizontal'],
            ['50', 'Kisaran (Asahan)', 'Jl. Ir. H. Juanda (Lapangan Alun-Alun), Kisaran', '4 x 6', 'Baliho', 'Vertikal'],
            ['51', 'Kisaran (Asahan)', 'Jl. Ir. H. Djuanda Sp. Jl. HOS. Cokroaminoto (Depan Tugu), Kisaran', '4 x 6', 'Baliho', 'Vertikal'],
            ['52', 'Kisaran (Asahan)', 'Jl. Cokroaminoto Depan Satlantas, Kisaran', '4 x 6', 'Baliho', 'Vertikal'],
            ['53', 'Kisaran (Asahan)', 'Jl. Cokroaminoto, Kisaran', '4 x 8', 'Billboard', 'Horizontal'],
            ['54', 'Asahan', 'Jl. Panglima Polem, kawasan pasar, Kisaran, Asahan', '4 x 6', 'Billboard', 'Vertikal'],
            ['55', 'Asahan', 'Jl. Lintas Sei Piring (Depan Showroom Honda Naixan), Asahan', '4 x 6', 'Baliho', 'Vertikal'],
            ['56', 'Asahan', 'Jl. Lintas Sumatera Sp. Kawat Segitiga, Asahan', '4 x 6', 'Baliho', 'Vertikal'],
            ['57', 'Asahan', 'Jl. Lintas Sumatera, Aek Loba, Asahan', '4 x 6', 'Billboard', 'Vertikal'],
            ['58', 'Tanjung Balai', 'Jl. Gereja Simp. Jl. SM. Raja Depan Apotik, Tanjung Balai', '4 x 6', 'Baliho', 'Vertikal'],
            ['59', 'Tanjung Balai', 'Jl. Sutomo Simpang Jl. Teuku Umar, Tanjung Balai', '4 x 6', 'Baliho', 'Vertikal'],
            ['60', 'Tanjung Balai', 'Jl. Sutomo Simpang Jl. Cokroaminoto, Tanjung Balai', '4 x 8', 'Billboard', 'Horizontal'],
            ['61', 'Tanjung Balai', 'Jl. Jend. Sudirman, Simpang Jl. P. Diponegoro, Tanjung Balai', '4 x 6', 'Baliho', 'Vertikal'],
            ['62', 'Tanjung Balai', 'Jl. Letjend. Suprapto, Simpang Jl. Khairil Anwar, Tugu Bambu, Tanjung Balai', '4 x 6', 'Baliho', 'Vertikal'],
            ['63', 'Simalungun', 'Jl. Medan–Pematang Siantar, dekat Gerbang Tol Sinaksak, Simalungun', '5 x 10', 'Billboard', 'Horizontal'],
            ['64', 'Simalungun', 'Jl. SM Raja simpang Jl. Kartini, Perdagangan, Simalungun', '4 x 6', 'Baliho', 'Horizontal'],
            ['65', 'Pematang Siantar', 'Jl. Patuan Nagari simpang Jl. Mufakat, Pasar Parluasan, Pematang Siantar', '4 x 8', 'Billboard', 'Vertikal'],
            ['66', 'Pematang Siantar', 'Jl. Kartini, depan Perguruan Taman Siswa, Pematang Siantar', '4 x 6', 'Billboard', 'Horizontal'],
            ['67', 'Simalungun', 'Jl. Sudirman Sp. Jl. Kartini, Pematang Raya', '4 x 6', 'Baliho', 'Vertikal'],
            ['68', 'Simalungun', 'Jl. Sarang Silimakuta, Saribudolok', '4 x 6', 'Baliho', 'Vertikal'],
            ['69', 'Simalungun', 'Jl. Besar Sidamanik Lap. Bola Kaki, Simalungun', '4 x 6', 'Baliho', 'Vertikal'],
            ['70', 'Simalungun', 'Jl. Besar Sidamanik Sp. Gg. Madrasyah Dpn. Bank BRI, Simalungun', '4 x 6', 'Baliho', 'Vertikal'],
            ['71', 'Labuhan Batu', 'Jl. Ahmad Yani, depan Suzuya Plaza, Rantau Prapat, Labuhan Batu', '5 x 10', 'Billboard', 'Horizontal'],
            ['72', 'Labuhan Batu', 'Jl. HM. Said simpang Jl. S. Parman, Sigambal, Labuhan Batu', '4 x 6', 'Baliho', 'Vertikal'],
            ['73', 'Labuhan Batu', 'Jl. Ahmad Yani, Rantau Prapat, Labuhan Batu', '5 x 10', 'Billboard', 'Horizontal'],
            ['74', 'Labuhan Batu', 'Jl Sudirman / Ahmad Yani Simpang Enam Rantauprapat Labuhanbatu', '6 x 12', 'Billboard', 'Horizontal'],
            ['75', 'Labuhan Batu', 'Jl. Besar Negeri Lama, Akses Masuk Pekan, Labuhan Batu', '4 x 6', 'Baliho', 'Vertikal'],
            ['76', 'Labuhan Batu', 'Jl. Bukit, Simpang Tiga Kota Pinang, Labuhanbatu Selatan', '4 x 6', 'Baliho', 'Vertikal'],
            ['77', 'Deli Serdang', 'Jl. Jamin Ginting, Pancur Batu, Deli Serdang', '5 x 10', 'Billboard', 'Vertikal'],
            ['78', 'Deli Serdang', 'Jl. Letjen Djamin Ginting simpang Jl. Salam Tani, Pancur Batu', '4 x 6', 'Billboard', 'Vertikal'],
            ['79', 'Pancur Batu', 'Jl. Jamin Ginting, Pasar Pancur Batu, Deli Serdang', '5 x 10', 'Billboard', 'Vertikal'],
            ['80', 'Berastagi', 'Jl. Jamin Ginting, Peceran, Berastagi', '4 x 8', 'Billboard', 'Horizontal'],
            ['81', 'Berastagi', 'Jl. Jamin Ginting, Kel. Rumah Berastagi, Kec. Berastagi', '4 x 6', 'Billboard', 'Vertikal'],
            ['82', 'Berastagi', 'Jl. Djamin Ginting Dpn. SPBU Dolat Rayat, Berastagi', '4 x 6', 'Baliho', 'Vertikal'],
            ['83', 'Kabanjahe', 'Jl. Letnan Mumah Purba - Ps. Kabanjahe (Toko Classic), Kabupaten Karo', '4 x 6', 'Baliho', 'Vertikal'],
            ['84', 'Karo', 'Jl. Simpang Tiga Merek, Tanah Karo', '4 x 6', 'Baliho', 'Vertikal'],
            ['85', 'Tapanuli Utara', 'Jl. Lintas Tarutung Km. 0, Depan Bank Sumut, Desa Simamora, Tapanuli Utara', '8 x 4', 'Billboard', 'Horizontal'],
            ['86', 'Tapanuli Utara', 'Jl. SM. Raja simpang Jl. Silangit Bandara Silangit, Tapanuli Utara', '5 x 10', 'Billboard', 'Horizontal'],
            ['87', 'Tapanuli Utara', 'Jl. DI. Panjaitan Depan Terminal Tarutung, Tapanuli Utara', '4 x 6', 'Baliho', 'Vertikal'],
            ['88', 'Tapanuli Utara', 'Jl. SM. Raja Dpn. Hotel Diaji, Tarutung', '4 x 6', 'Baliho', 'Vertikal'],
            ['89', 'Tapanuli Utara', 'Jl. SM. Raja simpang Jl. Silangit Bandara Silangit, Tapanuli Utara', '4 x 8', 'Billboard', 'Vertikal'],
            ['90', 'Tapanuli Utara', 'Jl. SM. Raja Sp. Jl. Parik Sabungan, Siborong Borong', '4 x 6', 'Baliho', 'Vertikal'],
            ['91', 'Tapanuli Utara', 'Jl. SM. Raja Sp. Jl. Bahal Batu, Siborong Borong', '4 x 6', 'Baliho', 'Vertikal'],
            ['92', 'Humbang Hasundutan', 'Jl. Dolok Sanggul - Siborong Borong Simpang Lintong Nihuta, Humbang Hasundutan', '4 x 6', 'Baliho', 'Vertikal'],
            ['93', 'Humbang Hansudutan', 'Jl. Merdeka Simp. Jl. Meltohon Siregar, Dolok Sanggul', '4 x 6', 'Baliho', 'Vertikal'],
            ['94', 'Balige', 'Jl. SM. Raja, Balige', '4 x 7', 'Billboard', 'Vertikal'],
            ['95', 'Balige', 'Jl. D.I. Panjaitan depan Indomaret (Simpang Jl. Patuan Nagari), Balige, Toba', '5 x 10', 'Bilboard', 'Vertikal'],
            ['96', 'Samosir', 'Jl. F.L. Tobing, Menuju Pasar Pangururan, Samosir', '4 x 8', 'Billboard', 'Vertikal'],
            ['97', 'Toba Samosir', 'Jl. SM. Raja Porsea (depan Wahana Ponsel), Kab. Toba Samosir', '4 x 6', 'Baliho', 'Vertikal'],
            ['98', 'Sidikalang', 'Jl. Stadion Panji simpang Jl. Pahlawan, Sidikalang, Dairi', '4 x 6', 'Baliho', 'Vertikal'],
            ['99', 'Sidikalang', 'Jl. SM. Raja, Sidikalang, Dairi', '4 x 6', 'Baliho', 'Vertikal'],
            ['100', 'Sidikalang', 'Jl. Pakpak simpang Merga Silima, Sidikalang, Dairi', '4 x 6', 'Baliho', 'Vertikal'],
            ['101', 'Sidikalang', 'Jl. Lintas, pintu masuk Sidikalang, Dairi', '4 x 6', 'Baliho', 'Vertikal'],
            ['102', 'Padang Lawas Utara', 'Jl. SM. Raja, Dekat Kantor Perhutanan, Gunung Tua, Padang Lawas Utara', '4 x 8', 'Billboard', 'Vertikal'],
            ['103', 'Padang Lawas Utara', 'Jl. SM. Raja, Depan Indomaret, Gunung Tua, Padang Lawas Utara', '4 x 6', 'Baliho', 'Vertikal'],
            ['104', 'Padang Lawas Utara', 'Jl. KH. Dewantara, Dekat Kantor Pajak Sibuhuan, Padang Lawas', '4 x 8', 'Baliho', 'Horizontal'],
            ['105', 'Padang Lawas', 'Jl. Sibuhuan–Gunung Tua, Padang Lawas', '4 x 6', 'Baliho', 'Vertikal'],
            ['106', 'Padang Sidempuan', 'Jl. KH. Dewantara simpang Jl. PLN, Sibuhuan', '4 x 6', 'Baliho', 'Vertikal'],
            ['107', 'Padang Sidempuan', 'Jl. Sudirman (Eks. Jl. Merdeka), Depan SMU 1, Padang Sidempuan', '5 x 10', 'Billboard', 'Horizontal'],
            ['108', 'Padang Sidempuan', 'Jl. Sudirman, Losung Batu, Padang Sidempuan', '4 x 6', 'Baliho', 'Vertikal'],
            ['109', 'Padang Sidempuan', 'Jl. SM. Raja, depan Hotel Natama, Padang Sidempuan', '5 x 10', 'Bando', 'Horizontal'],
            ['110', 'Padang Sidempuan', 'Jl. SM. Raja, depan showroom Honda, Padang Sidempuan', '5 x 10', 'Billboard', 'Horizontal'],
            ['111', 'Padang Sidempuan', 'Jl. Sudirman (Eks. Jl. Merdeka), Depan Bank Sumut Syariah, Padang Sidempuan', '5 x 10', 'Billboard', 'Vertikal'],
            ['112', 'Padang Sidempuan', 'Jl. Raja Inal Siregar, Batunadua, Padang Sidempuan', '4 x 8', 'Billboard', 'Vertikal'],
            ['113', 'Padang Sidempuan', 'Jl. Merdeka, Padang Sidempuan', '5 x 10', 'Bando', 'Horizontal'],
            ['114', 'Padang Sidempuan', 'Jl. Imam Bonjol Depan Mesjid Siabu, P. Sidempuan', '4 x 6', 'Baliho', 'Vertikal'],
            ['115', 'Tapanuli Selatan', 'Jl. Besar Kota Sipirok KM. 1, Sipirok, Tapanuli Selatan', '4 x 8', 'Baliho', 'Vertikal'],
            ['116', 'Mandailing Natal', 'Jl. Lintas Timur Panyabungan, Mandailing Natal', '4 x 6', 'Baliho', 'Vertikal'],
            ['117', 'Mandailing Natal', 'Jl. Willem Iskandar, Depan Bank Sumut, Panyabungan, Mandailing Natal', '5 x 10', 'Billboard', 'Horizontal'],
            ['118', 'Mandailing Natal', 'Jl. Willem Iskandar, Depan Madina Square, Panyabungan, Mandailing Natal', '4 x 8', 'Billboard', 'Horizontal'],
            ['119', 'Lintas Barat Sumatera', 'Jl. Lintas Barat Sumatera', '4 x 6', 'Baliho', 'Vertikal'],
            ['120', 'Tapanuli Tengah', 'Jl. SM. Raja, Depan Kantor BULOG, Sarudik, Tapanuli Tengah', '5 x 10', 'Billboard', 'Horizontal'],
            ['121', 'Sibolga', 'Jl. R. Suprapto Jembatan Hitam, Sibolga', '5 x 10', 'Billboard', 'Horizontal'],
            ['122', 'Sibolga', 'Jl. SM. Raja, Sibolga', '4 x 8', 'Baliho', 'Vertikal'],
            ['123', 'Gunung Sitoli', 'Jl. Gomo, Gunung Sitoli, Nias', '4 x 6', 'Baliho', 'Vertikal'],
            ['124', 'Gunung Sitoli', 'Jl. Sirao, Simpang Jl. Lagundri, Gunung Sitoli, Nias', '4 x 6', 'Baliho', 'Vertikal'],
            ['125', 'Gunung Sitoli', 'Jl. Sudirman, Pasar Nou, Gunung Sitoli', '4 x 6', 'Baliho', 'Vertikal'],
            ['126', 'Nias Barat', 'Jl. Raya Onolimbu, Lahomi, Nias Barat', '4 x 8', 'Billboard', 'Vertikal'],
            ['127', 'Nias Selatan', 'Jl. Sonigeho Km.3, Nias Selatan', '4 x 8', 'Billboard', 'Vertikal'],
            ['128', 'Nias Utara', 'Jl. Lotu Km.23 Depan Kantor BKD lotu, Nias Utara', '4 x 8', 'Billboard', 'Vertikal'],
        ];
    }
}
