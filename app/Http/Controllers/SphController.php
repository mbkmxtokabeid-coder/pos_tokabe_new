<?php

namespace App\Http\Controllers;

use App\Models\Sph;
use App\Models\SphImage;
use App\Models\SphItem;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;

class SphController extends Controller
{
    public const DEFAULT_PEMBUKA = 'TOKABE.ID (PT. Total Karya Berkah) bermaksud mengajukan penawaran harga produk/layanan untuk mendukung kebutuhan instansi/perusahaan Bapak/Ibu. Berikut adalah rincian spesifikasi produk dan harga yang kami tawarkan:';
    public const DEFAULT_PEMBUKA_HTML = '<p><strong>TOKABE.ID (PT. Total Karya Berkah)</strong> bermaksud mengajukan penawaran harga produk/layanan untuk mendukung kebutuhan instansi/perusahaan Bapak/Ibu. Berikut adalah rincian spesifikasi produk dan harga yang kami tawarkan:</p>'
        . '<table style="width: 100%; border-collapse: collapse;">'
        . '<thead><tr>'
        . '<th style="width: 22%; text-align: center;">Uraian Pekerjaan</th>'
        . '<th style="width: 40%; text-align: center;">Spesifikasi</th>'
        . '<th style="width: 16%; text-align: center;">Qty/<br>Min Order</th>'
        . '<th style="width: 22%; text-align: center;">Harga Satuan</th>'
        . '</tr></thead>'
        . '<tbody><tr>'
        . '<td>Kalender Dinding</td>'
        . '<td>- Ukuran 60 x 40 cm<br>- Bahan Tik 260 gsm<br>- 13 lembar<br>- Finishing ring<br>- Lamit doff</td>'
        . '<td style="text-align: center;">500</td>'
        . '<td style="text-align: center;">Rp 75.600</td>'
        . '</tr></tbody>'
        . '</table>';
    public const DEFAULT_CATATAN = '* Spesifikasi dan qty dapat disesuaikan dengan kebutuhan.';
    public const DEFAULT_PENUTUP = 'Demikian penawaran ini disampaikan, Terima kasih atas perhatiannya.';
    public const OWNER_WA_NUMBER = '628116029999';
    public const EDIT_UNLOCK_HOURS = 6;

    private function isOwner(): bool
    {
        return Auth::check() && strcasecmp((string) Auth::user()->role, 'Pemilik') === 0;
    }

    private function autoLockExpiredUnlocks(): void
    {
        $cutoff = now()->subHours(self::EDIT_UNLOCK_HOURS);

        Sph::where('approval', 'Unlock')
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('approved_at')
                    ->orWhere('approved_at', '<=', $cutoff);
            })
            ->update([
                'approval' => 'Lock',
                'approved_at' => null,
            ]);
    }

    private function hasActiveEditUnlock(Sph $sph): bool
    {
        if ($sph->status === 'Batal' || $sph->approval !== 'Unlock' || empty($sph->approved_at)) {
            return false;
        }
        return Carbon::parse($sph->approved_at)->gt(now()->subHours(self::EDIT_UNLOCK_HOURS));
    }

    public static function sanitizeRichHtml(?string $value): string
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return '';
        }

        // Hapus tag berbahaya beserta isinya
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|applet|form|input|button|textarea|select|svg|math)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $raw);
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|applet|form|input|button|textarea|select|svg|math)\b[^>]*\/?>/is', '', (string) $clean);

        $allowedTags = '<p><br><strong><b><em><i><u><s><strike><span><font><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><a><figure><table><thead><tbody><tfoot><tr><th><td><colgroup><col><div><hr><sub><sup>';
        $clean = strip_tags((string) $clean, $allowedTags);

        // Hapus event handler (onclick, onload, dll.) dan URL berbahaya
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\2/i', '$1="#"', (string) $clean);

        return trim((string) $clean);
    }

    public static function renderRichHtml(?string $value, string $fallback = ''): string
    {
        $raw = trim((string) ($value ?: $fallback));
        if ($raw === '') {
            return '';
        }
        $sanitized = self::sanitizeRichHtml($raw);
        if ($sanitized === '') {
            return '';
        }
        // Kompatibel dengan SPH lama yang masih teks biasa (plain text)
        if (strip_tags($sanitized) === $sanitized) {
            return nl2br(e($sanitized));
        }
        return $sanitized;
    }

    public function generateNomorSph(?string $tanggal = null): string
    {
        $date = $tanggal
            ? Carbon::parse($tanggal)
            : Carbon::now(new DateTimeZone('Asia/Jakarta'));

        $year = (int) $date->format('Y');
        $month = (int) $date->format('n');
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $roman = $romans[$month] ?? 'I';

        $lastNum = 0;
        $existing = Sph::whereYear('tanggal_sph', $year)->pluck('nomor_sph');
        foreach ($existing as $no) {
            if (preg_match('/^(\d+)\//', trim((string) $no), $m)) {
                $n = (int) $m[1];
                if ($n > $lastNum) {
                    $lastNum = $n;
                }
            }
        }

        $next = str_pad((string) ($lastNum + 1), 3, '0', STR_PAD_LEFT);
        return "{$next}/SPH-TKB/{$roman}/{$year}";
    }

    public function index()
    {
        Carbon::setLocale('id');
        $this->autoLockExpiredUnlocks();

        $sphList = Sph::with(['requester', 'approver'])
            ->withCount(['items', 'images'])
            ->orderByDesc('tanggal_sph')
            ->orderByDesc('id')
            ->get();

        $totalSph = $sphList->count();
        $now = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $sphBulanIni = $sphList->filter(function ($row) use ($now) {
            return $row->tanggal_sph && $row->tanggal_sph->year === $now->year && $row->tanggal_sph->month === $now->month;
        })->count();
        $totalItemPenawaran = (int) $sphList->sum('items_count');
        $isOwner = $this->isOwner();
        $pendingRequestCount = $sphList->where('request_status', 'Pending')->count();

        return view('pages.SPH.daftar-sph', compact(
            'sphList',
            'totalSph',
            'sphBulanIni',
            'totalItemPenawaran',
            'isOwner',
            'pendingRequestCount'
        ));
    }

    public function create()
    {
        $now = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $hariIni = $now->format('Y-m-d');
        $nomorSph = $this->generateNomorSph($hariIni);

        $defaultPembuka = self::DEFAULT_PEMBUKA_HTML;
        $defaultCatatan = self::DEFAULT_CATATAN;
        $defaultPenutup = self::DEFAULT_PENUTUP;

        return view('pages.SPH.tambah-sph', compact(
            'hariIni',
            'nomorSph',
            'defaultPembuka',
            'defaultCatatan',
            'defaultPenutup'
        ));
    }

    public function generateNumberAjax(Request $request)
    {
        $tanggal = $request->query('tanggal');
        return response()->json([
            'nomor_sph' => $this->generateNomorSph($tanggal),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_sph' => 'required|string|max:120',
            'tanggal_sph' => 'required|date',
            'kota' => 'nullable|string|max:100',
            'lampiran' => 'nullable|string|max:120',
            'perihal' => 'required|string|max:255',
            'tujuan_instansi' => 'required|string|max:255',
            'tujuan_nama' => 'nullable|string|max:255',
            'tujuan_lokasi' => 'nullable|string|max:255',
            'pembuka' => 'nullable|string|max:60000',
            'catatan' => 'nullable|string|max:2000',
            'penutup' => 'nullable|string|max:2000',
            'nama_penandatangan' => 'nullable|string|max:150',
            'jabatan_penandatangan' => 'nullable|string|max:150',
            'uraian_pekerjaan' => 'nullable|array',
            'uraian_pekerjaan.*' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|array',
            'qty_order' => 'nullable|array',
            'harga_satuan' => 'nullable|array',
            'preview_images' => 'nullable|array',
            'preview_images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:15360',
            'preview_captions' => 'nullable|array',
        ], [
            'nomor_sph.required' => 'Nomor surat SPH wajib diisi.',
            'tanggal_sph.required' => 'Tanggal surat wajib diisi.',
            'perihal.required' => 'Hal / Perihal surat wajib diisi.',
            'tujuan_instansi.required' => 'Tujuan / Instansi (Kepada Yth.) wajib diisi.',
            'preview_images.*.mimes' => 'File lampiran desain harus berformat JPG, PNG, WEBP, atau PDF.',
            'preview_images.*.max' => 'Ukuran file lampiran desain maksimal 15 MB.',
        ]);

        DB::beginTransaction();
        try {
            $sph = Sph::create([
                'nomor_sph' => trim($request->nomor_sph),
                'tanggal_sph' => $request->tanggal_sph,
                'kota' => trim((string) ($request->kota ?: 'Medan')),
                'lampiran' => trim((string) ($request->lampiran ?: '1 (Satu) Hal')),
                'perihal' => trim($request->perihal),
                'tujuan_instansi' => trim($request->tujuan_instansi),
                'tujuan_nama' => $request->filled('tujuan_nama') ? trim($request->tujuan_nama) : null,
                'tujuan_lokasi' => trim((string) ($request->tujuan_lokasi ?: 'Ditempat.')),
                'pembuka' => $request->filled('pembuka') ? self::sanitizeRichHtml($request->pembuka) : self::DEFAULT_PEMBUKA,
                'catatan' => $request->filled('catatan') ? trim($request->catatan) : self::DEFAULT_CATATAN,
                'penutup' => $request->filled('penutup') ? trim($request->penutup) : self::DEFAULT_PENUTUP,
                'nama_penandatangan' => trim((string) ($request->nama_penandatangan ?: 'Yusni Kurniasih')),
                'jabatan_penandatangan' => trim((string) ($request->jabatan_penandatangan ?: 'Direktur')),
                'status' => 'Aktif',
                'approval' => 'Lock',
                'created_by' => Auth::id(),
            ]);

            $uraians = $request->input('uraian_pekerjaan', []);
            $spesifikasis = $request->input('spesifikasi', []);
            $qtys = $request->input('qty_order', []);
            $hargas = $request->input('harga_satuan', []);

            foreach ($uraians as $idx => $uraian) {
                $uraianClean = trim((string) $uraian);
                if ($uraianClean === '') {
                    continue;
                }
                $cleanHarga = (int) preg_replace('/[^0-9]/', '', (string) ($hargas[$idx] ?? 0));
                SphItem::create([
                    'sph_id' => $sph->id,
                    'uraian_pekerjaan' => $uraianClean,
                    'spesifikasi' => trim((string) ($spesifikasis[$idx] ?? '')),
                    'qty_order' => trim((string) ($qtys[$idx] ?? '')),
                    'harga_satuan' => $cleanHarga,
                    'urutan' => $idx + 1,
                ]);
            }

            $this->saveUploadedImages($request, $sph);

            DB::commit();
            Alert::success('Berhasil', "Surat SPH {$sph->nomor_sph} berhasil dibuat.");
            return redirect()->route('sph.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error('Gagal Menyimpan', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $this->autoLockExpiredUnlocks();
        $sph = Sph::with(['items', 'images'])->findOrFail($id);
        $isOwner = $this->isOwner();

        if (!$isOwner) {
            if ($sph->status === 'Batal') {
                Alert::error('Akses Ditolak', 'Surat SPH yang sudah dibatalkan tidak dapat diedit.');
                return redirect()->route('sph.index');
            }
            if (!$this->hasActiveEditUnlock($sph)) {
                Alert::error('Akses Ditolak', 'Akses edit SPH terkunci atau batas waktu 6 jam sudah berakhir. Silakan kirim Request Edit ke Owner via WhatsApp terlebih dahulu.');
                return redirect()->route('sph.index');
            }
        }

        $defaultPembuka = self::DEFAULT_PEMBUKA_HTML;
        $defaultCatatan = self::DEFAULT_CATATAN;
        $defaultPenutup = self::DEFAULT_PENUTUP;
        $unlockExpiresAt = (!$isOwner && $sph->approved_at)
            ? Carbon::parse($sph->approved_at)->addHours(self::EDIT_UNLOCK_HOURS)
            : null;

        // Jika SPH lama masih menyimpan item di sph_items dan belum ada tabel di rich text, gabungkan otomatis ke editor
        $pembukaEditorContent = trim((string) ($sph->pembuka ?: $defaultPembuka));
        if ($sph->items->count() > 0 && stripos($pembukaEditorContent, '<table') === false) {
            $baseHtml = self::renderRichHtml($pembukaEditorContent, self::DEFAULT_PEMBUKA);
            $rowsHtml = '';
            foreach ($sph->items as $it) {
                $specHtml = nl2br(e((string) ($it->spesifikasi ?: '-')));
                $qtyHtml = e((string) ($it->qty_order ?: '-'));
                $hargaHtml = 'Rp ' . number_format((int) $it->harga_satuan, 0, ',', '.');
                $rowsHtml .= '<tr>'
                    . '<td>' . e((string) $it->uraian_pekerjaan) . '</td>'
                    . '<td>' . $specHtml . '</td>'
                    . '<td style="text-align: center;">' . $qtyHtml . '</td>'
                    . '<td style="text-align: center;">' . $hargaHtml . '</td>'
                    . '</tr>';
            }
            $pembukaEditorContent = '<p>' . $baseHtml . '</p>'
                . '<table style="width: 100%; border-collapse: collapse;">'
                . '<thead><tr>'
                . '<th style="width: 22%; text-align: center;">Uraian Pekerjaan</th>'
                . '<th style="width: 40%; text-align: center;">Spesifikasi</th>'
                . '<th style="width: 16%; text-align: center;">Qty/<br>Min Order</th>'
                . '<th style="width: 22%; text-align: center;">Harga Satuan</th>'
                . '</tr></thead><tbody>' . $rowsHtml . '</tbody></table>';
        }

        return view('pages.SPH.edit-sph', compact(
            'sph',
            'defaultPembuka',
            'pembukaEditorContent',
            'defaultCatatan',
            'defaultPenutup',
            'isOwner',
            'unlockExpiresAt'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_sph' => 'required|string|max:120',
            'tanggal_sph' => 'required|date',
            'kota' => 'nullable|string|max:100',
            'lampiran' => 'nullable|string|max:120',
            'perihal' => 'required|string|max:255',
            'tujuan_instansi' => 'required|string|max:255',
            'tujuan_nama' => 'nullable|string|max:255',
            'tujuan_lokasi' => 'nullable|string|max:255',
            'pembuka' => 'nullable|string|max:60000',
            'catatan' => 'nullable|string|max:2000',
            'penutup' => 'nullable|string|max:2000',
            'nama_penandatangan' => 'nullable|string|max:150',
            'jabatan_penandatangan' => 'nullable|string|max:150',
            'uraian_pekerjaan' => 'nullable|array',
            'uraian_pekerjaan.*' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|array',
            'qty_order' => 'nullable|array',
            'harga_satuan' => 'nullable|array',
            'preview_images' => 'nullable|array',
            'preview_images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:15360',
            'preview_captions' => 'nullable|array',
            'existing_captions' => 'nullable|array',
            'delete_image_ids' => 'nullable|array',
        ], [
            'preview_images.*.mimes' => 'File lampiran desain harus berformat JPG, PNG, WEBP, atau PDF.',
            'preview_images.*.max' => 'Ukuran file lampiran desain maksimal 15 MB.',
        ]);

        $this->autoLockExpiredUnlocks();
        $sph = Sph::with('images')->findOrFail($id);

        if (!$this->isOwner()) {
            if ($sph->status === 'Batal') {
                Alert::error('Akses Ditolak', 'Surat SPH yang sudah dibatalkan tidak dapat diedit.');
                return redirect()->route('sph.index');
            }
            if (!$this->hasActiveEditUnlock($sph)) {
                Alert::error('Akses Ditolak', 'Akses edit SPH terkunci atau batas waktu 6 jam telah berakhir. Silakan ajukan Request Edit kembali ke Owner.');
                return redirect()->route('sph.index');
            }
        }

        DB::beginTransaction();
        try {
            $updateData = [
                'nomor_sph' => trim($request->nomor_sph),
                'tanggal_sph' => $request->tanggal_sph,
                'kota' => trim((string) ($request->kota ?: 'Medan')),
                'lampiran' => trim((string) ($request->lampiran ?: '1 (Satu) Hal')),
                'perihal' => trim($request->perihal),
                'tujuan_instansi' => trim($request->tujuan_instansi),
                'tujuan_nama' => $request->filled('tujuan_nama') ? trim($request->tujuan_nama) : null,
                'tujuan_lokasi' => trim((string) ($request->tujuan_lokasi ?: 'Ditempat.')),
                'pembuka' => $request->filled('pembuka') ? self::sanitizeRichHtml($request->pembuka) : self::DEFAULT_PEMBUKA,
                'catatan' => $request->filled('catatan') ? trim($request->catatan) : self::DEFAULT_CATATAN,
                'penutup' => $request->filled('penutup') ? trim($request->penutup) : self::DEFAULT_PENUTUP,
                'nama_penandatangan' => trim((string) ($request->nama_penandatangan ?: 'Yusni Kurniasih')),
                'jabatan_penandatangan' => trim((string) ($request->jabatan_penandatangan ?: 'Direktur')),
            ];

            // Akses edit tetap terbuka selama jendela 6 jam sejak disetujui Owner,
            // lalu otomatis terkunci oleh autoLockExpiredUnlocks() setelah 6 jam berakhir.
            $sph->update($updateData);

            SphItem::where('sph_id', $sph->id)->delete();
            $uraians = $request->input('uraian_pekerjaan', []);
            $spesifikasis = $request->input('spesifikasi', []);
            $qtys = $request->input('qty_order', []);
            $hargas = $request->input('harga_satuan', []);

            foreach ($uraians as $idx => $uraian) {
                $uraianClean = trim((string) $uraian);
                if ($uraianClean === '') {
                    continue;
                }
                $cleanHarga = (int) preg_replace('/[^0-9]/', '', (string) ($hargas[$idx] ?? 0));
                SphItem::create([
                    'sph_id' => $sph->id,
                    'uraian_pekerjaan' => $uraianClean,
                    'spesifikasi' => trim((string) ($spesifikasis[$idx] ?? '')),
                    'qty_order' => trim((string) ($qtys[$idx] ?? '')),
                    'harga_satuan' => $cleanHarga,
                    'urutan' => $idx + 1,
                ]);
            }

            // Hapus gambar preview yang ditandai untuk dihapus
            $deleteIds = array_map('intval', $request->input('delete_image_ids', []));
            if (!empty($deleteIds)) {
                $toDelete = SphImage::where('sph_id', $sph->id)->whereIn('id', $deleteIds)->get();
                foreach ($toDelete as $img) {
                    $this->deletePhysicalImage($img->image_path);
                    $img->delete();
                }
            }

            // Update caption gambar existing
            $existingCaptions = $request->input('existing_captions', []);
            foreach ($existingCaptions as $imgId => $cap) {
                if (in_array((int) $imgId, $deleteIds, true)) {
                    continue;
                }
                SphImage::where('sph_id', $sph->id)
                    ->where('id', (int) $imgId)
                    ->update(['caption' => trim((string) $cap)]);
            }

            // Upload gambar baru jika ada
            $this->saveUploadedImages($request, $sph);

            DB::commit();
            Alert::success('Berhasil', "Surat SPH {$sph->nomor_sph} berhasil diperbarui.");
            return redirect()->route('sph.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error('Gagal Memperbarui', $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function cetak($id)
    {
        Carbon::setLocale('id');
        $this->autoLockExpiredUnlocks();
        $sph = Sph::with(['items', 'images'])->findOrFail($id);
        $formatTanggal = Carbon::parse($sph->tanggal_sph)->isoFormat('DD MMMM YYYY');
        $canCustomize = $this->isOwner() || $this->hasActiveEditUnlock($sph);

        return view('pages.SPH.cetak-sph', compact('sph', 'formatTanggal', 'canCustomize'));
    }

    public function updateCustomText(Request $request, $id)
    {
        $this->autoLockExpiredUnlocks();
        $sph = Sph::findOrFail($id);

        if (!$this->isOwner() && !$this->hasActiveEditUnlock($sph)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Surat SPH terkunci atau batas waktu edit 6 jam telah berakhir.',
            ], 403);
        }

        $request->validate([
            'pembuka' => 'nullable|string|max:60000',
            'catatan' => 'nullable|string|max:2000',
            'penutup' => 'nullable|string|max:2000',
            'nama_penandatangan' => 'nullable|string|max:150',
            'jabatan_penandatangan' => 'nullable|string|max:150',
        ]);

        $sph->update([
            'pembuka' => $request->filled('pembuka') ? self::sanitizeRichHtml($request->pembuka) : self::DEFAULT_PEMBUKA,
            'catatan' => $request->filled('catatan') ? trim($request->catatan) : self::DEFAULT_CATATAN,
            'penutup' => $request->filled('penutup') ? trim($request->penutup) : self::DEFAULT_PENUTUP,
            'nama_penandatangan' => $request->filled('nama_penandatangan') ? trim($request->nama_penandatangan) : 'Yusni Kurniasih',
            'jabatan_penandatangan' => $request->filled('jabatan_penandatangan') ? trim($request->jabatan_penandatangan) : 'Direktur',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Teks kustom SPH berhasil disimpan.',
        ]);
    }

    public function requestEdit(Request $request, $id)
    {
        $this->autoLockExpiredUnlocks();
        $sph = Sph::findOrFail($id);

        if ($sph->status === 'Batal') {
            return response()->json([
                'status' => 'error',
                'message' => 'Surat SPH sudah berstatus Batal sehingga tidak dapat diajukan edit.',
            ], 422);
        }

        if ($this->hasActiveEditUnlock($sph)) {
            return response()->json([
                'status' => 'already_unlocked',
                'message' => 'Akses edit SPH ini sudah disetujui Owner.',
                'edit_url' => route('sph.edit', $sph->id),
            ]);
        }

        $sph->update([
            'approval' => 'Pending',
            'request_type' => 'edit',
            'request_status' => 'Pending',
            'request_reason' => null,
            'requested_by' => Auth::id(),
            'requested_at' => now(),
        ]);

        $requesterName = Auth::user()->nama ?? Auth::user()->name ?? 'Admin';
        $approvalUrl = route('sph.approval.page', $sph->id);
        $waText = "Halo Owner, saya *{$requesterName}* ingin mengajukan permintaan *Edit* Surat SPH:\n"
            . "• Nomor SPH : *{$sph->nomor_sph}*\n"
            . "• Tujuan : {$sph->tujuan_instansi}\n"
            . "• Perihal : {$sph->perihal}\n\n"
            . "Mohon ditinjau untuk disetujui / ditolak melalui link berikut:\n{$approvalUrl}";

        $waUrl = 'https://wa.me/' . self::OWNER_WA_NUMBER . '?text=' . rawurlencode($waText);

        return response()->json([
            'status' => 'success',
            'message' => 'Request Edit berhasil dicatat. Mengarahkan ke WhatsApp Owner...',
            'wa_url' => $waUrl,
        ]);
    }

    public function requestBatal(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|min:3|max:1000',
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal 3 karakter.',
        ]);

        $sph = Sph::findOrFail($id);

        if ($sph->status === 'Batal') {
            return response()->json([
                'status' => 'error',
                'message' => 'Surat SPH ini sudah berstatus Batal.',
            ], 422);
        }

        $alasan = trim((string) $request->input('alasan'));

        $sph->update([
            'request_type' => 'batal',
            'request_status' => 'Pending',
            'request_reason' => $alasan,
            'requested_by' => Auth::id(),
            'requested_at' => now(),
        ]);

        $requesterName = Auth::user()->nama ?? Auth::user()->name ?? 'Admin';
        $approvalUrl = route('sph.approval.page', $sph->id);
        $waText = "Halo Owner, saya *{$requesterName}* ingin mengajukan permintaan *Pembatalan* Surat SPH:\n"
            . "• Nomor SPH : *{$sph->nomor_sph}*\n"
            . "• Tujuan : {$sph->tujuan_instansi}\n"
            . "• Perihal : {$sph->perihal}\n"
            . "• Alasan Pembatalan : {$alasan}\n\n"
            . "Mohon ditinjau untuk disetujui / ditolak melalui link berikut:\n{$approvalUrl}";

        $waUrl = 'https://wa.me/' . self::OWNER_WA_NUMBER . '?text=' . rawurlencode($waText);

        return response()->json([
            'status' => 'success',
            'message' => 'Request Pembatalan berhasil dicatat. Mengarahkan ke WhatsApp Owner...',
            'wa_url' => $waUrl,
        ]);
    }

    public function approvalPage($id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat mengakses halaman approval SPH.');
            return redirect()->route('sph.index');
        }

        Carbon::setLocale('id');
        $this->autoLockExpiredUnlocks();
        $sph = Sph::with(['items', 'images', 'requester', 'approver', 'creator'])->findOrFail($id);

        return view('pages.SPH.approval-sph', compact('sph'));
    }

    public function approveEdit(Request $request, $id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menyetujui permintaan edit SPH.');
            return redirect()->route('sph.index');
        }

        $sph = Sph::findOrFail($id);
        if ($sph->status === 'Batal') {
            Alert::error('Tidak Dapat Diproses', 'SPH yang sudah dibatalkan tidak bisa dibuka akses editnya.');
            return redirect()->route('sph.approval.page', $sph->id);
        }

        $sph->update([
            'approval' => 'Unlock',
            'request_type' => $sph->request_type ?: 'edit',
            'request_status' => 'Approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        Alert::success('Disetujui', "Akses Edit untuk SPH {$sph->nomor_sph} telah dibuka selama " . self::EDIT_UNLOCK_HOURS . " jam.");
        return redirect()->route('sph.approval.page', $sph->id);
    }

    public function approveBatal(Request $request, $id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menyetujui pembatalan SPH.');
            return redirect()->route('sph.index');
        }

        $sph = Sph::findOrFail($id);
        $alasanInput = trim((string) $request->input('alasan_batal', ''));
        $alasanFinal = $alasanInput !== ''
            ? $alasanInput
            : (trim((string) $sph->request_reason) !== '' ? trim((string) $sph->request_reason) : 'Dibatalkan oleh Owner');

        $sph->update([
            'status' => 'Batal',
            'approval' => 'Lock',
            'alasan_batal' => $alasanFinal,
            'request_type' => 'batal',
            'request_status' => 'Approved',
            'request_reason' => $alasanFinal,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        Alert::success('SPH Dibatalkan', "Surat SPH {$sph->nomor_sph} berhasil dibatalkan.");
        return redirect()->route('sph.approval.page', $sph->id);
    }

    public function rejectRequest(Request $request, $id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menolak permintaan SPH.');
            return redirect()->route('sph.index');
        }

        $sph = Sph::findOrFail($id);
        $sph->update([
            'approval' => 'Lock',
            'request_status' => 'Rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        Alert::info('Permintaan Ditolak', "Permintaan untuk SPH {$sph->nomor_sph} telah ditolak.");
        return redirect()->route('sph.approval.page', $sph->id);
    }

    public function lockSph(Request $request, $id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat mengunci akses edit SPH.');
            return redirect()->route('sph.index');
        }

        $sph = Sph::findOrFail($id);
        $sph->update([
            'approval' => 'Lock',
            'approved_at' => null,
        ]);

        Alert::success('Terkunci', "Akses edit SPH {$sph->nomor_sph} berhasil dikunci kembali.");
        return redirect()->route('sph.approval.page', $sph->id);
    }

    public function previewImage($imageId)
    {
        $img = SphImage::findOrFail($imageId);
        $relativePath = ltrim(str_replace('\\', '/', (string) $img->image_path), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            abort(404);
        }

        $candidates = array_unique([
            public_path($relativePath),
            base_path('public/' . $relativePath),
            base_path('../public_html/pos/' . $relativePath),
            storage_path('app/public/' . $relativePath),
        ]);

        foreach ($candidates as $fullPath) {
            if (File::isFile($fullPath)) {
                $headers = [
                    'Content-Disposition' => 'inline; filename="' . str_replace('"', '', basename($fullPath)) . '"',
                ];
                if (strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) === 'pdf') {
                    $headers['Content-Type'] = 'application/pdf';
                }
                return response()->file($fullPath, $headers);
            }
        }

        abort(404);
    }

    public function destroy($id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menghapus Surat SPH.');
            return redirect()->route('sph.index');
        }

        $sph = Sph::with('images')->findOrFail($id);
        foreach ($sph->images as $img) {
            $this->deletePhysicalImage($img->image_path);
        }
        $sph->delete();

        Alert::success('Berhasil', 'Surat SPH berhasil dihapus.');
        return redirect()->route('sph.index');
    }

    private function saveUploadedImages(Request $request, Sph $sph): void
    {
        if (!$request->hasFile('preview_images')) {
            return;
        }

        $files = $request->file('preview_images');
        $captions = $request->input('preview_captions', []);
        $uploadDir = public_path('uploads/sph');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $nextOrder = (int) SphImage::where('sph_id', $sph->id)->max('urutan');
        foreach ($files as $idx => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $nextOrder++;
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $fileName = 'sph_' . $sph->id . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $fileName);

            SphImage::create([
                'sph_id' => $sph->id,
                'image_path' => 'uploads/sph/' . $fileName,
                'caption' => trim((string) ($captions[$idx] ?? '')),
                'urutan' => $nextOrder,
            ]);
        }
    }

    private function deletePhysicalImage(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (str_contains($clean, '..')) {
            return;
        }
        $fullPath = public_path($clean);
        if (File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
