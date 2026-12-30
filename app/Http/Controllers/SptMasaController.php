<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\PenjualanTokabe;
use App\Models\SptMasa;
use App\Models\SptMasaBuktiPotong;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;

class SptMasaController extends Controller
{
    public const JENIS_PAJAK_LIST = [
        'SPT Masa PPN',
        'PPh Pasal 23',
        'PPh Pasal 21',
        'PPh Pasal 4 Ayat (2) / Final',
        'PPh Pasal 22',
        'PPh Pasal 25',
    ];

    public const OWNER_WA_NUMBER = '628116029999';
    public const EDIT_UNLOCK_HOURS = 6;

    private function isOwner(): bool
    {
        return Auth::check() && Auth::user()->isOwner();
    }

    private function autoLockExpiredUnlocks(): void
    {
        $cutoff = now()->subHours(self::EDIT_UNLOCK_HOURS);
        SptMasa::where('approval', 'Unlock')
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('approved_at')
                    ->orWhere('approved_at', '<=', $cutoff);
            })
            ->update(['approval' => 'Lock', 'approved_at' => null]);
    }

    private function hasActiveEditUnlock(SptMasa $spt): bool
    {
        if ($spt->approval !== 'Unlock' || empty($spt->approved_at)) {
            return false;
        }
        return Carbon::parse($spt->approved_at)->gt(now()->subHours(self::EDIT_UNLOCK_HOURS));
    }

    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $today = Carbon::today()->toDateString();

        // Auto-lock SPT Masa yang sudah dibuka (Unlock) lebih dari 6 jam
        $this->autoLockExpiredUnlocks();

        // Sinkronisasi status Terlambat secara otomatis hanya untuk SPT Kurang Bayar yang melewati jatuh tempo
        SptMasa::whereIn('status', ['Belum Dibayar', 'Menunggu Pembayaran'])
            ->where(function ($q) {
                $q->whereNull('status_kb_lb')
                    ->orWhere('status_kb_lb', 'Kurang Bayar');
            })
            ->whereDate('tgl_jatuh_tempo', '<', $today)
            ->update(['status' => 'Terlambat']);

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        $filterBulan = $request->query('masa_pajak_bulan', 'all');
        $filterTahun = $request->query('masa_pajak_tahun', (string) $currentYear);
        $filterJenis = $request->query('jenis_pajak', 'all');
        $filterStatus = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = SptMasa::with(['creator', 'requester', 'approver', 'buktiPotong']);

        if ($filterBulan !== 'all' && $filterBulan !== '') {
            $query->where('masa_pajak_bulan', (int) $filterBulan);
        }

        if ($filterTahun !== 'all' && $filterTahun !== '') {
            $query->where('masa_pajak_tahun', (int) $filterTahun);
        }

        if ($filterJenis !== 'all' && $filterJenis !== '') {
            if ($filterJenis === 'SPT Masa PPN') {
                $query->whereIn('jenis_pajak', ['SPT Masa PPN', 'PPN Masa']);
            } else {
                $query->where('jenis_pajak', $filterJenis);
            }
        }

        if ($filterStatus !== 'all' && $filterStatus !== '') {
            $query->where('status', $filterStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_spt', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_billing', 'LIKE', "%{$search}%")
                    ->orWhere('jenis_pajak', 'LIKE', "%{$search}%")
                    ->orWhere('ntpn', 'LIKE', "%{$search}%")
                    ->orWhere('keterangan', 'LIKE', "%{$search}%")
                    ->orWhereHas('buktiPotong', function ($bq) use ($search) {
                        $bq->where('nomor_bpu', 'LIKE', "%{$search}%")
                            ->orWhere('nama_lawan_transaksi', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Statistik berdasarkan filter aktif
        $totalKewajibanDicatat = (int) (clone $query)->sum('nominal_pajak');
        $totalSudahDibayar = (int) (clone $query)->where('status', 'Lunas')->sum('nominal_pajak');
        $totalBelumDibayar = (int) (clone $query)->whereIn('status', ['Belum Dibayar', 'Menunggu Pembayaran', 'Terlambat'])->sum('nominal_pajak');
        $totalLebihBayar = (int) (clone $query)->sum('nominal_lebih_bayar');
        $jumlahTerlambat = (int) (clone $query)->where('status', 'Terlambat')->count();

        $sptList = $query
            ->orderByDesc('masa_pajak_tahun')
            ->orderByDesc('masa_pajak_bulan')
            ->orderByDesc('id')
            ->get();

        // Rekapitulasi Bulanan dalam Tahun Terpilih (mengikuti jenis pajak aktif dari sidebar/filter)
        $rekapTahun = ($filterTahun !== 'all' && $filterTahun !== '') ? (int) $filterTahun : $currentYear;
        $rekapQuery = SptMasa::where('masa_pajak_tahun', $rekapTahun);
        if ($filterJenis !== 'all' && $filterJenis !== '') {
            if ($filterJenis === 'SPT Masa PPN') {
                $rekapQuery->whereIn('jenis_pajak', ['SPT Masa PPN', 'PPN Masa']);
            } else {
                $rekapQuery->where('jenis_pajak', $filterJenis);
            }
        }
        $rekapRows = $rekapQuery
            ->select(
                'masa_pajak_bulan',
                DB::raw('COUNT(*) as total_spt'),
                DB::raw('SUM(nominal_pajak) as total_kewajiban'),
                DB::raw("SUM(CASE WHEN status = 'Lunas' THEN nominal_pajak ELSE 0 END) as total_lunas"),
                DB::raw("SUM(CASE WHEN status IN ('Belum Dibayar', 'Menunggu Pembayaran', 'Terlambat') THEN nominal_pajak ELSE 0 END) as total_belum_lunas"),
                DB::raw('SUM(COALESCE(nominal_lebih_bayar, 0)) as total_lebih_bayar')
            )
            ->groupBy('masa_pajak_bulan')
            ->orderBy('masa_pajak_bulan')
            ->get()
            ->keyBy('masa_pajak_bulan');

        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $rekapBulanan = [];
        foreach ($bulanNames as $num => $nama) {
            $row = $rekapRows->get($num);
            $rekapBulanan[$num] = [
                'bulan'             => $num,
                'nama_bulan'        => $nama,
                'total_spt'         => $row ? (int) $row->total_spt : 0,
                'total_kewajiban'   => $row ? (int) $row->total_kewajiban : 0,
                'total_lunas'       => $row ? (int) $row->total_lunas : 0,
                'total_belum_lunas' => $row ? (int) $row->total_belum_lunas : 0,
                'total_lebih_bayar' => $row ? (int) $row->total_lebih_bayar : 0,
            ];
        }

        // Daftar tahun tersedia
        $availableYears = SptMasa::select('masa_pajak_tahun')
            ->distinct()
            ->orderByDesc('masa_pajak_tahun')
            ->pluck('masa_pajak_tahun')
            ->toArray();

        if (!in_array($currentYear, $availableYears)) {
            array_unshift($availableYears, $currentYear);
        }
        if (!in_array($currentYear - 1, $availableYears)) {
            $availableYears[] = $currentYear - 1;
        }
        rsort($availableYears);

        $jenisPajakList = self::JENIS_PAJAK_LIST;

        return view('pages.spt-masa.index', compact(
            'sptList',
            'totalKewajibanDicatat',
            'totalSudahDibayar',
            'totalBelumDibayar',
            'totalLebihBayar',
            'jumlahTerlambat',
            'rekapBulanan',
            'rekapTahun',
            'availableYears',
            'jenisPajakList',
            'bulanNames',
            'filterBulan',
            'filterTahun',
            'filterJenis',
            'filterStatus',
            'search',
            'currentYear',
            'currentMonth'
        ));
    }

    /**
     * Endpoint AJAX: Tarik otomatis ringkasan Penyerahan (Penjualan Tokabe) & Perolehan (Pembelian Vendor)
     * untuk mengisi Formulir Induk SPT Masa PPN sesuai periode bulan & tahun.
     */
    public function tarikDataTransaksiAjax(Request $request)
    {
        $bulan = (int) $request->query('bulan', date('n'));
        $tahun = (int) $request->query('tahun', date('Y'));

        // 1. Data Penjualan (Pajak Keluaran - Bagian I)
        $invoices = PenjualanTokabe::whereYear('tgl_penjualan', $tahun)
            ->whereMonth('tgl_penjualan', $bulan)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'Batal');
            })
            ->where(function ($q) {
                $q->whereNull('jenis_pembayaran')->orWhere('jenis_pembayaran', '!=', 'PO');
            })
            ->get();

        // Hitung DPP (total_harga) & nominal PPN Rupiah per invoice (kolom `ppn` di penjualan_tokabe adalah persentase, bukan Rupiah)
        $calcInvPpn = function ($inv): array {
            $dpp = (float) ($inv->total_harga ?? 0);
            $ppnPct = (float) ($inv->ppn ?? 0);
            $hasDiskon = (float) ($inv->diskon ?? 0) > 0;
            $hasPotongan = (float) ($inv->potongan ?? 0) > 0;
            $hasPph = (float) ($inv->pph ?? 0) > 0;

            if ($ppnPct > 0) {
                $ppnNom = (int) round($dpp * ($ppnPct / 100));
            } elseif (!$hasDiskon && !$hasPotongan && !$hasPph && (float) ($inv->total_pembayaran ?? 0) > $dpp && $dpp > 0) {
                $ppnNom = (int) round((float) $inv->total_pembayaran - $dpp);
            } else {
                $ppnNom = 0;
            }

            $kode = trim((string) ($inv->kode_ppn ?? ''));
            if ($kode === '' && !empty($inv->is_telkomsel)) {
                $kode = '03';
            }

            return [
                'dpp'  => (int) round($dpp),
                'ppn'  => $ppnNom,
                'kode' => $kode,
            ];
        };

        $ia2HargaJual = 0;
        $ia2Ppn = 0;
        $ia4HargaJual = 0;
        $ia4Ppn = 0;
        $ia6HargaJual = 0;
        $ia6Ppn = 0;
        $ibTidakTerutang = 0;

        foreach ($invoices as $inv) {
            $row = $calcInvPpn($inv);
            if ($row['ppn'] <= 0) {
                $ibTidakTerutang += $row['dpp'];
                continue;
            }

            if (in_array($row['kode'], ['04', '05'], true)) {
                // I.A.2: Dipungut sendiri dengan DPP Nilai Lain (Kode Faktur 04 / 05)
                $ia2HargaJual += $row['dpp'];
                $ia2Ppn += $row['ppn'];
            } elseif (in_array($row['kode'], ['02', '03'], true)) {
                // I.A.6: Dipungut oleh Pemungut PPN (Kode Faktur 02 / 03 - Instansi Pemerintah / BUMN)
                $ia6HargaJual += $row['dpp'];
                $ia6Ppn += $row['ppn'];
            } else {
                // I.A.4: Dipungut sendiri lainnya (Kode Faktur 01, 09, 10, atau kosong namun ada PPN)
                $ia4HargaJual += $row['dpp'];
                $ia4Ppn += $row['ppn'];
            }
        }

        $ia2DppNilaiLain = (int) round($ia2HargaJual * 11 / 12);
        $ia4Dpp = $ia4HargaJual;
        $ia6DppNilaiLain = (int) round($ia6HargaJual * 11 / 12);

        // 2. Data Pembelian Vendor (Pajak Masukan - Bagian II & PPh 23 Terutang)
        $pembelians = Pembelian::with('vendor')
            ->withSum('barang', 'total')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'Batal');
            })
            ->get();

        $iibHargaPerolehan = 0;
        $iibPpnMasukan = 0;
        $iicHargaPerolehan = 0;
        $iicPpnMasukan = 0;
        $iihPerolehanNonKredit = 0;

        $pph23Dpp = 0;
        $pph23Nominal = 0;
        $pph23Count = 0;
        $pph23SummaryParts = [];

        foreach ($pembelians as $p) {
            $ppnNom = (float) ($p->ppn_nominal ?? 0);
            $pphNom = (float) ($p->pph_nominal ?? 0);
            $barangSubtotal = (float) ($p->barang_sum_total ?? 0);
            $dppPembelian = $barangSubtotal > 0
                ? $barangSubtotal
                : max(0, (float) $p->jumlah_harga - $ppnNom);

            if ($ppnNom > 0) {
                $canCredit = $p->is_ppn_kredit === null ? true : (bool) $p->is_ppn_kredit;
                $kodeFp = trim((string) ($p->kode_faktur_pajak ?? '04'));
                if (!$canCredit) {
                    $iihPerolehanNonKredit += (int) round($dppPembelian);
                } elseif (in_array($kodeFp, ['01', '09', '10'], true)) {
                    $iicHargaPerolehan += (int) round($dppPembelian);
                    $iicPpnMasukan += (int) round($ppnNom);
                } else {
                    $iibHargaPerolehan += (int) round($dppPembelian);
                    $iibPpnMasukan += (int) round($ppnNom);
                }
            } else {
                $iihPerolehanNonKredit += (int) round($dppPembelian);
            }

            if ($pphNom > 0) {
                $pph23Dpp += (int) round($dppPembelian);
                $pph23Nominal += (int) round($pphNom);
                $pph23Count++;
                if (count($pph23SummaryParts) < 5) {
                    $vName = optional($p->vendor)->nama_vendor ?: 'Vendor';
                    $pph23SummaryParts[] = "{$vName} ({$p->nomor_inv})";
                }
            }
        }

        $iibDppNilaiLain = (int) round($iibHargaPerolehan * 11 / 12);
        $iicDpp = $iicHargaPerolehan;

        // 3. Cek Kompensasi Kelebihan PPN Masa Sebelumnya (II.E) — hanya jika BUKAN Restitusi, ambil pembetulan terbaru
        $prevDate = Carbon::createFromDate($tahun, $bulan, 1)->subMonth();
        $prevSpt = SptMasa::where('masa_pajak_tahun', $prevDate->year)
            ->where('masa_pajak_bulan', $prevDate->month)
            ->whereIn('jenis_pajak', ['SPT Masa PPN', 'PPN Masa'])
            ->orderByDesc('pembetulan_ke')
            ->orderByDesc('id')
            ->first();

        $iieKompensasiSebelumnya = (
            $prevSpt
            && $prevSpt->status_kb_lb === 'Lebih Bayar'
            && stripos((string) ($prevSpt->opsi_lebih_bayar ?? ''), 'Restitusi') === false
        ) ? (int) ($prevSpt->nominal_lebih_bayar ?? 0) : 0;

        // Jatuh tempo SPT Masa PPN = akhir bulan berikutnya; PPh Masa = tanggal 15 bulan berikutnya
        $jatuhTempoPpn = Carbon::createFromDate($tahun, $bulan, 1)->addMonth()->endOfMonth()->toDateString();
        $jatuhTempoPph = Carbon::createFromDate($tahun, $bulan, 1)->addMonth()->day(15)->toDateString();

        return response()->json([
            'success' => true,
            'jatuh_tempo_ppn' => $jatuhTempoPpn,
            'jatuh_tempo_pph' => $jatuhTempoPph,
            'jumlah_invoice' => $invoices->count(),
            'jumlah_pembelian' => $pembelians->count(),
            'pph23_vendor' => [
                'dpp' => $pph23Dpp,
                'nominal_pph' => $pph23Nominal,
                'tarif' => $pph23Dpp > 0 ? round(($pph23Nominal * 100) / $pph23Dpp, 2) : 2,
                'count' => $pph23Count,
                'keterangan' => $pph23Count > 0
                    ? ('Potongan PPh 23 dari ' . $pph23Count . ' Pembelian Vendor: ' . implode(', ', $pph23SummaryParts) . ($pph23Count > 5 ? ', ...' : ''))
                    : '',
            ],
            'data' => [
                'ia2_harga_jual'   => $ia2HargaJual,
                'ia2_dpp'          => $ia2DppNilaiLain,
                'ia2_ppn'          => $ia2Ppn,
                'ia4_harga_jual'   => $ia4HargaJual,
                'ia4_dpp'          => $ia4Dpp,
                'ia4_ppn'          => $ia4Ppn,
                'ia6_harga_jual'   => $ia6HargaJual,
                'ia6_dpp'          => $ia6DppNilaiLain,
                'ia6_ppn'          => $ia6Ppn,
                'ib_tidak_terutang'=> $ibTidakTerutang,
                'iib_harga'        => $iibHargaPerolehan,
                'iib_dpp'          => $iibDppNilaiLain,
                'iib_ppn'          => $iibPpnMasukan,
                'iic_harga'        => $iicHargaPerolehan,
                'iic_dpp'          => $iicDpp,
                'iic_ppn'          => $iicPpnMasukan,
                'iie_kompensasi'   => $iieKompensasiSebelumnya,
                'iih_non_kredit'   => $iihPerolehanNonKredit,
            ],
        ]);
    }

    private function cleanCurrency($val): int
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $val);
        return $clean !== '' ? (int) $clean : 0;
    }

    /**
     * Cek apakah data SPT Masa yang akan disimpan / diperbarui merupakan duplikat.
     * Mengembalikan pesan error (string) jika duplikat, atau null jika aman.
     */
    private function findDuplicateMessage(
        string $jenisPajak,
        int $bulan,
        int $tahun,
        int $pembetulanKe,
        int $dpp,
        int $nominalPajak,
        ?string $nomorBilling,
        ?string $ntpn,
        ?string $keterangan,
        ?int $ignoreId = null
    ): ?string {
        $isPpn = in_array($jenisPajak, ['SPT Masa PPN', 'PPN Masa'], true);
        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $masaLabel = ($bulanNames[$bulan] ?? $bulan) . ' ' . $tahun;
        $pembLabel = $pembetulanKe === 0 ? 'NORMAL' : "Pembetulan Ke-{$pembetulanKe}";

        $baseQuery = function () use ($ignoreId) {
            $q = SptMasa::query();
            if ($ignoreId !== null) {
                $q->where('id', '!=', $ignoreId);
            }
            return $q;
        };

        // 1. Kode Billing unik (jika diisi)
        $cleanBilling = trim((string) $nomorBilling);
        if ($cleanBilling !== '') {
            $dupBilling = $baseQuery()->where('nomor_billing', $cleanBilling)->first();
            if ($dupBilling) {
                return "Kode Billing {$cleanBilling} sudah tercatat pada SPT {$dupBilling->nomor_spt} ({$dupBilling->jenis_pajak} — {$dupBilling->masa_pajak_label}).";
            }
        }

        // 2. NTPN unik (jika diisi)
        $cleanNtpn = trim((string) $ntpn);
        if ($cleanNtpn !== '') {
            $dupNtpn = $baseQuery()->where('ntpn', $cleanNtpn)->first();
            if ($dupNtpn) {
                return "NTPN {$cleanNtpn} sudah tercatat pada SPT {$dupNtpn->nomor_spt} ({$dupNtpn->jenis_pajak} — {$dupNtpn->masa_pajak_label}).";
            }
        }

        // 3. SPT Masa PPN: maksimal 1 per (Masa Pajak + Status Pembetulan)
        if ($isPpn) {
            $dupPpn = $baseQuery()
                ->whereIn('jenis_pajak', ['SPT Masa PPN', 'PPN Masa'])
                ->where('masa_pajak_bulan', $bulan)
                ->where('masa_pajak_tahun', $tahun)
                ->where('pembetulan_ke', $pembetulanKe)
                ->first();

            if ($dupPpn) {
                return "SPT Masa PPN untuk masa {$masaLabel} ({$pembLabel}) sudah tercatat ({$dupPpn->nomor_spt}). Jika ini revisi, pilih Status SPT 'Pembetulan' berikutnya atau edit data yang sudah ada.";
            }
            return null;
        }

        // 4. Non-PPN (PPh 23, PPh 21, PPh 4(2), dll.):
        // 4a. Cek nomor Bukti Potong (BPPU / BPNR / BP21 / BPMP / BPA1 / BPA2) jika ada di keterangan
        $cleanKet = trim((string) $keterangan);
        if ($cleanKet !== '' && preg_match('/\b((?:BPPU|BPNR|BP21|BPMP|BPA1|BPA2)\s+[A-Z0-9\-\/]{6,30})\b/i', $cleanKet, $bpMatch)) {
            $bpCode = strtoupper(preg_replace('/\s+/', ' ', trim($bpMatch[1])));
            $dupBp = $baseQuery()
                ->where('keterangan', 'LIKE', '%' . $bpCode . '%')
                ->first();
            if ($dupBp) {
                return "Bukti Potong {$bpCode} sudah pernah diinput sebelumnya pada {$dupBp->nomor_spt} ({$dupBp->jenis_pajak} — {$dupBp->masa_pajak_label}).";
            }
        }

        // 4b. Cek duplikat persis (jenis, masa, pembetulan, DPP, nominal, & keterangan sama persis)
        $dupExact = $baseQuery()
            ->where('jenis_pajak', $jenisPajak)
            ->where('masa_pajak_bulan', $bulan)
            ->where('masa_pajak_tahun', $tahun)
            ->where('pembetulan_ke', $pembetulanKe)
            ->where('dpp', $dpp)
            ->where('nominal_pajak', $nominalPajak)
            ->whereRaw("COALESCE(TRIM(keterangan), '') = ?", [$cleanKet])
            ->first();

        if ($dupExact) {
            return "Data {$jenisPajak} masa {$masaLabel} ({$pembLabel}) dengan DPP Rp " . number_format($dpp, 0, ',', '.') . " & nominal Rp " . number_format($nominalPajak, 0, ',', '.') . " yang sama persis sudah tercatat ({$dupExact->nomor_spt}). Jika transaksi berbeda, tambahkan pembeda pada kolom Catatan.";
        }

        return null;
    }

    private function extractRincianPpnFromRequest(Request $request): array
    {
        $inputMode = $request->input('ppn_input_mode');
        $useSimple = $inputMode === 'simple' || (
            $inputMode !== 'detail'
            && ($request->has('simple_ppn_keluaran') || $request->has('simple_ppn_masukan'))
        );

        if ($useSimple) {
            $iiiaPpnDipungutSendiri = $this->cleanCurrency($request->input('simple_ppn_keluaran', 0));
            $ia6Ppn                 = $this->cleanCurrency($request->input('simple_ppn_pemungut', 0));
            $iigPajakMasukanKredit  = $this->cleanCurrency($request->input('simple_ppn_masukan', 0));
            $omzetInput             = $this->cleanCurrency($request->input('simple_omzet', 0));

            $ia6Harga = $ia6Ppn > 0 ? (int) round($ia6Ppn / 0.11) : 0;
            $ia6Dpp   = $ia6Harga > 0 ? (int) round($ia6Harga * 11 / 12) : 0;

            $ia2Ppn   = $iiiaPpnDipungutSendiri;
            $ia2Harga = $ia2Ppn > 0 ? (int) round($ia2Ppn / 0.11) : 0;
            $ia2Dpp   = $ia2Harga > 0 ? (int) round($ia2Harga * 11 / 12) : 0;

            $jumlahPenyerahanTerutang = $omzetInput > 0 ? $omzetInput : ($ia2Harga + $ia6Harga);
            $jumlahSeluruhPenyerahan  = $jumlahPenyerahanTerutang;
            $jumlahPpnKeluaranTotal   = $ia2Ppn + $ia6Ppn;

            $iibPpn   = $iigPajakMasukanKredit;
            $iibHarga = $iibPpn > 0 ? (int) round($iibPpn / 0.11) : 0;
            $iibDpp   = $iibHarga > 0 ? (int) round($iibHarga * 11 / 12) : 0;

            $ia4Harga = 0;
            $ia4Dpp = 0;
            $ia4Ppn = 0;
            $ibTidakTerutang = 0;
            $iicHarga = 0;
            $iicDpp = 0;
            $iicPpn = 0;
            $iieKompensasi = 0;
            $iihNonKredit = 0;
            $iijJumlahPerolehan = $iibHarga;
            $iiibPpnDisetorDimuka = 0;
            $iiicPajakMasukan = $iigPajakMasukanKredit;
            $iiieSelisih = $iiiaPpnDipungutSendiri - $iiicPajakMasukan;
        } else {
            // Bagian I: Penyerahan Barang dan Jasa
            $ia2Harga = $this->cleanCurrency($request->input('ia2_harga_jual', 0));
            $ia2Dpp   = $this->cleanCurrency($request->input('ia2_dpp', 0));
            $ia2Ppn   = $this->cleanCurrency($request->input('ia2_ppn', 0));

            $ia4Harga = $this->cleanCurrency($request->input('ia4_harga_jual', 0));
            $ia4Dpp   = $this->cleanCurrency($request->input('ia4_dpp', 0));
            $ia4Ppn   = $this->cleanCurrency($request->input('ia4_ppn', 0));

            $ia6Harga = $this->cleanCurrency($request->input('ia6_harga_jual', 0));
            $ia6Dpp   = $this->cleanCurrency($request->input('ia6_dpp', 0));
            $ia6Ppn   = $this->cleanCurrency($request->input('ia6_ppn', 0));

            $ibTidakTerutang = $this->cleanCurrency($request->input('ib_tidak_terutang', 0));

            $jumlahPenyerahanTerutang = $ia2Harga + $ia4Harga + $ia6Harga;
            $jumlahSeluruhPenyerahan  = $jumlahPenyerahanTerutang + $ibTidakTerutang;
            $jumlahPpnKeluaranTotal   = $ia2Ppn + $ia4Ppn + $ia6Ppn;

            // Bagian II: Perolehan Barang dan Jasa (Pajak Masukan)
            $iibHarga      = $this->cleanCurrency($request->input('iib_harga', 0));
            $iibDpp        = $this->cleanCurrency($request->input('iib_dpp', 0));
            $iibPpn        = $this->cleanCurrency($request->input('iib_ppn', 0));
            $iicHarga      = $this->cleanCurrency($request->input('iic_harga', 0));
            $iicDpp        = $this->cleanCurrency($request->input('iic_dpp', 0));
            $iicPpn        = $this->cleanCurrency($request->input('iic_ppn', 0));
            $iieKompensasi = $this->cleanCurrency($request->input('iie_kompensasi', 0));
            $iihNonKredit  = $this->cleanCurrency($request->input('iih_non_kredit', 0));

            $iigPajakMasukanKredit = $iibPpn + $iicPpn + $iieKompensasi;
            $iijJumlahPerolehan    = $iibHarga + $iicHarga + $iihNonKredit;

            // Bagian III: Penghitungan PPN Kurang Bayar / Lebih Bayar
            $iiiaPpnDipungutSendiri = $ia2Ppn + $ia4Ppn;
            $iiibPpnDisetorDimuka   = $this->cleanCurrency($request->input('iiib_disetor_dimuka', 0));
            $iiicPajakMasukan       = $iigPajakMasukanKredit;
            $iiieSelisih            = $iiiaPpnDipungutSendiri - $iiibPpnDisetorDimuka - $iiicPajakMasukan;
        }

        if ($iiieSelisih > 0) {
            $statusKbLb = 'Kurang Bayar';
            $nominalKurangBayar = $iiieSelisih;
            $nominalLebihBayar = 0;
        } elseif ($iiieSelisih < 0) {
            $statusKbLb = 'Lebih Bayar';
            $nominalKurangBayar = 0;
            $nominalLebihBayar = abs($iiieSelisih);
        } else {
            $statusKbLb = 'Nihil';
            $nominalKurangBayar = 0;
            $nominalLebihBayar = 0;
        }

        return [
            'status_kb_lb'         => $statusKbLb,
            'nominal_kurang_bayar' => $nominalKurangBayar,
            'nominal_lebih_bayar'  => $nominalLebihBayar,
            'total_dpp_penyerahan' => $jumlahSeluruhPenyerahan,
            'rincian'              => [
                'ia2_harga_jual'            => $ia2Harga,
                'ia2_dpp'                   => $ia2Dpp,
                'ia2_ppn'                   => $ia2Ppn,
                'ia4_harga_jual'            => $ia4Harga,
                'ia4_dpp'                   => $ia4Dpp,
                'ia4_ppn'                   => $ia4Ppn,
                'ia6_harga_jual'            => $ia6Harga,
                'ia6_dpp'                   => $ia6Dpp,
                'ia6_ppn'                   => $ia6Ppn,
                'ia_jumlah_harga'           => $jumlahPenyerahanTerutang,
                'ia_jumlah_ppn'             => $jumlahPpnKeluaranTotal,
                'ib_tidak_terutang'         => $ibTidakTerutang,
                'ic_seluruh_penyerahan'     => $jumlahSeluruhPenyerahan,
                'iib_harga'                 => $iibHarga,
                'iib_dpp'                   => $iibDpp,
                'iib_ppn'                   => $iibPpn,
                'iic_harga'                 => $iicHarga,
                'iic_dpp'                   => $iicDpp,
                'iic_ppn'                   => $iicPpn,
                'iie_kompensasi'            => $iieKompensasi,
                'iig_pajak_masukan'         => $iigPajakMasukanKredit,
                'iih_non_kredit'            => $iihNonKredit,
                'iij_jumlah_perolehan'      => $iijJumlahPerolehan,
                'iiia_ppn_dipungut_sendiri' => $iiiaPpnDipungutSendiri,
                'iiib_disetor_dimuka'       => $iiibPpnDisetorDimuka,
                'iiic_pajak_masukan'        => $iiicPajakMasukan,
                'iiie_selisih'              => $iiieSelisih,
            ],
        ];
    }

    public function store(Request $request)
    {
        $jenisPajak = $request->input('jenis_pajak', 'SPT Masa PPN');
        $isPpnInduk = in_array($jenisPajak, ['SPT Masa PPN', 'PPN Masa'], true);

        if ($request->has('dpp')) {
            $request->merge(['dpp' => $this->cleanCurrency($request->dpp)]);
        }
        if ($request->has('nominal_pajak')) {
            $request->merge(['nominal_pajak' => $this->cleanCurrency($request->nominal_pajak)]);
        }

        $rules = [
            'masa_pajak_bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'masa_pajak_tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'pembetulan_ke'    => ['nullable', 'integer', 'min:0', 'max:99'],
            'jenis_pajak'      => ['required', 'string', 'max:100'],
            'nomor_billing'    => ['nullable', 'string', 'max:100'],
            'tgl_billing'      => ['nullable', 'date'],
            'tgl_jatuh_tempo'  => ['required', 'date'],
            'tgl_lapor'        => ['nullable', 'date'],
            'dpp'              => ['nullable', 'numeric', 'min:0'],
            'tarif_persen'     => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nominal_pajak'    => $isPpnInduk ? ['nullable', 'integer', 'min:0'] : ['required', 'integer', 'min:0'],
            'tgl_bayar'        => ['nullable', 'date'],
            'ntpn'             => ['nullable', 'string', 'max:100'],
            'bukti_bayar'      => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf,webp', 'max:10240'],
            'keterangan'       => ['nullable', 'string', 'max:1000'],
        ];

        $request->validate($rules, [
            'masa_pajak_bulan.required' => 'Bulan masa pajak wajib dipilih.',
            'masa_pajak_tahun.required' => 'Tahun masa pajak wajib diisi.',
            'jenis_pajak.required'      => 'Jenis pajak wajib dipilih.',
            'tgl_jatuh_tempo.required'  => 'Tanggal jatuh tempo penyampaian/pembayaran wajib diisi.',
            'nominal_pajak.required'    => 'Nominal kewajiban pajak wajib diisi.',
            'nominal_pajak.min'         => 'Nominal kewajiban pajak tidak boleh negatif.',
            'bukti_bayar.mimes'         => 'Dokumen SPT / bukti bayar harus berupa file PDF, JPG, PNG, atau WEBP.',
            'bukti_bayar.max'           => 'Ukuran dokumen maksimal 10 MB.',
        ]);

        $pembetulanKe = (int) $request->input('pembetulan_ke', 0);
        $tglLapor = $request->input('tgl_lapor') ?: null;

        if ($isPpnInduk) {
            $ppnCalc = $this->extractRincianPpnFromRequest($request);
            $statusKbLb = $ppnCalc['status_kb_lb'];
            $dppVal = $ppnCalc['total_dpp_penyerahan'];
            $tarifVal = 11.0;
            $nominalKurangBayar = $ppnCalc['nominal_kurang_bayar'];
            $nominalLebihBayar = $ppnCalc['nominal_lebih_bayar'];
            $rincianSpt = $ppnCalc['rincian'];
            $opsiLebihBayar = $statusKbLb === 'Lebih Bayar'
                ? ($request->input('opsi_lebih_bayar') ?: 'Dikompensasikan')
                : null;

            if ($statusKbLb === 'Lebih Bayar') {
                $status = $opsiLebihBayar === 'Dikompensasikan' ? 'Dikompensasikan' : 'Restitusi';
                $tglBayar = null;
            } elseif ($statusKbLb === 'Nihil') {
                $status = 'Nihil';
                $tglBayar = null;
            } else {
                // Kurang Bayar — hormati status yang dipilih Admin
                $status = $request->input('status', 'Belum Dibayar');
                $tglBayar = $request->input('tgl_bayar') ?: null;
                if ($status === 'Lunas' && !$tglBayar) {
                    $tglBayar = now()->toDateString();
                } elseif ($status !== 'Lunas') {
                    $tglBayar = null;
                    if (Carbon::today()->gt(Carbon::parse($request->tgl_jatuh_tempo))) {
                        $status = 'Terlambat';
                    }
                }
            }
        } else {
            $dppVal = (int) ($request->dpp ?? 0);
            $tarifVal = (float) ($request->tarif_persen ?? 0);
            $nominalKurangBayar = (int) $request->nominal_pajak;
            $nominalLebihBayar = 0;
            $opsiLebihBayar = null;
            $rincianSpt = null;

            if ($nominalKurangBayar <= 0) {
                $statusKbLb = 'Nihil';
                $status = 'Nihil';
                $tglBayar = null;
            } else {
                $statusKbLb = 'Kurang Bayar';
                $status = $request->input('status', 'Belum Dibayar');
                $tglBayar = $request->input('tgl_bayar') ?: null;

                if ($status === 'Lunas' && !$tglBayar) {
                    $tglBayar = now()->toDateString();
                } elseif ($status !== 'Lunas') {
                    $tglBayar = null;
                    if (Carbon::today()->gt(Carbon::parse($request->tgl_jatuh_tempo))) {
                        $status = 'Terlambat';
                    }
                }
            }
        }

        // Proteksi anti-duplikat sebelum menyimpan file & data ke database
        $duplicateMsg = $this->findDuplicateMessage(
            $jenisPajak,
            (int) $request->masa_pajak_bulan,
            (int) $request->masa_pajak_tahun,
            $pembetulanKe,
            $dppVal,
            $nominalKurangBayar,
            $request->nomor_billing,
            $request->ntpn,
            $request->keterangan
        );
        if ($duplicateMsg !== null) {
            Alert::warning('Data Duplikat', $duplicateMsg);
            return redirect()->route('spt-masa.index')
                ->withErrors(['duplicate' => $duplicateMsg])
                ->withInput();
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $uploadDir = public_path('uploads/spt_masa');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }
            $fileName = 'spt_' . date('Ymd_His') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $buktiPath = 'uploads/spt_masa/' . $fileName;
        }

        $nomorSpt = SptMasa::generateNomorSpt((int) $request->masa_pajak_tahun, (int) $request->masa_pajak_bulan);

        SptMasa::create([
            'nomor_spt'           => $nomorSpt,
            'masa_pajak_bulan'    => (int) $request->masa_pajak_bulan,
            'masa_pajak_tahun'    => (int) $request->masa_pajak_tahun,
            'pembetulan_ke'       => $pembetulanKe,
            'jenis_pajak'         => $jenisPajak,
            'nomor_billing'       => $request->nomor_billing,
            'tgl_billing'         => $request->tgl_billing ?: null,
            'tgl_jatuh_tempo'     => $request->tgl_jatuh_tempo,
            'dpp'                 => $dppVal,
            'tarif_persen'        => $tarifVal,
            'nominal_pajak'       => $nominalKurangBayar,
            'status_kb_lb'        => $statusKbLb,
            'nominal_lebih_bayar' => $nominalLebihBayar,
            'opsi_lebih_bayar'    => $opsiLebihBayar,
            'tgl_bayar'           => $status === 'Lunas' ? $tglBayar : null,
            'tgl_lapor'           => $tglLapor,
            'ntpn'                => $request->ntpn,
            'status'              => $status,
            'bukti_bayar'         => $buktiPath,
            'keterangan'          => $request->keterangan,
            'rincian_spt'         => $rincianSpt,
            'approval'            => 'Lock',
            'approved_at'         => null,
            'created_by'          => Auth::id(),
        ]);

        Alert::success('Berhasil', 'Data SPT Masa berhasil disimpan.');
        return redirect()->route('spt-masa.index');
    }

    public function update(Request $request, $id)
    {
        $this->autoLockExpiredUnlocks();
        $spt = SptMasa::findOrFail($id);

        if (!$this->isOwner() && !$this->hasActiveEditUnlock($spt)) {
            Alert::error('Akses Terkunci', 'Akses edit SPT Masa terkunci atau batas waktu 6 jam sudah berakhir. Silakan ajukan Request Edit ke Owner melalui WhatsApp terlebih dahulu.');
            return redirect()->route('spt-masa.index');
        }

        $jenisPajak = $request->input('jenis_pajak', $spt->jenis_pajak);
        $isPpnInduk = in_array($jenisPajak, ['SPT Masa PPN', 'PPN Masa'], true);

        if ($request->has('dpp')) {
            $request->merge(['dpp' => $this->cleanCurrency($request->dpp)]);
        }
        if ($request->has('nominal_pajak')) {
            $request->merge(['nominal_pajak' => $this->cleanCurrency($request->nominal_pajak)]);
        }

        $request->validate([
            'masa_pajak_bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'masa_pajak_tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'pembetulan_ke'    => ['nullable', 'integer', 'min:0', 'max:99'],
            'jenis_pajak'      => ['required', 'string', 'max:100'],
            'nomor_billing'    => ['nullable', 'string', 'max:100'],
            'tgl_billing'      => ['nullable', 'date'],
            'tgl_jatuh_tempo'  => ['required', 'date'],
            'tgl_lapor'        => ['nullable', 'date'],
            'dpp'              => ['nullable', 'numeric', 'min:0'],
            'tarif_persen'     => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nominal_pajak'    => $isPpnInduk ? ['nullable', 'integer', 'min:0'] : ['required', 'integer', 'min:0'],
            'tgl_bayar'        => ['nullable', 'date'],
            'ntpn'             => ['nullable', 'string', 'max:100'],
            'bukti_bayar'      => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf,webp', 'max:10240'],
            'keterangan'       => ['nullable', 'string', 'max:1000'],
        ]);

        $pembetulanKe = (int) $request->input('pembetulan_ke', $spt->pembetulan_ke ?? 0);
        $tglLapor = $request->input('tgl_lapor') ?: null;

        if ($isPpnInduk) {
            $ppnCalc = $this->extractRincianPpnFromRequest($request);
            $statusKbLb = $ppnCalc['status_kb_lb'];
            $dppVal = $ppnCalc['total_dpp_penyerahan'];
            $tarifVal = 11.0;
            $nominalKurangBayar = $ppnCalc['nominal_kurang_bayar'];
            $nominalLebihBayar = $ppnCalc['nominal_lebih_bayar'];
            $rincianSpt = $ppnCalc['rincian'];
            $opsiLebihBayar = $statusKbLb === 'Lebih Bayar'
                ? ($request->input('opsi_lebih_bayar') ?: 'Dikompensasikan')
                : null;

            if ($statusKbLb === 'Lebih Bayar') {
                $status = $opsiLebihBayar === 'Dikompensasikan' ? 'Dikompensasikan' : 'Restitusi';
                $tglBayar = null;
            } elseif ($statusKbLb === 'Nihil') {
                $status = 'Nihil';
                $tglBayar = null;
            } else {
                $status = $request->input('status', 'Belum Dibayar');
                $tglBayar = $request->input('tgl_bayar') ?: null;
                if ($status === 'Lunas' && !$tglBayar) {
                    $tglBayar = $spt->tgl_bayar ? $spt->tgl_bayar->toDateString() : now()->toDateString();
                } elseif ($status !== 'Lunas') {
                    $tglBayar = null;
                    if (Carbon::today()->gt(Carbon::parse($request->tgl_jatuh_tempo))) {
                        $status = 'Terlambat';
                    }
                }
            }
        } else {
            $dppVal = (int) ($request->dpp ?? 0);
            $tarifVal = (float) ($request->tarif_persen ?? 0);
            $nominalKurangBayar = (int) $request->nominal_pajak;
            $nominalLebihBayar = 0;
            $opsiLebihBayar = null;
            $rincianSpt = null;

            if ($nominalKurangBayar <= 0) {
                $statusKbLb = 'Nihil';
                $status = 'Nihil';
                $tglBayar = null;
            } else {
                $statusKbLb = 'Kurang Bayar';
                $status = $request->input('status', 'Belum Dibayar');
                $tglBayar = $request->input('tgl_bayar') ?: null;

                if ($status === 'Lunas' && !$tglBayar) {
                    $tglBayar = $spt->tgl_bayar ? $spt->tgl_bayar->toDateString() : now()->toDateString();
                } elseif ($status !== 'Lunas') {
                    $tglBayar = null;
                    if (Carbon::today()->gt(Carbon::parse($request->tgl_jatuh_tempo))) {
                        $status = 'Terlambat';
                    }
                }
            }
        }

        // Proteksi anti-duplikat (kecualikan ID SPT yang sedang diedit)
        $duplicateMsg = $this->findDuplicateMessage(
            $jenisPajak,
            (int) $request->masa_pajak_bulan,
            (int) $request->masa_pajak_tahun,
            $pembetulanKe,
            $dppVal,
            $nominalKurangBayar,
            $request->nomor_billing,
            $request->ntpn,
            $request->keterangan,
            (int) $spt->id
        );
        if ($duplicateMsg !== null) {
            Alert::warning('Data Duplikat', $duplicateMsg);
            return redirect()->route('spt-masa.index')
                ->withErrors(['duplicate' => $duplicateMsg])
                ->withInput();
        }

        if ($request->hasFile('bukti_bayar')) {
            if ($spt->bukti_bayar && File::exists(public_path($spt->bukti_bayar))) {
                File::delete(public_path($spt->bukti_bayar));
            }
            $file = $request->file('bukti_bayar');
            $uploadDir = public_path('uploads/spt_masa');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }
            $fileName = 'spt_' . date('Ymd_His') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $spt->bukti_bayar = 'uploads/spt_masa/' . $fileName;
        }

        $spt->update([
            'masa_pajak_bulan'    => (int) $request->masa_pajak_bulan,
            'masa_pajak_tahun'    => (int) $request->masa_pajak_tahun,
            'pembetulan_ke'       => $pembetulanKe,
            'jenis_pajak'         => $jenisPajak,
            'nomor_billing'       => $request->nomor_billing,
            'tgl_billing'         => $request->tgl_billing ?: null,
            'tgl_jatuh_tempo'     => $request->tgl_jatuh_tempo,
            'dpp'                 => $dppVal,
            'tarif_persen'        => $tarifVal,
            'nominal_pajak'       => $nominalKurangBayar,
            'status_kb_lb'        => $statusKbLb,
            'nominal_lebih_bayar' => $nominalLebihBayar,
            'opsi_lebih_bayar'    => $opsiLebihBayar,
            'tgl_bayar'           => $tglBayar,
            'tgl_lapor'           => $tglLapor,
            'ntpn'                => $request->ntpn,
            'status'              => $status,
            'bukti_bayar'         => $spt->bukti_bayar,
            'keterangan'          => $request->keterangan,
            'rincian_spt'         => $rincianSpt,
        ]);

        Alert::success('Berhasil', 'Data SPT Masa berhasil diperbarui.');
        return redirect()->route('spt-masa.index');
    }

    public function requestUnlock($id)
    {
        $spt = SptMasa::findOrFail($id);
        if ($spt->approval === 'Unlock') {
            Alert::info('Info', 'Akses SPT Masa ini sudah terbuka.');
            return redirect()->back();
        }

        $spt->update([
            'approval' => 'Pending',
        ]);

        Alert::success('Permintaan Terkirim', 'Permintaan izin buka kunci (edit) untuk SPT #' . $spt->nomor_spt . ' telah dikirim ke Owner.');
        return redirect()->back();
    }

    public function unlock($id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat membuka kunci SPT Masa.');
            return redirect()->back();
        }

        $spt = SptMasa::findOrFail($id);
        $spt->update([
            'approval'       => 'Unlock',
            'approved_at'    => now(),
            'approved_by'    => Auth::id(),
            'request_status' => 'Approved',
        ]);

        Alert::success('Akses Dibuka', 'Akses edit untuk SPT #' . $spt->nomor_spt . ' berhasil dibuka selama ' . self::EDIT_UNLOCK_HOURS . ' jam.');
        return redirect()->back();
    }

    public function lock($id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat mengunci SPT Masa.');
            return redirect()->back();
        }

        $spt = SptMasa::findOrFail($id);
        $spt->update([
            'approval'       => 'Lock',
            'approved_at'    => null,
            'approved_by'    => Auth::id(),
            'request_status' => $spt->request_status === 'Pending' ? 'Rejected' : $spt->request_status,
        ]);

        Alert::success('Akses Dikunci', 'Akses edit untuk SPT #' . $spt->nomor_spt . ' berhasil dikunci kembali.');
        return redirect()->back();
    }

    /**
     * Request Edit SPT Masa via WhatsApp ke Owner (bisa 1 data atau massal / ceklis semua).
     * Tanpa perlu mengisi alasan.
     */
    public function requestEditWa(Request $request)
    {
        $this->autoLockExpiredUnlocks();
        $ids = array_values(array_unique(array_map('intval', array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v)))));
        if (empty($ids)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan pilih minimal 1 data SPT Masa terlebih dahulu.',
            ], 422);
        }

        $records = SptMasa::whereIn('id', $ids)->orderByDesc('masa_pajak_tahun')->orderByDesc('masa_pajak_bulan')->get();
        if ($records->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data SPT Masa tidak ditemukan.',
            ], 404);
        }

        $targetIds = [];
        foreach ($records as $spt) {
            if (!$this->hasActiveEditUnlock($spt)) {
                $targetIds[] = $spt->id;
            }
        }

        if (empty($targetIds)) {
            return response()->json([
                'status' => 'already_unlocked',
                'message' => 'Seluruh data SPT Masa yang dipilih sudah berstatus Terbuka (Unlock).',
            ]);
        }

        SptMasa::whereIn('id', $targetIds)->update([
            'approval'       => 'Pending',
            'request_type'   => 'edit',
            'request_status' => 'Pending',
            'request_reason' => null,
            'requested_by'   => Auth::id(),
            'requested_at'   => now(),
        ]);

        $targetRecords = $records->whereIn('id', $targetIds)->values();
        $requesterName = Auth::user()->nama ?? Auth::user()->name ?? 'Admin';
        $approvalUrl = route('spt-masa.approval.page', ['ids' => implode(',', $targetIds)]);

        $listLines = [];
        foreach ($targetRecords->take(10) as $idx => $spt) {
            $listLines[] = ($idx + 1) . '. *' . $spt->nomor_spt . '* — ' . $spt->jenis_pajak . ' (' . $spt->masa_pajak_label . ')';
        }
        if ($targetRecords->count() > 10) {
            $listLines[] = '... dan ' . ($targetRecords->count() - 10) . ' data SPT lainnya.';
        }

        $waText = "Halo Owner, saya *{$requesterName}* ingin mengajukan permintaan *Edit* untuk *{$targetRecords->count()} data SPT Masa*:\n"
            . implode("\n", $listLines) . "\n\n"
            . "Mohon ditinjau untuk disetujui / ditolak melalui link berikut:\n{$approvalUrl}";

        $waUrl = 'https://wa.me/' . self::OWNER_WA_NUMBER . '?text=' . rawurlencode($waText);

        return response()->json([
            'status' => 'success',
            'count'  => $targetRecords->count(),
            'message' => "Request Edit untuk {$targetRecords->count()} data SPT Masa berhasil dicatat.",
            'wa_url' => $waUrl,
        ]);
    }

    /**
     * Request Hapus SPT Masa via WhatsApp ke Owner (bisa 1 data atau massal / ceklis semua).
     * Wajib menyertakan alasan penghapusan.
     */
    public function requestHapusWa(Request $request)
    {
        $request->validate([
            'ids'    => ['required', 'array', 'min:1'],
            'alasan' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'ids.required'    => 'Silakan pilih minimal 1 data SPT Masa.',
            'alasan.required' => 'Alasan penghapusan wajib diisi.',
            'alasan.min'      => 'Alasan penghapusan minimal 3 karakter.',
        ]);

        $ids = array_values(array_unique(array_map('intval', array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v)))));
        if (empty($ids)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan pilih minimal 1 data SPT Masa terlebih dahulu.',
            ], 422);
        }

        $records = SptMasa::whereIn('id', $ids)->orderByDesc('masa_pajak_tahun')->orderByDesc('masa_pajak_bulan')->get();
        if ($records->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data SPT Masa tidak ditemukan.',
            ], 404);
        }

        $alasan = trim((string) $request->input('alasan'));
        $targetIds = $records->pluck('id')->all();

        SptMasa::whereIn('id', $targetIds)->update([
            'approval'       => 'Pending',
            'request_type'   => 'hapus',
            'request_status' => 'Pending',
            'request_reason' => $alasan,
            'requested_by'   => Auth::id(),
            'requested_at'   => now(),
        ]);

        $requesterName = Auth::user()->nama ?? Auth::user()->name ?? 'Admin';
        $approvalUrl = route('spt-masa.approval.page', ['ids' => implode(',', $targetIds)]);

        $listLines = [];
        foreach ($records->take(10) as $idx => $spt) {
            $listLines[] = ($idx + 1) . '. *' . $spt->nomor_spt . '* — ' . $spt->jenis_pajak . ' (' . $spt->masa_pajak_label . ')';
        }
        if ($records->count() > 10) {
            $listLines[] = '... dan ' . ($records->count() - 10) . ' data SPT lainnya.';
        }

        $waText = "Halo Owner, saya *{$requesterName}* ingin mengajukan permintaan *Penghapusan* untuk *{$records->count()} data SPT Masa*:\n"
            . implode("\n", $listLines) . "\n"
            . "• *Alasan Penghapusan* : {$alasan}\n\n"
            . "Mohon ditinjau untuk disetujui / ditolak melalui link berikut:\n{$approvalUrl}";

        $waUrl = 'https://wa.me/' . self::OWNER_WA_NUMBER . '?text=' . rawurlencode($waText);

        return response()->json([
            'status'  => 'success',
            'count'   => $records->count(),
            'message' => "Request Hapus untuk {$records->count()} data SPT Masa berhasil dicatat.",
            'wa_url'  => $waUrl,
        ]);
    }

    /**
     * Halaman Persetujuan Owner (dibuka dari link WhatsApp, mendukung 1 atau banyak SPT sekaligus).
     */
    public function approvalPage(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat mengakses halaman approval SPT Masa.');
            return redirect()->route('spt-masa.index');
        }

        Carbon::setLocale('id');
        $this->autoLockExpiredUnlocks();

        $rawIds = trim((string) $request->query('ids', ''));
        $ids = [];
        if ($rawIds !== '') {
            $ids = array_values(array_unique(array_map('intval', array_filter(explode(',', $rawIds), fn ($v) => is_numeric(trim($v))))));
        }

        $query = SptMasa::with(['requester', 'approver', 'creator'])
            ->orderByDesc('masa_pajak_tahun')
            ->orderByDesc('masa_pajak_bulan')
            ->orderByDesc('id');

        if (!empty($ids)) {
            $sptItems = $query->whereIn('id', $ids)->get();
        } else {
            $sptItems = $query->where('approval', 'Pending')->get();
        }

        return view('pages.spt-masa.approval', compact('sptItems', 'ids'));
    }

    private function redirectAfterApprovalDecision(Request $request)
    {
        $batchRaw = trim((string) $request->input('batch_ids', ''));
        if ($batchRaw !== '') {
            $batchIds = array_values(array_unique(array_map('intval', array_filter(explode(',', $batchRaw), fn ($v) => is_numeric(trim($v))))));
            if (!empty($batchIds)) {
                $stillPending = SptMasa::whereIn('id', $batchIds)->where('approval', 'Pending')->exists();
                if ($stillPending) {
                    return redirect()->route('spt-masa.approval.page', ['ids' => implode(',', $batchIds)]);
                }
            }
        } elseif ($request->boolean('stay_on_approval')) {
            if (SptMasa::where('approval', 'Pending')->exists()) {
                return redirect()->route('spt-masa.approval.page');
            }
        }

        return redirect()->route('spt-masa.index');
    }

    public function approveEditBatch(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menyetujui akses edit SPT Masa.');
            return redirect()->route('spt-masa.index');
        }

        $ids = array_values(array_unique(array_map('intval', array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v)))));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin disetujui.');
            return redirect()->back();
        }

        $count = SptMasa::whereIn('id', $ids)->update([
            'approval'       => 'Unlock',
            'approved_at'    => now(),
            'approved_by'    => Auth::id(),
            'request_status' => 'Approved',
        ]);

        Alert::success('Disetujui', "Akses Edit berhasil dibuka selama " . self::EDIT_UNLOCK_HOURS . " jam untuk {$count} data SPT Masa terpilih.");
        return $this->redirectAfterApprovalDecision($request);
    }

    public function approveHapusBatch(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menyetujui penghapusan SPT Masa.');
            return redirect()->route('spt-masa.index');
        }

        $ids = array_values(array_unique(array_map('intval', array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v)))));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin dihapus.');
            return redirect()->back();
        }

        $records = SptMasa::whereIn('id', $ids)->get();
        $deleted = 0;
        foreach ($records as $spt) {
            $spt->update([
                'approval'       => 'Lock',
                'approved_at'    => now(),
                'approved_by'    => Auth::id(),
                'request_status' => 'Approved',
            ]);
            $spt->delete();
            $deleted++;
        }

        Alert::success('Penghapusan Disetujui', "{$deleted} data SPT Masa terpilih telah disetujui untuk dihapus.");
        return $this->redirectAfterApprovalDecision($request);
    }

    public function rejectBatch(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menolak permintaan SPT Masa.');
            return redirect()->route('spt-masa.index');
        }

        $ids = array_values(array_unique(array_map('intval', array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v)))));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin ditolak.');
            return redirect()->back();
        }

        $count = SptMasa::whereIn('id', $ids)->update([
            'approval'       => 'Lock',
            'approved_at'    => null,
            'approved_by'    => Auth::id(),
            'request_status' => 'Rejected',
        ]);

        Alert::info('Permintaan Ditolak', "Permintaan untuk {$count} data SPT Masa terpilih telah ditolak.");
        return $this->redirectAfterApprovalDecision($request);
    }

    public function bayar(Request $request, $id)
    {
        $spt = SptMasa::findOrFail($id);

        $request->validate([
            'tgl_bayar'     => ['required', 'date'],
            'nomor_billing' => ['nullable', 'string', 'max:100'],
            'ntpn'          => ['nullable', 'string', 'max:100'],
            'bukti_bayar'   => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf,webp', 'max:10240'],
            'keterangan'    => ['nullable', 'string', 'max:1000'],
        ], [
            'tgl_bayar.required' => 'Tanggal pembayaran wajib diisi.',
            'bukti_bayar.mimes'  => 'Bukti pembayaran harus berupa file PDF, JPG, PNG, atau WEBP.',
            'bukti_bayar.max'    => 'Ukuran bukti pembayaran maksimal 10 MB.',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            if ($spt->bukti_bayar && File::exists(public_path($spt->bukti_bayar))) {
                File::delete(public_path($spt->bukti_bayar));
            }
            $file = $request->file('bukti_bayar');
            $uploadDir = public_path('uploads/spt_masa');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }
            $fileName = 'spt_' . date('Ymd_His') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $spt->bukti_bayar = 'uploads/spt_masa/' . $fileName;
        }

        $spt->update([
            'tgl_bayar'     => $request->tgl_bayar,
            'nomor_billing' => $request->filled('nomor_billing') ? $request->nomor_billing : $spt->nomor_billing,
            'ntpn'          => $request->filled('ntpn') ? $request->ntpn : $spt->ntpn,
            'status'        => 'Lunas',
            'bukti_bayar'   => $spt->bukti_bayar,
            'keterangan'    => $request->filled('keterangan') ? $request->keterangan : $spt->keterangan,
        ]);

        Alert::success('Lunas', 'Pembayaran SPT Masa berhasil dicatat dan dihitung sebagai beban pajak.');
        return redirect()->route('spt-masa.index');
    }

    public function destroy($id)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menghapus data SPT Masa. Silakan kirim Request Hapus ke Owner via WhatsApp.');
            return redirect()->route('spt-masa.index');
        }

        $spt = SptMasa::findOrFail($id);
        $spt->delete();

        Alert::success('Berhasil', 'Data SPT Masa berhasil dihapus.');
        return redirect()->back();
    }

    public function bulkDelete(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menghapus data SPT Masa secara massal. Silakan kirim Request Hapus ke Owner via WhatsApp.');
            return redirect()->route('spt-masa.index');
        }

        $ids = array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin dihapus.');
            return redirect()->back();
        }

        $records = SptMasa::whereIn('id', $ids)->get();
        $deleted = 0;

        foreach ($records as $spt) {
            $spt->delete();
            $deleted++;
        }

        if ($deleted > 0) {
            Alert::success('Berhasil Dihapus', "{$deleted} data SPT Masa terpilih berhasil dihapus.");
        } else {
            Alert::warning('Tidak Ada Data', 'Tidak ada data SPT Masa yang dihapus.');
        }

        return redirect()->back();
    }

    public function bulkUpdate(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin diedit.');
            return redirect()->back();
        }

        $request->validate([
            'jenis_pajak'         => ['nullable', 'string', 'max:100'],
            'masa_pajak_bulan'    => ['nullable', 'integer', 'min:1', 'max:12'],
            'masa_pajak_tahun'    => ['nullable', 'integer', 'min:2020', 'max:2099'],
            'pembetulan_ke'       => ['nullable', 'integer', 'min:0', 'max:99'],
            'dpp'                 => ['nullable', 'string'],
            'tarif_persen'        => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nominal_pajak'       => ['nullable', 'string'],
            'status_kb_lb'        => ['nullable', 'in:Kurang Bayar,Lebih Bayar,Nihil'],
            'nominal_lebih_bayar' => ['nullable', 'string'],
            'opsi_lebih_bayar'    => ['nullable', 'in:Dikompensasikan,Restitusi'],
            'nomor_billing'       => ['nullable', 'string', 'max:100'],
            'tgl_billing'         => ['nullable', 'date'],
            'tgl_jatuh_tempo'     => ['nullable', 'date'],
            'tgl_bayar'           => ['nullable', 'date'],
            'tgl_lapor'           => ['nullable', 'date'],
            'ntpn'                => ['nullable', 'string', 'max:100'],
            'status'              => ['nullable', 'in:Belum Dibayar,Menunggu Pembayaran,Lunas,Terlambat,Nihil,Dikompensasikan,Restitusi'],
            'keterangan'          => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = [];
        $directFields = [
            'jenis_pajak', 'masa_pajak_bulan', 'masa_pajak_tahun', 'pembetulan_ke',
            'tarif_persen', 'status_kb_lb', 'opsi_lebih_bayar', 'nomor_billing',
            'tgl_billing', 'tgl_jatuh_tempo', 'tgl_bayar', 'tgl_lapor', 'ntpn',
            'status', 'keterangan',
        ];
        foreach ($directFields as $field) {
            if ($request->filled($field)) {
                $payload[$field] = $request->input($field);
            }
        }
        foreach (['dpp', 'nominal_pajak', 'nominal_lebih_bayar'] as $moneyField) {
            if ($request->filled($moneyField)) {
                $payload[$moneyField] = (int) preg_replace('/[^0-9]/', '', (string) $request->input($moneyField));
            }
        }

        if (empty($payload)) {
            Alert::warning('Tidak Ada Perubahan', 'Isi minimal satu kolom yang ingin diubah secara massal.');
            return redirect()->back();
        }

        $this->autoLockExpiredUnlocks();
        $isOwner = $this->isOwner();
        $records = SptMasa::whereIn('id', $ids)->get();
        $updated = 0;
        $skippedLocked = 0;

        foreach ($records as $spt) {
            if (!$isOwner && !$this->hasActiveEditUnlock($spt)) {
                $skippedLocked++;
                continue;
            }
            $spt->update($payload);
            $updated++;
        }

        if ($updated > 0 && $skippedLocked > 0) {
            Alert::warning('Sebagian Diperbarui', "{$updated} data SPT Masa diperbarui, {$skippedLocked} data dilewati karena masih terkunci.");
        } elseif ($updated > 0) {
            Alert::success('Berhasil Diperbarui', "{$updated} data SPT Masa terpilih berhasil diperbarui.");
        } else {
            Alert::error('Akses Terkunci', 'Seluruh data yang dipilih masih terkunci. Silakan minta persetujuan Owner terlebih dahulu.');
        }

        return redirect()->back();
    }

    public function bulkUnlock(Request $request)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat membuka akses edit SPT Masa.');
            return redirect()->back();
        }

        $ids = array_filter((array) $request->input('ids', []), fn ($v) => is_numeric($v));
        if (empty($ids)) {
            Alert::warning('Belum Ada Pilihan', 'Silakan centang minimal 1 data SPT Masa yang ingin dibuka aksesnya.');
            return redirect()->back();
        }

        $count = SptMasa::whereIn('id', $ids)->update([
            'approval'       => 'Unlock',
            'approved_at'    => now(),
            'approved_by'    => Auth::id(),
            'request_status' => 'Approved',
        ]);

        Alert::success('Akses Dibuka', "Akses edit berhasil dibuka untuk {$count} data SPT Masa terpilih (berlaku " . self::EDIT_UNLOCK_HOURS . " jam).");
        return redirect()->back();
    }

    /**
     * Tampilkan file dokumen SPT / bukti bayar secara inline via Laravel
     * agar berfungsi baik di localhost maupun hosting dengan webroot terpisah.
     */
    public function dokumen($id)
    {
        $spt = SptMasa::findOrFail($id);

        if (empty($spt->bukti_bayar)) {
            Alert::warning('Dokumen Tidak Tersedia', 'SPT Masa ini belum memiliki lampiran dokumen.');
            return redirect()->route('spt-masa.index');
        }

        $relativePath = ltrim(str_replace('\\', '/', $spt->bukti_bayar), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            abort(404);
        }

        $candidates = array_unique([
            public_path($relativePath),
            base_path('public/' . $relativePath),
            base_path('../public_html/pos/' . $relativePath),
            base_path('invoice/' . $relativePath),
            storage_path('app/public/' . $relativePath),
        ]);

        foreach ($candidates as $fullPath) {
            if (File::isFile($fullPath)) {
                $safeName = str_replace('"', '', basename($fullPath));
                return response()->file($fullPath, [
                    'Content-Disposition' => 'inline; filename="' . $safeName . '"',
                ]);
            }
        }

        Alert::warning(
            'File Dokumen Tidak Ditemukan',
            'File lampiran untuk ' . ($spt->nomor_spt ?: 'SPT Masa') . ' tidak ditemukan di server. Silakan unggah ulang dokumen melalui menu Edit.'
        );
        return redirect()->route('spt-masa.index');
    }

    /**
     * Upload satu atau banyak Bukti Potong Unifikasi (BPU) sekaligus di bawah 1 Kode Billing SPT Masa.
     * Nomor BPU otomatis diekstrak dari nama file jika tidak diisi manual.
     */
    public function storeBuktiPotong(Request $request, $id)
    {
        $spt = SptMasa::findOrFail($id);

        $request->validate([
            'files'                  => ['required', 'array', 'min:1'],
            'files.*'                => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'file_index'             => ['nullable', 'array'],
            'file_index.*'           => ['nullable', 'integer', 'min:0'],
            'nomor_bpu'              => ['nullable', 'array'],
            'nomor_bpu.*'            => ['nullable', 'string', 'max:100'],
            'nama_lawan_transaksi'   => ['nullable', 'array'],
            'nama_lawan_transaksi.*' => ['nullable', 'string', 'max:255'],
            'npwp_lawan'             => ['nullable', 'array'],
            'npwp_lawan.*'           => ['nullable', 'string', 'max:50'],
            'dpp'                    => ['nullable', 'array'],
            'nominal_pph'            => ['nullable', 'array'],
            'keterangan'             => ['nullable', 'array'],
            'keterangan.*'           => ['nullable', 'string', 'max:255'],
        ], [
            'files.required'   => 'Pilih minimal 1 file Bukti Potong / Lampiran (PDF/gambar).',
            'files.*.mimes'    => 'File Bukti Potong harus berupa PDF, JPG, PNG, atau WEBP.',
            'files.*.max'      => 'Ukuran tiap file Bukti Potong maksimal 10 MB.',
        ]);

        $uploadDir = public_path('uploads/spt_masa_bpu');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $savedCount = 0;
        $skippedNumbers = [];
        $files = array_values($request->file('files', []));
        $fileIndexList = $request->input('file_index', []);
        $manualNumbers = $request->input('nomor_bpu', []);
        $lawanList = $request->input('nama_lawan_transaksi', []);
        $npwpList = $request->input('npwp_lawan', []);
        $dppList = $request->input('dpp', []);
        $pphList = $request->input('nominal_pph', []);
        $ketList = $request->input('keterangan', []);

        // Simpan setiap file fisik 1x saja (mendukung 1 file PDF LIST-IA berisi banyak baris karyawan)
        $storedFiles = [];
        foreach ($files as $fIdx => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $origName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $safeBase = preg_replace('/[^A-Za-z0-9\-_]/', '_', pathinfo($origName, PATHINFO_FILENAME));
            $safeBase = substr($safeBase ?: 'lampiran', 0, 40);
            $storedName = 'bpu_' . $spt->id . '_' . $safeBase . '_' . time() . '_' . $fIdx . '.' . $ext;
            $file->move($uploadDir, $storedName);

            $storedFiles[$fIdx] = [
                'file_path'     => 'uploads/spt_masa_bpu/' . $storedName,
                'original_name' => $origName,
            ];
        }

        // Tentukan jumlah baris: bisa lebih banyak dari jumlah file jika 1 PDF berisi banyak baris (LIST-IA)
        $rowCount = max(count($manualNumbers), count($storedFiles));

        for ($idx = 0; $idx < $rowCount; $idx++) {
            $mappedFileIdx = isset($fileIndexList[$idx]) && is_numeric($fileIndexList[$idx])
                ? (int) $fileIndexList[$idx]
                : (isset($storedFiles[$idx]) ? $idx : 0);

            $fileMeta = $storedFiles[$mappedFileIdx] ?? (reset($storedFiles) ?: null);
            if (!$fileMeta) {
                continue;
            }

            $origName = $fileMeta['original_name'];
            $rawNomor = trim((string) ($manualNumbers[$idx] ?? ''));
            $nomorBpu = $rawNomor !== ''
                ? strtoupper($rawNomor)
                : SptMasaBuktiPotong::extractNomorBpuFromFilename($origName);

            if ($nomorBpu === '') {
                $nomorBpu = 'BPU-' . strtoupper(substr(md5($origName . microtime(true) . $idx), 0, 8));
            }

            $exists = SptMasaBuktiPotong::where('spt_masa_id', $spt->id)
                ->where('nomor_bpu', $nomorBpu)
                ->exists();

            if ($exists) {
                $skippedNumbers[] = $nomorBpu;
                continue;
            }

            $dppClean = (int) preg_replace('/[^0-9]/', '', (string) ($dppList[$idx] ?? '0'));
            $pphClean = (int) preg_replace('/[^0-9]/', '', (string) ($pphList[$idx] ?? '0'));

            SptMasaBuktiPotong::create([
                'spt_masa_id'          => $spt->id,
                'nomor_bpu'            => $nomorBpu,
                'nama_lawan_transaksi' => trim((string) ($lawanList[$idx] ?? '')) ?: null,
                'npwp_lawan'           => trim((string) ($npwpList[$idx] ?? '')) ?: null,
                'dpp'                  => $dppClean,
                'nominal_pph'          => $pphClean,
                'file_path'            => $fileMeta['file_path'],
                'original_name'        => $origName,
                'keterangan'           => trim((string) ($ketList[$idx] ?? '')) ?: null,
                'uploaded_by'          => Auth::id(),
            ]);

            $savedCount++;
        }

        // Bersihkan file fisik yang tidak dipakai sama sekali (misal semua baris duplikat)
        foreach ($storedFiles as $fileMeta) {
            $used = SptMasaBuktiPotong::where('file_path', $fileMeta['file_path'])->exists();
            if (!$used) {
                $full = public_path($fileMeta['file_path']);
                if (File::isFile($full)) {
                    @unlink($full);
                }
            }
        }

        // Opsional: sinkronkan total DPP & Nominal PPh pada baris SPT dari jumlah semua Bukti Potong
        if ($savedCount > 0 && $request->boolean('sync_total_to_spt')) {
            $sumDpp = (int) $spt->buktiPotong()->sum('dpp');
            $sumPph = (int) $spt->buktiPotong()->sum('nominal_pph');
            if ($sumPph > 0 || $sumDpp > 0) {
                $spt->update([
                    'dpp'           => $sumDpp > 0 ? $sumDpp : $spt->dpp,
                    'nominal_pajak' => $sumPph > 0 ? $sumPph : $spt->nominal_pajak,
                ]);
            }
        }

        if ($savedCount > 0 && empty($skippedNumbers)) {
            Alert::success('Berhasil', "{$savedCount} Bukti Potong (BPU) berhasil disimpan pada Billing " . ($spt->nomor_billing ?: $spt->nomor_spt) . '.');
        } elseif ($savedCount > 0 && !empty($skippedNumbers)) {
            Alert::warning('Sebagian Disimpan', "{$savedCount} BPU berhasil disimpan. Dilewati karena Nomor BPU sudah ada: " . implode(', ', $skippedNumbers));
        } else {
            Alert::error('Duplikat Nomor BPU', 'Semua file dilewati karena Nomor BPU sudah terdaftar pada Kode Billing ini: ' . implode(', ', $skippedNumbers));
        }

        return redirect()->back();
    }

    /**
     * Tampilkan file PDF/gambar Bukti Potong (BPU) secara inline.
     */
    public function dokumenBuktiPotong($bpuId)
    {
        $bpu = SptMasaBuktiPotong::findOrFail($bpuId);

        if (empty($bpu->file_path)) {
            Alert::warning('Dokumen Tidak Tersedia', 'Bukti Potong ini belum memiliki file lampiran.');
            return redirect()->back();
        }

        $relativePath = ltrim(str_replace('\\', '/', $bpu->file_path), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            abort(404);
        }

        $candidates = array_unique([
            public_path($relativePath),
            base_path('public/' . $relativePath),
            storage_path('app/public/' . $relativePath),
        ]);

        foreach ($candidates as $fullPath) {
            if (File::isFile($fullPath)) {
                $safeName = str_replace('"', '', $bpu->original_name ?: basename($fullPath));
                return response()->file($fullPath, [
                    'Content-Disposition' => 'inline; filename="' . $safeName . '"',
                ]);
            }
        }

        Alert::warning('File Tidak Ditemukan', "File untuk BPU {$bpu->nomor_bpu} tidak ditemukan di server.");
        return redirect()->back();
    }

    /**
     * Hapus 1 Bukti Potong (BPU) dari daftar Kode Billing.
     */
    public function destroyBuktiPotong($bpuId)
    {
        if (!$this->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menghapus Bukti Potong (BPU).');
            return redirect()->back();
        }

        $bpu = SptMasaBuktiPotong::findOrFail($bpuId);
        $nomor = $bpu->nomor_bpu;
        $filePath = $bpu->file_path;

        $bpu->delete();

        // Hanya hapus file fisik jika tidak dipakai oleh baris bukti potong lain (mis. 1 PDF LIST-IA untuk banyak karyawan)
        if (!empty($filePath)) {
            $stillUsed = SptMasaBuktiPotong::where('file_path', $filePath)->exists();
            if (!$stillUsed) {
                $fullPath = public_path(ltrim(str_replace('\\', '/', $filePath), '/'));
                if (File::isFile($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        Alert::success('Dihapus', "Bukti Potong (BPU) {$nomor} berhasil dihapus.");
        return redirect()->back();
    }

    /**
     * Sinkronkan Total DPP & Nominal PPh pada baris SPT Masa berdasarkan jumlah semua BPU tersimpan.
     */
    public function syncBuktiPotongTotal($id)
    {
        $spt = SptMasa::with('buktiPotong')->findOrFail($id);
        $bpuList = $spt->buktiPotong;

        if ($bpuList->isEmpty()) {
            Alert::warning('Belum Ada BPU', 'Tidak ada Bukti Potong (BPU) untuk disinkronkan.');
            return redirect()->back();
        }

        $sumDpp = (int) $bpuList->sum('dpp');
        $sumPph = (int) $bpuList->sum('nominal_pph');

        if ($sumDpp <= 0 && $sumPph <= 0) {
            Alert::warning('Nominal Kosong', 'Seluruh BPU tersimpan belum memiliki nominal DPP/PPh.');
            return redirect()->back();
        }

        $spt->update([
            'dpp'           => $sumDpp > 0 ? $sumDpp : $spt->dpp,
            'nominal_pajak' => $sumPph > 0 ? $sumPph : $spt->nominal_pajak,
        ]);

        Alert::success(
            'Total Disinkronkan',
            'DPP diperbarui menjadi Rp ' . number_format($spt->dpp, 0, ',', '.') .
            ' dan PPh menjadi Rp ' . number_format($spt->nominal_pajak, 0, ',', '.') .
            " (dari {$bpuList->count()} BPU)."
        );

        return redirect()->back();
    }
}
