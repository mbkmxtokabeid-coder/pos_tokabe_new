<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use App\Models\PenjualanTokabe;
use App\Models\Barang;
use App\Models\PenjualanJasaTokabe;
use App\Models\Rekening;
use App\Models\Material;
use App\Models\InvoiceApprovalRequest;
use App\Models\InvoiceBulkRequest;
use App\Models\KategoriInvoice;
use Carbon\Carbon;
use DateTimezone;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class PenjualanTokabeController extends Controller
{

    public function listInvoiceTokabe()
    {
        DB::table('penjualan_tokabe')
            ->where('approval', 'Unlock')
            ->whereNotNull('approved_at')
            ->where('approved_at', '<', now()->subHours(6))
            ->update(['approval' => 'Lock', 'approved_at' => null]);

        $perusahaan = null;
        $invoices = collect();

        Carbon::setLocale('id');
        $yearNow = Carbon::now()->year;
        $monthNow = Carbon::now()->month;

        // Preload seluruh rekening untuk mencegah N+1 query di Blade
        $rekenings = Rekening::all()->keyBy('id');

        // =========================================================================
        // 1-3. KONSOLIDASI STATISTIK 5 TRANSACTION CARD INVOICE (Tahunan & Bulanan)
        // =========================================================================
        $cardStats = Cache::remember('tkb_invoice_card_stats_' . $yearNow . '_' . $monthNow, 30, function () use ($yearNow, $monthNow) {
            $stats = DB::table('penjualan_tokabe')
                ->whereNull('deleted_at')
                ->where(function($q) {
                    $q->where('is_custom', 0)->orWhereNull('is_custom');
                })
                ->selectRaw("
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN 1 END) as jlh_invoice,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as total_per_tahun,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN total_harga ELSE 0 END), 0) as total_lunas,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN 1 END) as lunas,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as jumlah_bb_per_tahun,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Lunas' THEN total_pembayaran WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(dp, 0) ELSE 0 END), 0) as total_terbayar_bulan,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND (status = 'Lunas' OR (status = 'Belum Lunas' AND COALESCE(dp, 0) > 0)) THEN 1 END) as count_terbayar_bulan,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as jumlah_bb_per_bulan,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas_month,
                    COUNT(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN 1 END) as batal,
                    COALESCE(SUM(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN total_harga ELSE 0 END), 0) as jumlah_batal,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as total_per_bulan,
                    COALESCE(SUM(CASE WHEN COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as jumlah_invoice
                ", [
                    $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $yearNow,
                    $yearNow, $monthNow, $yearNow, $monthNow,
                    $yearNow, $monthNow,
                    $yearNow, $monthNow, $yearNow, $monthNow,
                    $yearNow, $yearNow, $yearNow, $monthNow
                ])
                ->first();

            return [
                'jlhInvoice' => $stats->jlh_invoice ?? 0,
                'totalPerTahun' => $stats->total_per_tahun ?? 0,
                'jumlahPerTahun' => $stats->total_per_tahun ?? 0,
                'lunas' => $stats->lunas ?? 0,
                'totalLunasThn' => $stats->total_lunas ?? 0,
                'belumLunas' => $stats->belum_lunas ?? 0,
                'jumlahBBPerTahun' => $stats->jumlah_bb_per_tahun ?? 0,
                'totalTerbayarBulan' => $stats->total_terbayar_bulan ?? 0,
                'countTerbayarBulan' => $stats->count_terbayar_bulan ?? 0,
                'terbayarBulanCount' => $stats->count_terbayar_bulan ?? 0,
                'belumLunasMonth' => $stats->belum_lunas_month ?? 0,
                'jumlahBBPerBulan' => $stats->jumlah_bb_per_bulan ?? 0,
                'batal' => $stats->batal ?? 0,
                'jumlahBatal' => $stats->jumlah_batal ?? 0,
                'totalPerBulan' => $stats->total_per_bulan ?? 0,
                'jumlahPerBulan' => $stats->total_per_bulan ?? 0,
                'jumlahInvoice' => $stats->jumlah_invoice ?? 0,
            ];
        });

        extract($cardStats);

        // =========================================================================
        // 4. DATA INVOICE TOKABE (Dimuat via Server-Side DataTables agar super ringan)
        // =========================================================================
        $penjualan = collect();
        $tabStatsRow = DB::table('penjualan_tokabe')
            ->whereNull('deleted_at')
            ->where(function ($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            })
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Lunas' THEN 1 ELSE 0 END) as lunas,
                SUM(CASE WHEN status = 'Belum Lunas' THEN 1 ELSE 0 END) as belum_lunas,
                SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) as batal
            ")
            ->first();
        $totalPenjualanCount = (int) ($tabStatsRow->total ?? 0);
        $statusTabCounts = [
            'all'         => $totalPenjualanCount,
            'lunas'       => (int) ($tabStatsRow->lunas ?? 0),
            'belum_lunas' => (int) ($tabStatsRow->belum_lunas ?? 0),
            'batal'       => (int) ($tabStatsRow->batal ?? 0),
        ];

        // Perhitungan PPN & PPh Tahun Ini (Query kolom relevan saja)
        $dataPajak = DB::table('penjualan_tokabe')
            ->whereNull('deleted_at')
            ->where(function($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            })
            ->whereYear('tgl_penjualan', $yearNow)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '<>', 'Batal');
            })
            ->select('ppn', 'diskon', 'potongan', 'pph', 'total_pembayaran', 'total_harga', 'kode_ppn', 'biaya_express', 'ongkir', 'is_telkomsel')
            ->get();

        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = !empty($inv->ppn) && (float)$inv->ppn > 0;
            $hasDiskon = !empty($inv->diskon) && (float)$inv->diskon > 0;
            $hasPotongan = !empty($inv->potongan) && (float)$inv->potongan > 0;
            $hasPph = !empty($inv->pph) && (float)$inv->pph > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (!$hasDiskon && !$hasPotongan && !$hasPph && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?: (!empty($inv->is_telkomsel) ? '03' : '01');
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }

            if ($hasPph) {
                $nominalPph = PenjualanTokabe::calcPphNominal($inv);
                $pphTotal += $nominalPph;
                $pphTotalCount++;
            }
        }
        
        $rekeningFilterOptions = $this->buildRekeningFilterOptionsFromDb(false, $rekenings);

        $availableYears = DB::table('penjualan_tokabe')
            ->whereNull('deleted_at')
            ->where(function($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            })
            ->whereNotNull('tgl_penjualan')
            ->selectRaw('DISTINCT YEAR(tgl_penjualan) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (empty($availableYears)) {
            $availableYears = [$yearNow, $yearNow - 1];
        } else {
            if (!in_array($yearNow, $availableYears)) {
                array_unshift($availableYears, $yearNow);
            }
            rsort($availableYears);
        }

        return view('pages.invoices.tokabe.daftar-invoiceTokabe', compact(
            'invoices', 'perusahaan', 'penjualan', 'totalPenjualanCount', 'statusTabCounts', 'rekenings', 'rekeningFilterOptions', 'jlhInvoice', 'lunas', 'belumLunas', 'batal', 
            'totalLunasThn', 'jumlahBatal', 'jumlahInvoice', 'jumlahBBPerTahun', 'jumlahBBPerBulan', 
            'jumlahPerBulan', 'jumlahPerTahun', 'belumLunasMonth', 'totalTerbayarBulan', 'countTerbayarBulan', 'terbayarBulanCount',
            'ppnTotal', 'ppnTotalCount', 'ppn01', 'ppn01Count', 'ppn02', 'ppn02Count',
            'ppn03', 'ppn03Count', 'ppn04', 'ppn04Count', 'pphTotal', 'pphTotalCount', 'availableYears'
        ));
    }

    public function datatableTokabe(Request $request)
    {
        return $this->buildInvoiceDatatableResponse($request, false);
    }

    public function datatableTokabeCustom(Request $request)
    {
        return $this->buildInvoiceDatatableResponse($request, true);
    }

    private function buildInvoiceDatatableResponse(Request $request, bool $isCustom)
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 25);
        $searchValue = trim((string) $request->input('search.value', ''));
        $statusFilter = trim((string) $request->input('status_filter', ''));
        $rekeningFilter = trim((string) $request->input('rekening_filter', ''));

        $rekenings = Rekening::all()->keyBy('id');
        $activeRekening = $rekenings->firstWhere('status', 'Aktif');

        $baseQuery = PenjualanTokabe::query();
        if ($isCustom) {
            $baseQuery->where('is_custom', 1);
        } else {
            $baseQuery->where(function ($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            });
        }

        $recordsTotal = (clone $baseQuery)->count();

        $filteredQuery = clone $baseQuery;

        if ($statusFilter !== '') {
            $filteredQuery->where('status', $statusFilter);
        }

        if ($rekeningFilter !== '') {
            $distinctNoreks = (clone $baseQuery)->select('no_rek')->distinct()->pluck('no_rek');
            $matchedNoreks = [];
            $matchNullOrEmpty = false;
            foreach ($distinctNoreks as $nr) {
                $info = $this->resolveRekeningInfo($nr, $rekenings, $activeRekening);
                if ($info['label'] === $rekeningFilter) {
                    if ($nr === null || $nr === '') {
                        $matchNullOrEmpty = true;
                    } else {
                        $matchedNoreks[] = $nr;
                    }
                }
            }

            if (empty($matchedNoreks) && !$matchNullOrEmpty) {
                $filteredQuery->whereRaw('1 = 0');
            } else {
                $filteredQuery->where(function ($q) use ($matchedNoreks, $matchNullOrEmpty) {
                    if (!empty($matchedNoreks)) {
                        $q->whereIn('no_rek', $matchedNoreks);
                    }
                    if ($matchNullOrEmpty) {
                        $q->orWhereNull('no_rek')->orWhere('no_rek', '');
                    }
                });
            }
        }

        if ($searchValue !== '') {
            $filteredQuery->where(function ($q) use ($searchValue) {
                $like = '%' . $searchValue . '%';
                $q->where('nomor_invoice', 'LIKE', $like)
                    ->orWhere('customer', 'LIKE', $like)
                    ->orWhere('perusahaan', 'LIKE', $like)
                    ->orWhere('no_telepon', 'LIKE', $like)
                    ->orWhere('no_faktur_pajak', 'LIKE', $like)
                    ->orWhere('jenis_pembayaran', 'LIKE', $like)
                    ->orWhere('alasan_batal', 'LIKE', $like)
                    ->orWhere('status', 'LIKE', $like)
                    ->orWhereHas('user', function ($uq) use ($like) {
                        $uq->where('nama', 'LIKE', $like);
                    })
                    ->orWhereHas('penjualanBarang', function ($bq) use ($like) {
                        $bq->where('deskripsi_item', 'LIKE', $like);
                    });
            });
        }

        $recordsFiltered = (clone $filteredQuery)->count();

        // Mapping kolom sort DataTables ke kolom database
        $orderColIdx = (int) $request->input('order.0.column', $isCustom ? 4 : 5);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $columnMap = $isCustom
            ? [
                1 => 'nomor_invoice',
                2 => 'customer',
                4 => 'tgl_penjualan',
                5 => 'status',
                7 => 'approval',
                9 => 'dp',
                10 => 'total_pembayaran',
                11 => 'jenis_pembayaran',
                12 => 'no_rek',
                13 => 'admin',
            ]
            : [
                2 => 'nomor_invoice',
                3 => 'customer',
                5 => 'tgl_penjualan',
                6 => 'status',
                8 => 'approval',
                9 => 'no_faktur_pajak',
                11 => 'dp',
                12 => 'total_pembayaran',
                13 => 'jenis_pembayaran',
                14 => 'no_rek',
                15 => 'admin',
            ];

        $orderColumn = $columnMap[$orderColIdx] ?? 'tgl_penjualan';
        $filteredQuery->orderBy($orderColumn, $orderDir)->orderByDesc('id');

        if ($length > 0) {
            $filteredQuery->skip($start)->take(min($length, 500));
        } else {
            // Batasi "Semua" maksimal 500 baris per respon agar server & browser tetap responsif
            $filteredQuery->skip($start)->take(500);
        }

        $rows = $filteredQuery
            ->with(['user:id,nama', 'penjualanBarang:id,penjualan_id,deskripsi_item'])
            ->get();

        $data = [];
        $bulkMeta = [];
        foreach ($rows as $idx => $inv) {
            if (!$isCustom) {
                $isTelkMeta = !empty($inv->is_telkomsel);
                $bulkMeta[(string) $inv->id] = [
                    'nomor'      => $inv->nomor_invoice,
                    'cetak_asli' => $isTelkMeta
                        ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'asli'])
                        : route('cetak.inv.tkb', ['id' => $inv->id, 'type' => 'asli']),
                    'cetak_copy' => $isTelkMeta
                        ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'copy'])
                        : route('cetak.inv.tkb', ['id' => $inv->id, 'type' => 'copy']),
                    'pdf_asli'   => $isTelkMeta
                        ? route('download.inv.telkomsel.pdf', ['id' => $inv->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'asli'])
                        : route('download.inv.tkb.pdf', ['id' => $inv->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'asli']),
                    'pdf_copy'   => $isTelkMeta
                        ? route('download.inv.telkomsel.pdf', ['id' => $inv->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'copy'])
                        : route('download.inv.tkb.pdf', ['id' => $inv->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'copy']),
                    'approval'   => route('tokabe.approval.page', $inv->id),
                ];
            }
            $rowNo = $start + $idx + 1;
            $rekInfo = $this->resolveRekeningInfo($inv->no_rek, $rekenings, $activeRekening);
            $tglFmt = Carbon::parse($inv->tgl_penjualan)->format('d M Y');
            $updHtml = ($inv->updated_at != $inv->created_at)
                ? '<br><span style="font-size:11px;color:var(--text-tertiary,#94A3B8);">Diperbarui: ' . e(Carbon::parse($inv->updated_at)->addHour(7)->format('d M Y H:i')) . '</span>'
                : '';

            $statusBadge = match ($inv->status) {
                'Lunas'       => '<span class="badge badge--success badge-status--lunas">Lunas</span>',
                'Belum Lunas' => '<span class="badge badge--warning badge-status--belum-lunas">Belum Lunas</span>',
                'Batal'       => '<span class="badge badge--danger badge-status--batal">Batal</span>',
                'Hapus'       => '<span class="badge badge--neutral badge-status--hapus">Hapus</span>',
                default       => '<span class="badge badge--neutral">' . e($inv->status) . '</span>',
            };

            $alasanBatalHtml = ($inv->status === 'Batal' && !empty($inv->alasan_batal))
                ? '<span class="badge badge--subtle text-danger" title="' . e($inv->alasan_batal) . '" style="max-width: 180px; display: inline-flex; align-items: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; font-weight: 500; font-size: 12px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 6px; padding: 4px 8px;"><i class="ri-error-warning-line me-1" style="font-size: 13px;"></i><span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' . e($inv->alasan_batal) . '</span></span>'
                : '<span class="text-muted">-</span>';

            $invoiceItems = $inv->penjualanBarang ?? collect();
            $deskripsiCount = $invoiceItems->count();
            $descHtml = '<div class="table-cell-collapsible"><ul class="list-unstyled mb-0">';
            foreach ($invoiceItems->take(2) as $pb) {
                $descHtml .= '<li title="' . e($pb->deskripsi_item) . '">- ' . e($pb->deskripsi_item) . '</li>';
            }
            $descHtml .= '</ul>';
            if ($deskripsiCount > 2) {
                $descHtml .= '<div class="description-extra-container"><ul class="list-unstyled mb-0">';
                foreach ($invoiceItems->slice(2) as $pb) {
                    $descHtml .= '<li title="' . e($pb->deskripsi_item) . '">- ' . e($pb->deskripsi_item) . '</li>';
                }
                $descHtml .= '</ul></div>';
            }
            $descHtml .= '</div>';
            if ($deskripsiCount > 2) {
                $more = $deskripsiCount - 2;
                $descHtml .= $isCustom
                    ? '<button type="button" class="btn btn-link p-0 text-info fw-medium" style="font-size: 11px; text-decoration: none;" onclick="toggleCustomRowExtra(this)">+' . $more . ' item lagi</button>'
                    : '<button type="button" class="badge-more-items" aria-label="Tampilkan ' . $more . ' item deskripsi lainnya"><i class="ri-add-line" aria-hidden="true"></i>' . $more . ' item lagi</button>';
            }

            $payBadge = match ($inv->jenis_pembayaran) {
                'Cash Lunas', 'Cash' => '<span class="badge badge-payment--cash-lunas">' . e($inv->jenis_pembayaran) . '</span>',
                'Transfer Lunas'     => '<span class="badge badge-payment--transfer-lunas">' . e($inv->jenis_pembayaran) . '</span>',
                'Cash Belum Lunas'   => '<span class="badge badge-payment--cash-belum-lunas">' . e($inv->jenis_pembayaran) . '</span>',
                'Transfer DP'        => '<span class="badge badge-payment--transfer-dp">' . e($inv->jenis_pembayaran) . '</span>',
                'PO'                 => '<span class="badge badge-payment--po">' . e($inv->jenis_pembayaran) . '</span>',
                default              => '<span class="badge badge--neutral">' . e($inv->jenis_pembayaran) . '</span>',
            };

            $rekHtml = '<div class="d-inline-flex flex-column align-items-center" style="line-height: 1.25;" title="' . e($rekInfo['formatted']) . '"><span class="badge" style="background: rgba(59, 130, 246, 0.14); color: #60A5FA; border: 1px solid rgba(59, 130, 246, 0.35); padding: 3px 10px; border-radius: 6px; font-weight: 600;"><i class="ri-bank-line"></i> ' . e($rekInfo['bank']) . '</span><small style="color: #94A3B8; font-size: 11px; margin-top: 3px; font-variant-numeric: tabular-nums;">' . e($rekInfo['nomor']) . '</small></div>';

            $adminHtml = '<span style="color:#CBD5E1;">' . e($inv->user ? $inv->user->nama : '-') . '</span>';
            $actionHtml = view('pages.invoices.tokabe.partials.action-dropdown', [
                'inv'       => $inv,
                'rekenings' => $rekenings,
                'isCustom'  => $isCustom,
            ])->render();

            if ($isCustom) {
                $approvalHtml = !empty($inv->no_faktur_pajak)
                    ? '<span class="badge badge--success badge--icon" title="Nomor Faktur: ' . e($inv->no_faktur_pajak) . '"><i class="ri-checkbox-circle-fill"></i> Faktur Pajak Lengkap (Selesai)</span><small class="d-block text-muted mt-1" style="font-size: 11px; font-family: monospace;">' . e($inv->no_faktur_pajak) . '</small>'
                    : ($inv->approval === 'Unlock'
                        ? '<span class="badge badge--info badge--icon" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35);"><i class="ri-lock-unlock-line"></i> Akses Terbuka (Siap Diisi)</span>'
                        : '<span class="badge badge--warning badge--icon"><i class="ri-alert-line"></i> Faktur Pajak Belum Diisi</span><small class="d-block text-warning mt-1" style="font-size: 11px; font-weight: 500; opacity: 0.9;"><i class="ri-lock-line me-1"></i>(Status: Terkunci)</small>');

                $custHtml = '<div class="fw-semibold text-white" style="font-size: 13.5px;">' . e($inv->customer) . '</div>';
                if (!empty($inv->perusahaan)) {
                    $custHtml .= '<div style="font-size: 11.5px; color: #94A3B8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><i class="ri-building-line me-1"></i>' . e($inv->perusahaan) . '</div>';
                }

                $data[] = [
                    '<span class="text-muted fw-semibold">' . $rowNo . '</span>',
                    '<div class="d-flex align-items-center"><button type="button" class="row-expand-indicator" aria-label="Tampilkan rincian invoice" aria-expanded="false"><i class="ri-arrow-right-s-line"></i></button><span class="custom-invoice-tag"><i class="ri-hashtag"></i>' . e($inv->nomor_invoice) . '</span></div>',
                    $custHtml,
                    $inv->no_telepon ? '<span style="font-family: monospace; font-size: 13px; color: #CBD5E1; white-space: nowrap;">' . e($inv->no_telepon) . '</span>' : '<span class="text-muted">-</span>',
                    '<span class="text-white">' . e($tglFmt) . '</span>' . $updHtml,
                    $statusBadge,
                    $alasanBatalHtml,
                    $approvalHtml,
                    $descHtml,
                    '<span style="font-family: monospace; font-size: 13px; color: #CBD5E1;">Rp ' . number_format((float) ($inv->dp ?? 0), 0, ',', ',') . '</span>',
                    '<span style="font-family: monospace; font-size: 13.5px; font-weight: 700; color: #34D399;">Rp ' . number_format((float) ($inv->total_pembayaran ?? 0), 0, ',', ',') . '</span>',
                    $payBadge,
                    $rekHtml,
                    $adminHtml,
                    $actionHtml,
                ];
            } else {
                $approvalBadge = $inv->approval === 'Unlock'
                    ? '<span class="badge badge--icon" style="background: rgba(16, 185, 129, 0.14); color: #6EE7B7; border: 1px solid rgba(16, 185, 129, 0.3);"><i class="ri-lock-unlock-line"></i> Unlock</span>'
                    : '<span class="badge badge--icon" style="background: rgba(148, 163, 184, 0.12); color: #CBD5E1; border: 1px solid rgba(148, 163, 184, 0.25);"><i class="ri-lock-line"></i> Lock</span>';

                $fakturHtml = !empty($inv->no_faktur_pajak)
                    ? '<span class="badge badge--success badge--icon" title="Nomor Faktur: ' . e($inv->no_faktur_pajak) . '"><i class="ri-checkbox-circle-fill"></i> Lengkap</span><small class="d-block text-muted mt-1" style="font-size: 11px; font-family: monospace;">' . e($inv->no_faktur_pajak) . '</small>'
                    : '<span class="badge badge--warning badge--icon"><i class="ri-alert-line"></i> Belum Diisi</span>';

                $data[] = [
                    '<input type="checkbox" class="form-check-input invoice-bulk-checkbox" value="' . e($inv->id) . '" data-nomor="' . e($inv->nomor_invoice) . '" data-customer="' . e($inv->customer) . '" aria-label="Pilih invoice ' . e($inv->nomor_invoice) . '">',
                    '<span class="text-muted fw-semibold">' . $rowNo . '</span>',
                    '<div class="d-flex align-items-center"><button type="button" class="row-expand-indicator" aria-label="Tampilkan rincian invoice" aria-expanded="false"><i class="ri-arrow-right-s-line"></i></button><p class="fw-medium mb-0 ms-1">' . e($inv->nomor_invoice) . '</p></div>',
                    '<span class="text-white fw-medium">' . e($inv->customer) . '</span>',
                    '<span style="font-family: monospace; font-size: 13px; color: #CBD5E1;">' . e($inv->no_telepon ?: '-') . '</span>',
                    '<span class="text-white">' . e($tglFmt) . '</span>' . $updHtml,
                    $statusBadge,
                    $alasanBatalHtml,
                    $approvalBadge,
                    $fakturHtml,
                    $descHtml,
                    '<span style="font-variant-numeric:tabular-nums; color:#CBD5E1;">Rp ' . number_format((float) ($inv->dp ?? 0), 0, ',', ',') . '</span>',
                    '<span style="font-weight:600; font-variant-numeric:tabular-nums; color:#FFFFFF;">Rp ' . number_format((float) ($inv->total_pembayaran ?? 0), 0, ',', ',') . '</span>',
                    $payBadge,
                    $rekHtml,
                    $adminHtml,
                    $actionHtml,
                ];
            }
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'bulkMeta'        => $bulkMeta,
        ]);
    }

    private function buildRekeningFilterOptionsFromDb(bool $isCustom, $rekenings): array
    {
        $activeRekening = $rekenings->firstWhere('status', 'Aktif');
        $query = DB::table('penjualan_tokabe')->whereNull('deleted_at');
        if ($isCustom) {
            $query->where('is_custom', 1);
        } else {
            $query->where(function ($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            });
        }

        $grouped = $query->selectRaw('no_rek, COUNT(*) as cnt')->groupBy('no_rek')->get();
        $counts = [];
        foreach ($grouped as $g) {
            $info = $this->resolveRekeningInfo($g->no_rek, $rekenings, $activeRekening);
            $label = $info['label'] ?? '';
            if ($label !== '') {
                $counts[$label] = ($counts[$label] ?? 0) + (int) $g->cnt;
            }
        }

        foreach ($rekenings as $rek) {
            $label = "{$rek->nama_bank} - {$rek->nomor_rekening}";
            if (!array_key_exists($label, $counts)) {
                $counts[$label] = 0;
            }
        }

        arsort($counts);

        $options = [];
        foreach ($counts as $label => $count) {
            $options[] = [
                'label' => $label,
                'count' => $count,
            ];
        }

        return $options;
    }

    public function getCardsData(Request $request)
    {
        $timeframe = $request->query('timeframe', 'year');
        $mode = $request->query('mode');
        $date = $request->query('date');
        $month = $request->query('month');
        $year = $request->query('year');

        Carbon::setLocale('id');
        $now = Carbon::now(new \DateTimeZone('Asia/Jakarta'));
        $yearNow = $now->year;
        $monthNow = $now->month;

        $query = PenjualanTokabe::query()->where(function($q) {
            $q->where('is_custom', 0)->orWhereNull('is_custom');
        });
        $card4Query = PenjualanTokabe::query()->where(function($q) {
            $q->where('is_custom', 0)->orWhereNull('is_custom');
        });

        $periodLabel = '';
        $card4MonthName = '';

        if ($timeframe === 'today') {
            $today = $now->toDateString();
            $query->whereDate('tgl_penjualan', $today);
            $periodLabel = 'HARI INI';
            
            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'week') {
            $startOfWeek = $now->copy()->startOfWeek()->format('Y-m-d 00:00:00');
            $endOfWeek = $now->copy()->endOfWeek()->format('Y-m-d 23:59:59');
            $query->whereBetween('tgl_penjualan', [$startOfWeek, $endOfWeek]);
            $periodLabel = 'MINGGU INI';

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'month') {
            $query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $periodLabel = 'BULAN ' . strtoupper($now->translatedFormat('F Y'));

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'year') {
            $query->whereYear('tgl_penjualan', $yearNow);
            $periodLabel = 'TAHUN ' . $yearNow;

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F'));
        } elseif ($timeframe === 'last_year') {
            $lastYear = $yearNow - 1;
            $query->whereYear('tgl_penjualan', $lastYear);
            $periodLabel = 'TAHUN ' . $lastYear;

            $card4Query->whereYear('tgl_penjualan', $lastYear)->whereMonth('tgl_penjualan', 12);
            $card4MonthName = 'DESEMBER ' . $lastYear;
        } elseif ($timeframe === 'custom') {
            if ($mode === 'date' && $date) {
                $parsedDate = Carbon::parse($date);
                $query->whereDate('tgl_penjualan', $parsedDate->toDateString());
                $periodLabel = 'TANGGAL ' . $parsedDate->format('d/m/Y');

                $card4Query->whereYear('tgl_penjualan', $parsedDate->year)->whereMonth('tgl_penjualan', $parsedDate->month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'month' && $month && $year) {
                $query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $month);
                $parsedDate = Carbon::createFromDate($year, $month, 1);
                $periodLabel = 'BULAN ' . strtoupper($parsedDate->translatedFormat('F Y'));

                $card4Query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'year' && $year) {
                $query->whereYear('tgl_penjualan', $year);
                $periodLabel = 'TAHUN ' . $year;

                $card4Month = ($year == $yearNow) ? $monthNow : 12;
                $card4Query->whereYear('tgl_penjualan', $year)->whereMonth('tgl_penjualan', $card4Month);
                $parsedDate = Carbon::createFromDate($year, $card4Month, 1);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F') . ($year != $yearNow ? ' ' . $year : ''));
            } else {
                $query->whereYear('tgl_penjualan', $yearNow);
                $periodLabel = 'TAHUN ' . $yearNow;

                $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
                $card4MonthName = strtoupper($now->translatedFormat('F'));
            }
        }

        // =========================================================================
        // CARD NON-PO (jenis_pembayaran != 'PO' atau NULL)
        // =========================================================================
        // 5 TRANSACTION CARDS STATISTIK INVOICE (TAHUNAN & BULANAN)
        // =========================================================================
        $queryAktif = (clone $query)->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '<>', 'Batal');
        });

        // 1. Total Pendapatan Bersih Invoice Tahun Ini (Periode) - sebelum PPN, tanpa Batal
        $totalNominal = (clone $queryAktif)->sum('total_harga');
        $jlhInvoice = (clone $queryAktif)->count();
        $valCard1 = number_format($totalNominal, 0, ',', '.');

        // 2. Total Invoice Lunas Tahun Ini (Periode) - nilai bersih sebelum PPN
        $dataLunas = (clone $query)->where('status', 'Lunas');
        $totLunas = (clone $dataLunas)->sum('total_harga');
        $lunasCount = (clone $dataLunas)->count();
        $valCard2 = number_format($totLunas, 0, ',', '.');

        // 3. Total Invoice Belum Lunas Tahun Ini (Periode)
        $dataBlmLunas = (clone $query)->where('status', 'Belum Lunas');
        $belumLunasCount = (clone $dataBlmLunas)->count();
        $totalBB = (clone $dataBlmLunas)->sum('sisa_pembayaran');
        $valCard3 = number_format($totalBB, 0, ',', '.');

        // 4. Total Terbayar Bulan Ini (Kas masuk aktual tanpa double counting DP/termin)
        $dataLunasMonth = (clone $card4Query)->where('status', 'Lunas');
        $dataBlmLunasMonth = (clone $card4Query)->where('status', 'Belum Lunas');
        $totLunasMonth = (clone $dataLunasMonth)->sum('total_pembayaran');
        $totDpMonth = (clone $dataBlmLunasMonth)->where('dp', '>', 0)->sum('dp');
        $totalTerbayarBulanVal = $totLunasMonth + $totDpMonth;
        $terbayarBulanCount = (clone $dataLunasMonth)->count() + (clone $dataBlmLunasMonth)->where('dp', '>', 0)->count();
        $valCard4 = number_format($totalTerbayarBulanVal, 0, ',', '.');

        // 5. Total Belum Terbayar Bulan Ini (Sisa tagihan bulan berjalan)
        $belumLunasMonthCount = (clone $dataBlmLunasMonth)->count();
        $totalBBMonth = (clone $dataBlmLunasMonth)->sum('sisa_pembayaran');
        $valCardBulanBelum = number_format($totalBBMonth, 0, ',', '.');

        // Card Batal (nilai bersih sebelum PPN)
        $dataBatal = (clone $query)->where('status', 'Batal');
        $batal = (clone $dataBatal)->count();
        $totalBatal = (clone $dataBatal)->sum('total_harga');
        $valCard5 = number_format($totalBatal, 0, ',', '.');


        // Pajak PPN & PPh
        $dataPajak = (clone $queryAktif)
            ->select('ppn', 'diskon', 'potongan', 'pph', 'total_pembayaran', 'total_harga', 'kode_ppn', 'biaya_express', 'ongkir', 'is_telkomsel')
            ->get();
        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = !empty($inv->ppn) && (float)$inv->ppn > 0;
            $hasDiskon = !empty($inv->diskon) && (float)$inv->diskon > 0;
            $hasPotongan = !empty($inv->potongan) && (float)$inv->potongan > 0;
            $hasPph = !empty($inv->pph) && (float)$inv->pph > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (!$hasDiskon && !$hasPotongan && !$hasPph && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?: (!empty($inv->is_telkomsel) ? '03' : '01');
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }

            if ($hasPph) {
                $nominalPph = PenjualanTokabe::calcPphNominal($inv);
                $pphTotal += $nominalPph;
                $pphTotalCount++;
            }
        }

        return response()->json([
            'status' => 'success',
            'periodLabel' => $periodLabel,
            'card4MonthName' => $card4MonthName,
            'card1' => ['nominal' => $valCard1, 'count' => $jlhInvoice],
            'card2' => ['nominal' => $valCard2, 'count' => $lunasCount],
            'card3' => ['nominal' => $valCard3, 'count' => $belumLunasCount],
            'card4' => ['nominal' => $valCard4, 'count' => $terbayarBulanCount],
            'cardBulanBelum' => ['nominal' => $valCardBulanBelum, 'count' => $belumLunasMonthCount],
            'card5' => ['nominal' => $valCard5, 'count' => $batal],
            'cardHapus' => ['nominal' => '0', 'count' => 0],
            'card6' => ['nominal' => number_format($ppnTotal, 0, ',', '.'), 'count' => $ppnTotalCount],
            'card7' => ['nominal' => number_format($pphTotal, 0, ',', '.'), 'count' => $pphTotalCount],
            'card8' => ['nominal' => number_format($ppn01, 0, ',', '.'), 'count' => $ppn01Count],
            'card9' => ['nominal' => number_format($ppn02, 0, ',', '.'), 'count' => $ppn02Count],
            'card10' => ['nominal' => number_format($ppn03, 0, ',', '.'), 'count' => $ppn03Count],
            'card11' => ['nominal' => number_format($ppn04, 0, ',', '.'), 'count' => $ppn04Count],
        ]);
    }

    public function listInvoiceTokabeCustom()
    {
        // Auto-lock invoice custom jika sudah lewat batas waktu unlock (6 jam)
        PenjualanTokabe::where('is_custom', 1)
            ->where('approval', 'Unlock')
            ->whereNotNull('approved_at')
            ->where('approved_at', '<', now()->subHours(6))
            ->update(['approval' => 'Lock', 'approved_at' => null]);

        $perusahaan = null;
        $invoices = collect();

        Carbon::setLocale('id');
        $yearNow = Carbon::now()->year;
        $monthNow = Carbon::now()->month;

        $rekenings = Rekening::all()->keyBy('id');

        $cardStats = Cache::remember('tkb_custom_invoice_card_stats_' . $yearNow . '_' . $monthNow, 30, function () use ($yearNow, $monthNow) {
            $stats = DB::table('penjualan_tokabe')
                ->whereNull('deleted_at')
                ->where('is_custom', 1)
                ->selectRaw("
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN 1 END) as jlh_invoice,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as total_per_tahun,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN total_harga ELSE 0 END), 0) as total_lunas,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Lunas' THEN 1 END) as lunas,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN dp ELSE 0 END), 0) as tot_dp_tahun,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as jumlah_bb_per_tahun,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Lunas' THEN total_pembayaran WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN COALESCE(dp, 0) ELSE 0 END), 0) as total_terbayar_bulan,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND (status = 'Lunas' OR (status = 'Belum Lunas' AND COALESCE(dp, 0) > 0)) THEN 1 END) as terbayar_bulan_count,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN sisa_pembayaran ELSE 0 END), 0) as jumlah_bb_per_bulan,
                    COUNT(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND status = 'Belum Lunas' THEN 1 END) as belum_lunas_month,
                    COUNT(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN 1 END) as batal,
                    COALESCE(SUM(CASE WHEN status = 'Batal' AND YEAR(tgl_penjualan) = ? THEN total_harga ELSE 0 END), 0) as jumlah_batal,
                    COALESCE(SUM(CASE WHEN YEAR(tgl_penjualan) = ? AND MONTH(tgl_penjualan) = ? AND COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as total_per_bulan,
                    COALESCE(SUM(CASE WHEN COALESCE(status, '') <> 'Batal' THEN total_harga ELSE 0 END), 0) as jumlah_invoice
                ", [
                    $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $yearNow, $yearNow,
                    $yearNow, $monthNow, $yearNow, $monthNow,
                    $yearNow, $monthNow,
                    $yearNow, $monthNow, $yearNow, $monthNow,
                    $yearNow, $yearNow, $yearNow, $monthNow
                ])
                ->first();

            return [
                'jlhInvoice' => $stats->jlh_invoice ?? 0,
                'totalPerTahun' => $stats->total_per_tahun ?? 0,
                'jumlahPerTahun' => $stats->total_per_tahun ?? 0,
                'lunas' => $stats->lunas ?? 0,
                'totalLunasThn' => $stats->total_lunas ?? 0,
                'belumLunas' => $stats->belum_lunas ?? 0,
                'jumlahBBPerTahun' => $stats->jumlah_bb_per_tahun ?? 0,
                'totalTerbayarBulan' => $stats->total_terbayar_bulan ?? 0,
                'terbayarBulanCount' => $stats->terbayar_bulan_count ?? 0,
                'belumLunasMonth' => $stats->belum_lunas_month ?? 0,
                'jumlahBBPerBulan' => $stats->jumlah_bb_per_bulan ?? 0,
                'jumlahPO' => 0,
                'countAllInvPO' => 0,
                'jumlahPOLunas' => 0,
                'countAllSettledPO' => 0,
                'jumlahPOBlmLunas' => 0,
                'countAllOutstandingPO' => 0,
                'jumlahBBPerBulanPO' => 0,
                'blmLunasPO' => 0,
                'batal' => $stats->batal ?? 0,
                'jumlahBatal' => $stats->jumlah_batal ?? 0,
                'totalPerBulan' => $stats->total_per_bulan ?? 0,
                'jumlahPerBulan' => $stats->total_per_bulan ?? 0,
                'jumlahInvoice' => $stats->jumlah_invoice ?? 0,
                'hapus' => 0,
                'jumlahHapus' => 0,
            ];
        });

        extract($cardStats);

        // Perhitungan PPN & PPh Tahun Ini untuk Custom Invoice
        $dataPajak = DB::table('penjualan_tokabe')
            ->whereNull('deleted_at')
            ->where('is_custom', 1)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '<>', 'Batal');
            })
            ->whereYear('tgl_penjualan', $yearNow)
            ->select('ppn', 'diskon', 'potongan', 'pph', 'total_pembayaran', 'total_harga', 'kode_ppn', 'biaya_express', 'ongkir', 'is_telkomsel')
            ->get();

        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = !empty($inv->ppn) && (float)$inv->ppn > 0;
            $hasDiskon = !empty($inv->diskon) && (float)$inv->diskon > 0;
            $hasPotongan = !empty($inv->potongan) && (float)$inv->potongan > 0;
            $hasPph = !empty($inv->pph) && (float)$inv->pph > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (!$hasDiskon && !$hasPotongan && !$hasPph && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?: (!empty($inv->is_telkomsel) ? '03' : '01');
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }

            if ($hasPph) {
                $nominalPph = PenjualanTokabe::calcPphNominal($inv);
                $pphTotal += $nominalPph;
                $pphTotalCount++;
            }
        }

        $penjualan = collect();
        $tabStatsRow = DB::table('penjualan_tokabe')
            ->whereNull('deleted_at')
            ->where('is_custom', 1)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Lunas' THEN 1 ELSE 0 END) as lunas,
                SUM(CASE WHEN status = 'Belum Lunas' THEN 1 ELSE 0 END) as belum_lunas,
                SUM(CASE WHEN status = 'Batal' THEN 1 ELSE 0 END) as batal
            ")
            ->first();
        $totalPenjualanCount = (int) ($tabStatsRow->total ?? 0);
        $statusTabCounts = [
            'all'         => $totalPenjualanCount,
            'lunas'       => (int) ($tabStatsRow->lunas ?? 0),
            'belum_lunas' => (int) ($tabStatsRow->belum_lunas ?? 0),
            'batal'       => (int) ($tabStatsRow->batal ?? 0),
        ];

        $rekeningFilterOptions = $this->buildRekeningFilterOptionsFromDb(true, $rekenings);

        $availableYears = DB::table('penjualan_tokabe')
            ->where('is_custom', 1)
            ->whereNull('deleted_at')
            ->whereNotNull('tgl_penjualan')
            ->selectRaw('DISTINCT YEAR(tgl_penjualan) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (empty($availableYears)) {
            $availableYears = [$yearNow, $yearNow - 1];
        } else {
            if (!in_array($yearNow, $availableYears)) {
                array_unshift($availableYears, $yearNow);
            }
            rsort($availableYears);
        }

        return view('pages.invoices.tokabe.daftar-invoiceTokabeCustom', compact(
            'invoices', 'perusahaan', 'penjualan', 'totalPenjualanCount', 'statusTabCounts', 'rekenings', 'rekeningFilterOptions',
            'jlhInvoice', 'lunas', 'belumLunas', 'batal', 
            'totalLunasThn', 'jumlahBatal', 'jumlahInvoice', 'jumlahBBPerTahun', 'jumlahBBPerBulan', 
            'totalTerbayarBulan', 'terbayarBulanCount',
            'jumlahPerBulan', 'jumlahPerTahun', 'totalPerTahun', 'belumLunasMonth',
            'jumlahPO', 'countAllInvPO', 'jumlahPOLunas', 'countAllSettledPO', 
            'jumlahPOBlmLunas', 'countAllOutstandingPO', 'jumlahBBPerBulanPO', 'blmLunasPO',
            'hapus', 'jumlahHapus',
            'ppnTotal', 'ppnTotalCount', 'ppn01', 'ppn01Count', 'ppn02', 'ppn02Count',
            'ppn03', 'ppn03Count', 'ppn04', 'ppn04Count', 'pphTotal', 'pphTotalCount', 'availableYears'
        ));
    }

    public function getCustomCardsData(Request $request)
    {
        $timeframe = $request->query('timeframe', 'year');
        $mode = $request->query('mode');
        $date = $request->query('date');
        $month = $request->query('month');
        $year = $request->query('year');

        Carbon::setLocale('id');
        $now = Carbon::now(new \DateTimeZone('Asia/Jakarta'));
        $yearNow = $now->year;
        $monthNow = $now->month;

        $query = PenjualanTokabe::query()->where('is_custom', 1);
        $card4Query = PenjualanTokabe::query()->where('is_custom', 1);
        $queryDeleted = PenjualanTokabe::onlyTrashed()->where('is_custom', 1);

        $periodLabel = '';
        $card4MonthName = '';

        if ($timeframe === 'today') {
            $today = $now->toDateString();
            $query->whereDate('tgl_penjualan', $today);
            $queryDeleted->whereDate('tgl_penjualan', $today);
            $periodLabel = 'HARI INI';
            
            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'week') {
            $startOfWeek = $now->copy()->startOfWeek()->format('Y-m-d 00:00:00');
            $endOfWeek = $now->copy()->endOfWeek()->format('Y-m-d 23:59:59');
            $query->whereBetween('tgl_penjualan', [$startOfWeek, $endOfWeek]);
            $queryDeleted->whereBetween('tgl_penjualan', [$startOfWeek, $endOfWeek]);
            $periodLabel = 'MINGGU INI';

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'month') {
            $query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $queryDeleted->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $periodLabel = 'BULAN ' . strtoupper($now->translatedFormat('F Y'));

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F Y'));
        } elseif ($timeframe === 'year') {
            $query->whereYear('tgl_penjualan', $yearNow);
            $queryDeleted->whereYear('tgl_penjualan', $yearNow);
            $periodLabel = 'TAHUN ' . $yearNow;

            $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
            $card4MonthName = strtoupper($now->translatedFormat('F'));
        } elseif ($timeframe === 'last_year') {
            $lastYear = $yearNow - 1;
            $query->whereYear('tgl_penjualan', $lastYear);
            $queryDeleted->whereYear('tgl_penjualan', $lastYear);
            $periodLabel = 'TAHUN ' . $lastYear;

            $card4Query->whereYear('tgl_penjualan', $lastYear)->whereMonth('tgl_penjualan', 12);
            $card4MonthName = 'DESEMBER ' . $lastYear;
        } elseif ($timeframe === 'custom') {
            if ($mode === 'date' && !empty($date)) {
                $parsedDate = Carbon::parse($date);
                $query->whereDate('tgl_penjualan', $parsedDate->toDateString());
                $queryDeleted->whereDate('tgl_penjualan', $parsedDate->toDateString());
                $periodLabel = 'TANGGAL ' . $parsedDate->format('d/m/Y');

                $card4Query->whereYear('tgl_penjualan', $parsedDate->year)->whereMonth('tgl_penjualan', $parsedDate->month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'month' && !empty($month) && !empty($year)) {
                $query->whereYear('tgl_penjualan', (int)$year)->whereMonth('tgl_penjualan', (int)$month);
                $queryDeleted->whereYear('tgl_penjualan', (int)$year)->whereMonth('tgl_penjualan', (int)$month);
                $parsedDate = Carbon::createFromDate((int)$year, (int)$month, 1);
                $periodLabel = 'BULAN ' . strtoupper($parsedDate->translatedFormat('F Y'));

                $card4Query->whereYear('tgl_penjualan', (int)$year)->whereMonth('tgl_penjualan', (int)$month);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F Y'));
            } elseif ($mode === 'year' && !empty($year)) {
                $query->whereYear('tgl_penjualan', (int)$year);
                $queryDeleted->whereYear('tgl_penjualan', (int)$year);
                $periodLabel = 'TAHUN ' . $year;

                $card4Month = ($year == $yearNow) ? $monthNow : 12;
                $card4Query->whereYear('tgl_penjualan', (int)$year)->whereMonth('tgl_penjualan', $card4Month);
                $parsedDate = Carbon::createFromDate((int)$year, $card4Month, 1);
                $card4MonthName = strtoupper($parsedDate->translatedFormat('F') . ($year != $yearNow ? ' ' . $year : ''));
            } else {
                $query->whereYear('tgl_penjualan', $yearNow);
                $queryDeleted->whereYear('tgl_penjualan', $yearNow);
                $periodLabel = 'TAHUN ' . $yearNow;

                $card4Query->whereYear('tgl_penjualan', $yearNow)->whereMonth('tgl_penjualan', $monthNow);
                $card4MonthName = strtoupper($now->translatedFormat('F'));
            }
        }

        // =========================================================================
        // 5 TRANSACTION CARDS STATISTIK INVOICE CUSTOM (TAHUNAN & BULANAN)
        // =========================================================================
        $queryAktif = (clone $query)->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '<>', 'Batal');
        });

        // 1. Total Pendapatan Bersih Invoice Tahun Ini (Periode) - sebelum PPN, tanpa Batal
        $totalNominal = (clone $queryAktif)->sum('total_harga');
        $jlhInvoice = (clone $queryAktif)->count();
        $valCard1 = number_format($totalNominal, 0, ',', '.');

        // 2. Total Invoice Lunas Tahun Ini (nilai bersih sebelum PPN)
        $dataLunas = (clone $query)->where('status', 'Lunas');
        $totLunas = (clone $dataLunas)->sum('total_harga');
        $lunasCount = (clone $dataLunas)->count();
        $valCard2 = number_format($totLunas, 0, ',', '.');

        // 3. Total Invoice Belum Lunas Tahun Ini
        $dataBlmLunas = (clone $query)->where('status', 'Belum Lunas');
        $belumLunasCount = (clone $dataBlmLunas)->count();
        $totalBB = (clone $dataBlmLunas)->sum('sisa_pembayaran');
        $valCard3 = number_format($totalBB, 0, ',', '.');

        // 4. Total Terbayar Bulan Ini
        $dataLunasMonth = (clone $card4Query)->where('status', 'Lunas');
        $dataBlmLunasMonth = (clone $card4Query)->where('status', 'Belum Lunas');
        $totLunasMonth = (clone $dataLunasMonth)->sum('total_pembayaran');
        $totDpMonth = (clone $dataBlmLunasMonth)->where('dp', '>', 0)->sum('dp');
        $totalTerbayarBulanVal = $totLunasMonth + $totDpMonth;
        $terbayarBulanCount = (clone $dataLunasMonth)->count() + (clone $dataBlmLunasMonth)->where('dp', '>', 0)->count();
        $valCard4 = number_format($totalTerbayarBulanVal, 0, ',', '.');

        // 5. Total Belum Terbayar Bulan Ini
        $belumLunasMonthCount = (clone $dataBlmLunasMonth)->count();
        $totalBBMonth = (clone $dataBlmLunasMonth)->sum('sisa_pembayaran');
        $valCardBulanBelum = number_format($totalBBMonth, 0, ',', '.');

        // Card 5: Batal (nilai bersih sebelum PPN)
        $dataBatal = (clone $query)->where('status', 'Batal');
        $batal = (clone $dataBatal)->count();
        $totalBatal = (clone $dataBatal)->sum('total_harga');
        $valCard5 = number_format($totalBatal, 0, ',', '.');

        // Pajak PPN & PPh
        $dataPajak = (clone $queryAktif)
            ->select('ppn', 'diskon', 'potongan', 'pph', 'total_pembayaran', 'total_harga', 'kode_ppn', 'biaya_express', 'ongkir', 'is_telkomsel')
            ->get();
        $ppnTotal = 0;
        $ppnTotalCount = 0;
        $ppn01 = 0;
        $ppn01Count = 0;
        $ppn02 = 0;
        $ppn02Count = 0;
        $ppn03 = 0;
        $ppn03Count = 0;
        $ppn04 = 0;
        $ppn04Count = 0;
        $pphTotal = 0;
        $pphTotalCount = 0;

        foreach ($dataPajak as $inv) {
            $hasPpn = !empty($inv->ppn) && (float)$inv->ppn > 0;
            $hasDiskon = !empty($inv->diskon) && (float)$inv->diskon > 0;
            $hasPotongan = !empty($inv->potongan) && (float)$inv->potongan > 0;
            $hasPph = !empty($inv->pph) && (float)$inv->pph > 0;
            $nominalPpn = 0;

            if ($hasPpn) {
                $nominalPpn = ($inv->ppn / 100) * ($inv->total_harga ?? 0);
            } elseif (!$hasDiskon && !$hasPotongan && !$hasPph && $inv->total_pembayaran > $inv->total_harga && $inv->total_harga > 0) {
                $nominalPpn = $inv->total_pembayaran - $inv->total_harga;
                $hasPpn = true;
            }

            if ($hasPpn && $nominalPpn > 0) {
                $ppnTotal += $nominalPpn;
                $ppnTotalCount++;

                $kode = $inv->kode_ppn ?: (!empty($inv->is_telkomsel) ? '03' : '01');
                if ($kode == '01') {
                    $ppn01 += $nominalPpn;
                    $ppn01Count++;
                } elseif ($kode == '02') {
                    $ppn02 += $nominalPpn;
                    $ppn02Count++;
                } elseif ($kode == '03') {
                    $ppn03 += $nominalPpn;
                    $ppn03Count++;
                } elseif ($kode == '04') {
                    $ppn04 += $nominalPpn;
                    $ppn04Count++;
                }
            }

            if ($hasPph) {
                $nominalPph = PenjualanTokabe::calcPphNominal($inv);
                $pphTotal += $nominalPph;
                $pphTotalCount++;
            }
        }

        return response()->json([
            'status' => 'success',
            'periodLabel' => $periodLabel,
            'card4MonthName' => $card4MonthName,
            'card1' => ['nominal' => $valCard1, 'count' => $jlhInvoice],
            'card2' => ['nominal' => $valCard2, 'count' => $lunasCount],
            'card3' => ['nominal' => $valCard3, 'count' => $belumLunasCount],
            'card4' => ['nominal' => $valCard4, 'count' => $terbayarBulanCount],
            'cardBulanBelum' => ['nominal' => $valCardBulanBelum, 'count' => $belumLunasMonthCount],
            'card5' => ['nominal' => $valCard5, 'count' => $batal],
            'cardHapus' => ['nominal' => '0', 'count' => 0],
            'card6' => ['nominal' => number_format($ppnTotal, 0, ',', '.'), 'count' => $ppnTotalCount],
            'card7' => ['nominal' => number_format($pphTotal, 0, ',', '.'), 'count' => $pphTotalCount],
            'card8' => ['nominal' => number_format($ppn01, 0, ',', '.'), 'count' => $ppn01Count],
            'card9' => ['nominal' => number_format($ppn02, 0, ',', '.'), 'count' => $ppn02Count],
            'card10' => ['nominal' => number_format($ppn03, 0, ',', '.'), 'count' => $ppn03Count],
            'card11' => ['nominal' => number_format($ppn04, 0, ',', '.'), 'count' => $ppn04Count],
        ]);
    }

    public function addInvoice()
    {
        $no_invoice = $this->generateNoInvoice();
        $invoice = Invoice::where('perusahaan_id', 2)->get();
        $admin = User::whereIn('role', ['Admin', 'Pemilik'])
            ->where('status', 'Aktif')
            ->where('is_invoice_signer', true)
            ->get();
        $order = Order::all();
        $materials = collect();
        $tanggal = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $year = $tanggal->format('Y'); 
        $month = $tanggal->format('m'); 
        $day = $tanggal->format('d');
        $formatJam = $tanggal->format('H:i'); 
        $hariIni = sprintf('%s-%s-%s', $year, $month, $day);
        $catalogItems = Item::orderBy('nama_item')->get();
        if ($catalogItems->isEmpty()) {
            $defaultItems = [
                ['nama_item' => 'Barang', 'jenis_pajak' => 'ppn'],
                ['nama_item' => 'Barang dan Jasa', 'jenis_pajak' => 'ppn_pph'],
                ['nama_item' => 'Jasa', 'jenis_pajak' => 'pph'],
                ['nama_item' => 'Jasa Periklanan', 'jenis_pajak' => 'ppn_pph'],
            ];
            foreach ($defaultItems as $row) {
                Item::firstOrCreate(
                    ['nama_item' => $row['nama_item']],
                    ['jenis_pajak' => $row['jenis_pajak']]
                );
            }
            $catalogItems = Item::orderBy('nama_item')->get();
        }
        $jenisBarang = $catalogItems;

        $kontak = PenjualanTokabe::select('customer', 'no_telepon', 'perusahaan', 'npwp', 'jenis_identitas_pajak')->whereNotNull('customer')->get();
        try {
            $rekenings = Rekening::orderBy('id')->get();
        } catch (\Throwable $e) {
            $rekenings = collect();
        }
        $defaultRekening = $rekenings->first(function ($r) {
            return stripos((string) $r->nama_bank, 'bsi') !== false;
        }) ?? $rekenings->firstWhere('status', 'Aktif') ?? $rekenings->first();
        $defaultRekeningId = $defaultRekening ? $defaultRekening->id : null;
        try {
            $kategoriInvoices = KategoriInvoice::where('is_active', true)->orderBy('nama_kategori')->get();
        } catch (\Throwable $e) {
            $kategoriInvoices = collect();
        }
        return view('pages.invoices.tokabe.addInvoice', compact('invoice', 'admin', 'order', 'no_invoice', 'hariIni', 'formatJam', 'kontak', 'jenisBarang', 'rekenings', 'defaultRekeningId', 'kategoriInvoices'));
    }

    public function addInvoiceCustom()
    {
        $no_invoice = $this->generateNoInvoice();
        $invoice = Invoice::where('perusahaan_id', 2)->get();
        $admin = User::whereIn('role', ['Admin', 'Pemilik'])
            ->where('status', 'Aktif')
            ->where('is_invoice_signer', true)
            ->get();
        $order = Order::all();
        $materials = collect();
        $tanggal = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $year = $tanggal->format('Y'); 
        $month = $tanggal->format('m'); 
        $day = $tanggal->format('d');
        $formatJam = $tanggal->format('H:i'); 
        $hariIni = sprintf('%s-%s-%s', $year, $month, $day);
        $catalogItems = Item::orderBy('nama_item')->get();
        if ($catalogItems->isEmpty()) {
            $defaultItems = [
                ['nama_item' => 'Barang', 'jenis_pajak' => 'ppn'],
                ['nama_item' => 'Barang dan Jasa', 'jenis_pajak' => 'ppn_pph'],
                ['nama_item' => 'Jasa', 'jenis_pajak' => 'pph'],
                ['nama_item' => 'Jasa Periklanan', 'jenis_pajak' => 'ppn_pph'],
            ];
            foreach ($defaultItems as $row) {
                Item::firstOrCreate(
                    ['nama_item' => $row['nama_item']],
                    ['jenis_pajak' => $row['jenis_pajak']]
                );
            }
            $catalogItems = Item::orderBy('nama_item')->get();
        }
        $jenisBarang = $catalogItems;

        $kontak = PenjualanTokabe::select('customer', 'no_telepon', 'perusahaan', 'npwp')->whereNotNull('customer')->get();
        try {
            $rekenings = Rekening::orderBy('id')->get();
        } catch (\Throwable $e) {
            $rekenings = collect();
        }
        $defaultRekening = $rekenings->first(function ($r) {
            return stripos((string) $r->nama_bank, 'bsi') !== false;
        }) ?? $rekenings->firstWhere('status', 'Aktif') ?? $rekenings->first();
        $defaultRekeningId = $defaultRekening ? $defaultRekening->id : null;
        try {
            $kategoriInvoices = KategoriInvoice::where('is_active', true)->orderBy('nama_kategori')->get();
        } catch (\Throwable $e) {
            $kategoriInvoices = collect();
        }
        return view('pages.invoices.tokabe.addInvoiceCustom', compact('invoice', 'admin', 'order', 'no_invoice', 'hariIni', 'formatJam', 'kontak', 'jenisBarang', 'rekenings', 'defaultRekeningId', 'kategoriInvoices'));
    }

    public function generateNoInvoice($tanggal = null, bool $forUpdate = false)
    {
        $tanggal = $tanggal ? Carbon::parse($tanggal) : Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $year = $tanggal->format('Y'); // Tahun
        $month = $tanggal->format('m'); // Bulan dalam angka

        // Konversi bulan ke angka Romawi
        $romawiBulan = $this->convertToRoman((int)$month);

        // Ambil invoice Tokabe reguler terakhir di bulan dan tahun yang sama
        // Hanya mencari nomor dengan format standar: {angka 1-4 digit}/TKB/{romawiBulan}/{year}
        // dan mengabaikan invoice custom agar urutan nomor standar tidak terganggu
        $query = PenjualanTokabe::withTrashed()
            ->where(function ($q) {
                $q->where('is_custom', 0)->orWhereNull('is_custom');
            })
            ->where('nomor_invoice', 'REGEXP', "^[0-9]{1,4}/TKB/{$romawiBulan}/{$year}$")
            ->orderByRaw("CAST(SUBSTRING_INDEX(nomor_invoice, '/', 1) AS UNSIGNED) DESC");

        if ($forUpdate) {
            $query->lockForUpdate();
        }

        $lastInvoice = $query->value('nomor_invoice');

        $last_number = $lastInvoice ? ((int) explode('/', $lastInvoice)[0]) : 0;

        // Cari nomor urut berikutnya yang belum pernah dipakai (termasuk invoice yang dihapus/soft-deleted)
        do {
            $last_number++;
            $candidateNumber = sprintf('%03d', $last_number) . "/TKB/{$romawiBulan}/{$year}";
        } while (PenjualanTokabe::withTrashed()->where('nomor_invoice', $candidateNumber)->exists());

        return $candidateNumber;
    }

    private function parseCurrencyInt($value): int
    {
        $clean = preg_replace('/[^0-9]/', '', (string) ($value ?? ''));
        return $clean !== '' ? (int) $clean : 0;
    }

    private function parsePercentFloat($value): float
    {
        $raw = str_replace(',', '.', trim((string) ($value ?? '')));
        $clean = preg_replace('/[^0-9.]/', '', $raw);
        if ($clean === '' || !is_numeric($clean)) {
            return 0.0;
        }
        return round((float) $clean, 2);
    }

    private function calculateSubmittedSubtotal(Request $request): int
    {
        $subtotal = 0;
        $hasLine = false;
        $keys = array_unique(array_merge(
            array_keys((array) $request->input('item_id', [])),
            array_keys((array) $request->input('barang_id', []))
        ));

        foreach ($keys as $key) {
            $itemVal = $request->input("item_id.$key") ?? $request->input("barang_id.$key");
            if (empty($itemVal)) {
                continue;
            }
            $qty = (float) ($request->input("qty.$key") ?? 0);
            $harga = $this->parseCurrencyInt($request->input("hrg.$key", 0));
            if ($qty > 0 && $harga > 0) {
                $subtotal += (int) round($qty * $harga);
                $hasLine = true;
            }
        }

        return $hasLine ? $subtotal : $this->parseCurrencyInt($request->tot_harga ?? '0');
    }

    private function calculateSubmittedPphBase(Request $request, int $fallbackSubtotal): int
    {
        $keys = array_unique(array_merge(
            array_keys((array) $request->input('item_id', [])),
            array_keys((array) $request->input('barang_id', []))
        ));

        $itemIds = [];
        $rows = [];
        foreach ($keys as $key) {
            $itemVal = $request->input("item_id.$key") ?? $request->input("barang_id.$key");
            if (empty($itemVal)) {
                continue;
            }
            $qty = (float) ($request->input("qty.$key") ?? 0);
            $harga = $this->parseCurrencyInt($request->input("hrg.$key", 0));
            if ($qty > 0 && $harga > 0) {
                $idInt = (int) $itemVal;
                $itemIds[] = $idInt;
                $rows[] = ['id' => $idInt, 'total' => (int) round($qty * $harga)];
            }
        }

        if (empty($rows)) {
            return $fallbackSubtotal;
        }

        $taxMap = Item::whereIn('id', array_unique($itemIds))->pluck('jenis_pajak', 'id')->all();
        $pphSubtotal = 0;
        $hasPphItem = false;

        foreach ($rows as $row) {
            $jp = $taxMap[$row['id']] ?? null;
            if (in_array($jp, ['pph', 'ppn_pph'], true)) {
                $pphSubtotal += $row['total'];
                $hasPphItem = true;
            }
        }

        return $hasPphItem ? $pphSubtotal : $fallbackSubtotal;
    }

    private function convertToRoman($number)
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[$number] ?? '';
    }

    public function getUpdatedInvoiceNumber(Request $request)
    {
        $tanggal = $request->input('tanggal') ?: $request->input('date');
        $kategoriId = $request->input('kategori_invoice_id');

        if (!empty($kategoriId)) {
            $kat = KategoriInvoice::find($kategoriId);
            if ($kat && $kat->use_custom_format) {
                $newInvoice = $kat->generateNomorInvoice($tanggal);
                return response()->json([
                    'no_invoice' => $newInvoice,
                    'invoiceNumber' => $newInvoice,
                ]);
            }
        }

        $newInvoice = $this->generateNoInvoice($tanggal);

        return response()->json([
            'no_invoice' => $newInvoice,
            'invoiceNumber' => $newInvoice,
        ]);
    }

    public function storeInvoiceTokabe(Request $request)
    {
        $rules = [
            'pelanggan'             => ['required', 'string', 'max:255'],
            'jenis_identitas_pajak' => ['nullable', 'in:NPWP,NIK,Non-PKP'],
            'npwp'                  => ['nullable', 'string', 'max:50'],
            'tlp'                   => ['required', 'string', 'max:50'],
            'adm'         => ['required'],
            'order'       => ['required', 'string'],
            'tgl_jual'    => ['required', 'string'],
            'jam'         => ['required', 'string'],
            'tgl_selesai'  => ['required', 'string'],
            'layanan'      => ['required', 'in:Reguler,Express'],
            'biaya_express' => ['nullable'],
            'pengantaran'  => ['required', 'in:Ambil di Tempat,Dikirim'],
            'ongkir'       => ['nullable'],
            'alamat_pengiriman' => ['nullable', 'string', 'max:1000'],
            'jns_pem'      => ['required', 'string', 'max:50'],
            'is_padi_umkm' => ['nullable'],
        ];

        $messages = [
            'pelanggan.required'   => 'Nama pelanggan wajib diisi.',
            'tlp.required'         => 'Nomor telepon wajib diisi.',
            'adm.required'         => 'Nama admin wajib dipilih.',
            'order.required'       => 'Order dari wajib dipilih.',
            'tgl_jual.required'    => 'Tanggal penjualan wajib dipilih.',
            'jam.required'         => 'Jam penjualan wajib diisi.',
            'tgl_selesai.required' => 'Target penyelesaian wajib dipilih.',
            'layanan.required'     => 'Layanan wajib dipilih.',
            'layanan.in'           => 'Pilihan layanan tidak valid.',
            'pengantaran.required' => 'Pengantaran wajib dipilih.',
            'pengantaran.in'       => 'Pilihan pengantaran tidak valid.',
            'jns_pem.required'     => 'Jenis pembayaran wajib dipilih.',
        ];

        if (strtolower((string)$request->order) === 'sales') {
            $rules['sales'] = ['required', 'string', 'max:255'];
            $messages['sales.required'] = 'Nama sales wajib diisi jika order dari Sales.';
        }

        if ($request->filled('is_custom') || $request->filled('nomor_invoice_custom')) {
            $rules['nomor_invoice_custom'] = ['required', 'string', 'max:255'];
            $messages['nomor_invoice_custom.required'] = 'Nomor invoice custom wajib diisi.';
        }

        if ($request->has('item_id') && is_array($request->item_id)) {
            $resolvedItems = [];
            foreach ($request->item_id as $k => $val) {
                $rawVal = trim((string) $val);
                if ($rawVal !== '' && !is_numeric($rawVal)) {
                    $customName = trim(preg_replace('/^custom:/i', '', $rawVal));
                    if ($customName !== '') {
                        $itemObj = Item::firstOrCreate(
                            ['nama_item' => $customName],
                            ['jenis_pajak' => 'tanpa_pajak']
                        );
                        $resolvedItems[$k] = $itemObj->id;
                        continue;
                    }
                }
                $resolvedItems[$k] = $val;
            }
            $request->merge(['item_id' => $resolvedItems]);
        }

        if ($request->has('item_id')) {
            $rules['item_id'] = ['required', 'array', 'min:1'];
            $rules['item_id.*'] = ['required', 'integer', 'exists:items,id'];
            $rules['satuan'] = ['required', 'array', 'min:1'];
            $rules['satuan.*'] = ['required', 'string'];
            $rules['hrg'] = ['required', 'array', 'min:1'];
            $rules['hrg.*'] = ['required'];
            $rules['qty'] = ['required', 'array', 'min:1'];
            $rules['qty.*'] = ['required', 'numeric', 'min:1'];

            $messages['item_id.required'] = 'Minimal harus ada 1 item.';
            $messages['item_id.min'] = 'Minimal harus ada 1 item.';
            $messages['item_id.*.required'] = 'Pilihan item wajib dipilih.';
            $messages['item_id.*.exists'] = 'Item yang dipilih tidak valid.';
            $messages['satuan.*.required'] = 'Satuan item wajib dipilih.';
            $messages['hrg.*.required'] = 'Harga item wajib diisi.';
            $messages['qty.*.required'] = 'Quantity item wajib diisi.';
            $messages['qty.*.min'] = 'Quantity minimal 1.';

            if ($request->has('deskripsi_item')) {
                $rules['deskripsi_item'] = ['required', 'array', 'min:1'];
                $rules['deskripsi_item.*'] = ['required', 'string'];
                $messages['deskripsi_item.*.required'] = 'Deskripsi item wajib diisi.';
            }
        }

        $request->validate($rules, $messages);

        // Validasi tanggal logis: target penyelesaian tidak boleh sebelum tanggal penjualan
        try {
            $tglJualOnly = Carbon::parse(trim(explode(' ', (string) $request->tgl_jual)[0]))->startOfDay();
            $tglSelesaiOnly = Carbon::parse(trim(explode(' ', (string) $request->tgl_selesai)[0]))->startOfDay();
            if ($tglSelesaiOnly->lt($tglJualOnly)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tanggal target penyelesaian tidak boleh lebih awal dari tanggal penjualan.'
                ], 422);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format tanggal penjualan atau tanggal penyelesaian tidak valid.'
            ], 422);
        }

        if ($request->has('hrg') && is_array($request->hrg)) {
            foreach ($request->hrg as $idx => $hrgVal) {
                $cleanHrg = intval(preg_replace('/[^0-9]/', '', (string)$hrgVal));
                if ($cleanHrg <= 0) {
                    $rowNum = $idx + 1;
                    return response()->json([
                        'status' => 'error',
                        'message' => "Harga item baris #{$rowNum} wajib diisi dan lebih dari 0."
                    ], 422);
                }
            }
        }

        // --- 1. VALIDASI & FILTERING STOK MULTI-MATERIAL ---
        if (!empty($request->barang_id)) {
            foreach ($request->barang_id as $key => $value) {
                $barangObj = Barang::find($value);
                // Jika is_material_required == 1 (ON), berarti barang Non-Material (tidak pakai material)
                if ($barangObj && $barangObj->is_material_required == 1) {
                    continue;
                }

                // Jika is_material_required == 0 (OFF), barang memakai material -> cek stoknya
                if (isset($request->material_id[$key]) && is_array($request->material_id[$key])) {
                    foreach ($request->material_id[$key] as $matIndex => $matId) {
                        if (!empty($matId)) {
                            $material = Material::find($matId);
                            $qtyMat = $request->material_qty[$key][$matIndex] ?? 0;
                            
                            if ($material && $material->stok < $qtyMat) {
                                return response()->json([
                                    'status' => 'error', 
                                    'message' => "Stok material '{$material->jenis_material}' tidak mencukupi. Sisa: {$material->stok}"
                                ], 400);
                            }
                        }
                    }
                }
            }
        }
        // --- END VALIDASI ---

    $invoice = is_numeric($request->inv)
        ? Invoice::find($request->inv)
        : (Invoice::where('nama_invoice', $request->inv)->first() ?? Invoice::where('nama_invoice', 'LIKE', '%TKB%')->first() ?? Invoice::first());
    
    $kategoriInvoiceObj = null;
    if ($request->boolean('save_as_category') && $request->filled('new_category_name')) {
        $prefix = strtoupper(trim((string) ($request->input('inline_custom_prefix', 'INV'))));
        $formatNomor = trim((string) $request->input('inline_custom_format', '{PREFIX}/{YEAR}/{NUMBER}'));
        $padding = (int) ($request->input('inline_custom_padding', 3));
        $kategoriInvoiceObj = KategoriInvoice::create([
            'nama_kategori'     => trim($request->input('new_category_name')),
            'keterangan'        => 'Dibuat saat pembuatan invoice baru',
            'use_custom_format' => true,
            'prefix'            => $prefix,
            'format_nomor'      => $formatNomor,
            'padding_digit'     => $padding,
            'reset_periode'     => 'yearly',
            'template_settings' => [
                'judul_invoice'    => 'INVOICE',
                'subjudul_invoice' => '',
                'label_penerima'   => 'Kepada Yth.',
                'tampilkan_npwp'   => true,
                'tampilkan_termin' => true,
                'catatan_kaki'     => '',
            ],
            'is_active'         => true,
        ]);
    } elseif ($request->filled('kategori_invoice_id')) {
        $kategoriInvoiceObj = KategoriInvoice::find($request->input('kategori_invoice_id'));
    }

    // Penanganan nomor invoice: jika custom, gunakan nomor yang diinputkan user; jika kategori punya custom format, generate dari kategori
    if ($request->filled('nomor_invoice_custom')) {
        $nmr_inv = trim($request->input('nomor_invoice_custom'));
        // Cek duplikasi nomor invoice (termasuk yang soft-deleted)
        $isDuplicate = PenjualanTokabe::withTrashed()->where('nomor_invoice', $nmr_inv)->exists();
        if ($isDuplicate) {
            return response()->json([
                'status' => 'error',
                'message' => "Nomor invoice '{$nmr_inv}' sudah pernah digunakan. Silakan gunakan format nomor lain."
            ], 400);
        }
    } elseif ($kategoriInvoiceObj && $kategoriInvoiceObj->use_custom_format) {
        $nmr_inv = $kategoriInvoiceObj->generateNomorInvoice($request->tgl_jual);
    } else {
        $nmr_inv = $this->generateNoInvoice($request->tgl_jual);
    }

    $status = ($request->jns_pem == 'Cash Lunas' || $request->jns_pem == 'Transfer Lunas') ? 'Lunas' : 'Belum Lunas';
    $tgl = trim(explode(' ', $request->tgl_jual)[0]);
    $jam = trim($request->jam ?: date('H:i'));
    if (strlen($jam) === 5) {
        $jam .= ':00';
    }
    $tanggalPenjualan = $tgl . ' ' . $jam;
    $item = count($request->input('item_id', $request->input('barang_id', [])));

    // Hitung ulang subtotal dari baris item di server (mencegah selisih / manipulasi client)
    $tot_harga = $this->calculateSubmittedSubtotal($request);
    $dp = $this->parseCurrencyInt($request->dp ?? '0');

    $norek = $request->norek ?: 'TKB';

    // Logika Pengambilan PPN & PPH (mendukung tarif desimal seperti 1.1%, 2.5%, 11.5%)
    $ppnVal = null;
    $kodePpn = null;
    $pphVal = null;

    if ($request->has('ppn') || $request->has('pph')) {
        $rawPpn = $this->parsePercentFloat($request->input('ppn') ?? '0');
        if ($rawPpn > 100) {
            return response()->json(['status' => 'error', 'message' => 'Persentase PPN tidak boleh lebih dari 100%.'], 422);
        }
        if ($rawPpn > 0) {
            $ppnVal = $rawPpn;
            $kodePpn = $request->input('kode_ppn') ?? '01';
        }
        $rawPph = $this->parsePercentFloat($request->input('pph') ?? '0');
        if ($rawPph > 100) {
            return response()->json(['status' => 'error', 'message' => 'Persentase PPh tidak boleh lebih dari 100%.'], 422);
        }
        if ($rawPph > 0) {
            $pphVal = $rawPph;
        }
    } else {
        $jenisPotongan = $request->select_potongan ?? $request->input('select-potongan');
        $rawPotongan = $request->ptg ?? ($request->biaya_lain ?? $request->input('ptg'));
        $nilai_potongan = $this->parsePercentFloat($rawPotongan ?? '0');
        if ($nilai_potongan > 100) {
            return response()->json(['status' => 'error', 'message' => 'Persentase pajak tidak boleh lebih dari 100%.'], 422);
        }
        if ($jenisPotongan == 'PPN' && $nilai_potongan > 0) {
            $ppnVal = $nilai_potongan;
            $kodePpn = $request->input('kode_ppn') ?? '01';
        } else if ($jenisPotongan == 'PPH' && $nilai_potongan > 0) {
            $pphVal = $nilai_potongan;
        }
    }

    $layanan = $request->input('layanan', 'Reguler');
    if (!in_array($layanan, ['Reguler', 'Express'], true)) {
        $layanan = 'Reguler';
    }
    $biayaExpress = $layanan === 'Express'
        ? max(0, $this->parseCurrencyInt($request->has('biaya_express') ? $request->input('biaya_express') : '60000'))
        : 0;

    $pengantaran = $request->input('pengantaran', 'Ambil di Tempat');
    if (!in_array($pengantaran, ['Ambil di Tempat', 'Dikirim'], true)) {
        $pengantaran = 'Ambil di Tempat';
    }
    $ongkir = $pengantaran === 'Dikirim'
        ? max(0, $this->parseCurrencyInt($request->input('ongkir') ?? '0'))
        : 0;
    $alamatPengiriman = $pengantaran === 'Dikirim'
        ? (trim((string) $request->input('alamat_pengiriman')) ?: null)
        : null;

    $nominalPpn = $ppnVal ? (int) round($tot_harga * ($ppnVal / 100)) : 0;
    $pphBase = $pphVal ? $this->calculateSubmittedPphBase($request, $tot_harga) : 0;
    $nominalPph = $pphVal ? (int) round($pphBase * ($pphVal / 100)) : 0;
    $isWapuPpn = $ppnVal && in_array((string) $kodePpn, ['02', '03'], true);
    $ppnDitagihKas = $isWapuPpn ? 0 : $nominalPpn;
    $tot_pem = max(0, $tot_harga + $ppnDitagihKas - $nominalPph + $biayaExpress + $ongkir);

    if ($status !== 'Lunas' && $dp > $tot_pem) {
        return response()->json([
            'status' => 'error',
            'message' => 'Nominal DP (Rp ' . number_format($dp, 0, ',', '.') . ') tidak boleh melebihi total tagihan (Rp ' . number_format($tot_pem, 0, ',', '.') . ').'
        ], 422);
    }

    if ($status == 'Lunas') {
        $sisa_pem = 0;
    } else {
        $sisa_pem = max(0, $tot_pem - $dp);
    }

    $jenisIdentitasPajak = $request->input('jenis_identitas_pajak');
    if (!in_array($jenisIdentitasPajak, ['NPWP', 'NIK', 'Non-PKP'], true)) {
        $jenisIdentitasPajak = $request->filled('npwp') ? 'NPWP' : 'Non-PKP';
    }
    $npwpVal = ($jenisIdentitasPajak === 'Non-PKP')
        ? null
        : ($request->filled('npwp') ? trim((string) $request->input('npwp')) : null);

    // Bungkus pembuatan invoice + generate nomor + potong stok dalam transaksi DB agar atomik
    DB::transaction(function () use (
        $request, $invoice, $kategoriInvoiceObj, $nmr_inv, $tanggalPenjualan, $layanan,
        $biayaExpress, $pengantaran, $ongkir, $alamatPengiriman, $item, $dp, $norek,
        $tot_harga, $status, $ppnVal, $kodePpn, $pphVal, $tot_pem, $sisa_pem,
        $jenisIdentitasPajak, $npwpVal
    ) {
        if (!$request->filled('nomor_invoice_custom') && !($kategoriInvoiceObj && $kategoriInvoiceObj->use_custom_format)) {
            $nmr_inv = $this->generateNoInvoice($request->tgl_jual, true);
        }

        $existingPenjualan = PenjualanTokabe::where('nomor_invoice', $nmr_inv)
            ->where('customer', $request->pelanggan)
            ->lockForUpdate()
            ->first();

    if ($existingPenjualan) {
        // Update Data
        $existingPenjualan->tgl_penjualan = $tanggalPenjualan;
        $existingPenjualan->perusahaan = $request->perusahaan;
        $existingPenjualan->no_telepon = $request->tlp;
        $existingPenjualan->admin = $request->adm;
        $existingPenjualan->order_by = $request->order;
        $existingPenjualan->nama_sales = $request->sales;
        $existingPenjualan->tgl_selesai = $request->tgl_selesai;
        $existingPenjualan->layanan = $layanan;
        $existingPenjualan->biaya_express = $biayaExpress;
        $existingPenjualan->pengantaran = $pengantaran;
        $existingPenjualan->ongkir = $ongkir;
        $existingPenjualan->alamat_pengiriman = $alamatPengiriman;
        $existingPenjualan->jumlah_item = $item;
        $existingPenjualan->dp = $dp;
        $existingPenjualan->jenis_pembayaran = $request->jns_pem;
        $existingPenjualan->no_rek = $norek;
        $existingPenjualan->total_harga = $tot_harga;
        $existingPenjualan->status = $status;
        
        $existingPenjualan->ppn = $ppnVal;
        $existingPenjualan->kode_ppn = $kodePpn;
        $existingPenjualan->pph = $pphVal;
        $existingPenjualan->no_bukti_potong_pph = $pphVal ? (trim((string) $request->input('no_bukti_potong_pph', '')) ?: null) : null;
        $existingPenjualan->diskon = null;
        $existingPenjualan->potongan = null;

        $existingPenjualan->total_pembayaran = $tot_pem;
        $existingPenjualan->sisa_pembayaran = $sisa_pem;
        $existingPenjualan->jenis_identitas_pajak = $jenisIdentitasPajak;
        $existingPenjualan->npwp = $npwpVal;
        $existingPenjualan->no_faktur_pajak = null;
        $existingPenjualan->faktur_pajak_status = 'Belum Diisi';
        $existingPenjualan->approval = 'Lock';
        $existingPenjualan->approved_at = null;
        if ($request->filled('is_custom')) {
            $existingPenjualan->is_custom = 1;
        }
        if ($kategoriInvoiceObj) {
            $existingPenjualan->kategori_invoice_id = $kategoriInvoiceObj->id;
        }
        $existingPenjualan->is_padi_umkm = 0;
        $existingPenjualan->save();

        foreach ($request->input('barang_id', []) as $key => $value) {
            $barang = Barang::find($value);
            if ($barang != null) {
                $existingPenjualanBarang = PenjualanJasaTokabe::where('penjualan_id', $existingPenjualan->id)
                    ->where('barang_id', $barang->id)
                    ->first();

                if ($barang && $barang->is_material_required == 1) {
                    $matIds = [];
                    $matQtys = [];
                    $matPanjangs = [];
                    $matLebars = [];
                } else {
                    $matIds = $request->material_id[$key] ?? [];
                    $matQtys = $request->material_qty[$key] ?? [];
                    $matPanjangs = $request->material_panjang[$key] ?? [];
                    $matLebars = $request->material_lebar[$key] ?? [];
                }

                $data_brg = [
                    'deskripsi_item' => $request->deskripsi_item[$key] ?? '',
                    'qty' => $request->qty[$key] ?? 0,
                    'satuan' => !empty($request->satuan[$key]) ? $request->satuan[$key] : 'Pcs',
                    'harga' => intval(preg_replace('/[^0-9]/', '', $request->hrg[$key] ?? '0')),
                    'jumlah_harga' => intval(preg_replace('/[^0-9]/', '', $request->jlh_hrg[$key] ?? '0')),
                    'material_id' => !empty($matIds) ? json_encode(array_values($matIds)) : null,
                    'material_qty' => !empty($matQtys) ? json_encode(array_values($matQtys)) : null,
                    'material_panjang' => !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null,
                    'material_lebar' => !empty($matLebars) ? json_encode(array_values($matLebars)) : null,
                ];

                if ($existingPenjualanBarang) {
                    $existingPenjualanBarang->update($data_brg);
                } else {
                    $data_brg['barang_id'] = $barang->id;
                    $data_brg['penjualan_id'] = $existingPenjualan->id;
                    PenjualanJasaTokabe::create($data_brg);
                }

                if (!$existingPenjualanBarang) {
                    $barang->decrement('stok', $request->qty[$key] ?? 0);
                    if (!empty($matIds)) {
                        foreach (array_values($matIds) as $mIndex => $mId) {
                            $material = Material::find($mId);
                            $mQty = array_values($matQtys)[$mIndex] ?? 0;
                            if ($material && $mQty > 0) $material->decrement('stok', $mQty);
                        }
                    }
                }
            }
        }
        $this->saveCatalogInvoiceItems($request, $existingPenjualan);
    } else {
        // Create Baru
        $penjualan = new PenjualanTokabe();
        $penjualan->invoice = $invoice ? $invoice->id : 5;
        $penjualan->nomor_invoice = $nmr_inv;
        $penjualan->tgl_penjualan = $tanggalPenjualan;
        $penjualan->customer = $request->pelanggan;
        $penjualan->perusahaan = $request->perusahaan;
        $penjualan->no_telepon = $request->tlp;
        $penjualan->admin = $request->adm ?: (Auth::id() ?: 1);
        $penjualan->order_by = $request->order ?: 'Langsung';
        $penjualan->nama_sales = $request->sales ?: '-';
        $penjualan->tgl_selesai = $request->tgl_selesai;
        $penjualan->layanan = $layanan;
        $penjualan->biaya_express = $biayaExpress;
        $penjualan->pengantaran = $pengantaran;
        $penjualan->ongkir = $ongkir;
        $penjualan->alamat_pengiriman = $alamatPengiriman;
        $penjualan->jumlah_item = $item;
        $penjualan->dp = $dp;
        $penjualan->jenis_pembayaran = $request->jns_pem;
        $penjualan->no_rek = $norek;
        $penjualan->total_harga = $tot_harga;
        $penjualan->status = $status;

        $penjualan->ppn = $ppnVal;
        $penjualan->kode_ppn = $kodePpn;
        $penjualan->pph = $pphVal;
        $penjualan->no_bukti_potong_pph = $pphVal ? (trim((string) $request->input('no_bukti_potong_pph', '')) ?: null) : null;
        $penjualan->diskon = null;
        $penjualan->potongan = null;

        $penjualan->total_pembayaran = $tot_pem;
        $penjualan->sisa_pembayaran = $sisa_pem;
        $penjualan->jenis_identitas_pajak = $jenisIdentitasPajak;
        $penjualan->npwp = $npwpVal;
        $penjualan->no_faktur_pajak = null;
        $penjualan->faktur_pajak_status = 'Belum Diisi';
        $penjualan->approval = 'Lock';
        $penjualan->approved_at = null;
        $penjualan->is_custom = $request->filled('is_custom') ? 1 : 0;
        if ($kategoriInvoiceObj) {
            $penjualan->kategori_invoice_id = $kategoriInvoiceObj->id;
        }
        $penjualan->is_padi_umkm = 0;
        $penjualan->save();

        foreach ($request->input('barang_id', []) as $key => $value) {
            $barang = Barang::find($value);
            if ($barang != null) {
                if ($barang && $barang->is_material_required == 1) {
                    $matIds = [];
                    $matQtys = [];
                    $matPanjangs = [];
                    $matLebars = [];
                } else {
                    $matIds = $request->material_id[$key] ?? [];
                    $matQtys = $request->material_qty[$key] ?? [];
                    $matPanjangs = $request->material_panjang[$key] ?? [];
                    $matLebars = $request->material_lebar[$key] ?? [];
                }
                
                $penjualan_brg = [
                    'barang_id' => $barang->id,
                    'penjualan_id' => $penjualan->id,
                    'deskripsi_item' => $request->deskripsi_item[$key] ?? '',
                    'qty' => $request->qty[$key] ?? 0,
                    'satuan' => !empty($request->satuan[$key]) ? $request->satuan[$key] : 'Pcs',
                    'harga' => intval(preg_replace('/[^0-9]/', '', $request->hrg[$key] ?? '0')),
                    'jumlah_harga' => intval(preg_replace('/[^0-9]/', '', $request->jlh_hrg[$key] ?? '0')),
                    'material_id' => !empty($matIds) ? json_encode(array_values($matIds)) : null,
                    'material_qty' => !empty($matQtys) ? json_encode(array_values($matQtys)) : null,
                    'material_panjang' => !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null,
                    'material_lebar' => !empty($matLebars) ? json_encode(array_values($matLebars)) : null,
                ];
                PenjualanJasaTokabe::create($penjualan_brg);
                $barang->decrement('stok', $request->qty[$key] ?? 0);
                if (!empty($matIds)) {
                    foreach (array_values($matIds) as $mIndex => $mId) {
                        $material = Material::find($mId);
                        $mQty = array_values($matQtys)[$mIndex] ?? 0;
                        if ($material && $mQty > 0) {
                            $material->decrement('stok', $mQty);
                        }
                    }
                }
            }
        }
        $this->saveCatalogInvoiceItems($request, $penjualan);
    }
    });

    $this->clearTokabeCaches($tanggalPenjualan);
    return response()->json(['status' => 'success', 'message' => 'Data Sudah Berhasil Disimpan']);
}

    private function clearTokabeCaches($invoiceDate = null): void
    {
        $now = Carbon::now();
        $y = $now->year;
        $m = $now->month;
        Cache::forget("tkb_invoice_card_stats_{$y}_{$m}");
        Cache::forget("tkb_custom_invoice_card_stats_{$y}_{$m}");
        Cache::forget("tkb_dashboard_pembelian_barang_{$y}_{$m}");

        if ($invoiceDate) {
            try {
                $d = Carbon::parse($invoiceDate);
                $dy = $d->year;
                $dm = $d->month;
                Cache::forget("tkb_invoice_card_stats_{$dy}_{$dm}");
                Cache::forget("tkb_custom_invoice_card_stats_{$dy}_{$dm}");
                Cache::forget("tkb_dashboard_pembelian_barang_{$dy}_{$dm}");
            } catch (\Exception $e) {
                // ignore invalid date parse
            }
        }
    }

    private function saveCatalogInvoiceItems(Request $request, PenjualanTokabe $penjualan): void
    {
        PenjualanJasaTokabe::where('penjualan_id', $penjualan->id)
            ->whereNotNull('item_id')
            ->delete();

        foreach ($request->input('item_id', []) as $key => $itemId) {
            $catalogItem = Item::findOrFail($itemId);

            PenjualanJasaTokabe::create([
                'barang_id' => null,
                'item_id' => $catalogItem->id,
                'penjualan_id' => $penjualan->id,
                'deskripsi_item' => $request->input("deskripsi_item.$key", ''),
                'qty' => $request->input("qty.$key", 0),
                'satuan' => $request->input("satuan.$key") ?: 'Pcs',
                'harga' => intval(preg_replace('/[^0-9]/', '', $request->input("hrg.$key", '0'))),
                'jumlah_harga' => intval(preg_replace('/[^0-9]/', '', $request->input("jlh_hrg.$key", '0'))),
            ]);
        }
    }

    public function delete($id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menghapus invoice.');
            return redirect()->back();
        }

        $invoice = PenjualanTokabe::findOrFail($id);
        $isCustom = ($invoice->is_custom == 1);
        $nomorInvoice = $invoice->nomor_invoice;

        // 1. Kembalikan stok barang & material jika invoice belum pernah dibatalkan
        if ($invoice->status !== 'Batal') {
            $penjBarang = PenjualanJasaTokabe::where('penjualan_id', $invoice->id)->get();
            foreach ($penjBarang as $item) {
                if ($item->barang_id) {
                    $barangObj = Barang::find($item->barang_id);
                    if ($barangObj) {
                        $barangObj->stok += $item->qty;
                        $barangObj->save();
                    }
                }
                if (!empty($item->material_id) && !empty($item->material_qty)) {
                    $mIds = json_decode($item->material_id, true) ?: [];
                    $mQtys = json_decode($item->material_qty, true) ?: [];
                    foreach ($mIds as $mIdx => $mId) {
                        $matObj = Material::find($mId);
                        $qtyToRestore = $mQtys[$mIdx] ?? 0;
                        if ($matObj && $qtyToRestore > 0) {
                            $matObj->increment('stok', $qtyToRestore);
                        }
                    }
                }
            }
        }

        // 2. Hapus line items terkait
        PenjualanJasaTokabe::where('penjualan_id', $invoice->id)->delete();

        // 3. Hapus SPK jika ada yang terhubung dengan nomor invoice ini
        DB::table('spk')->where('nomor_invoice', $nomorInvoice)->delete();

        // 4. Hapus header invoice
        $invoice->delete();

        // 5. Bersihkan cache statistik & laporan
        $this->clearTokabeCaches($invoice->tgl_penjualan);

        Alert::success('Berhasil Dihapus', "Invoice #{$nomorInvoice} berhasil dihapus dari sistem.");

        if ($isCustom) {
            return redirect()->route('list_invoice_tokabe_custom')->with('success', "Invoice #{$nomorInvoice} berhasil dihapus.");
        }
        return redirect()->route('list_invoice_tokabe')->with('success', "Invoice #{$nomorInvoice} berhasil dihapus.");
    }

    public function editInvoice($id)
    {
        $inv = PenjualanTokabe::find($id);
        if (!$inv) {
            Alert::error('Error', 'Data invoice tidak ditemukan.');
            return redirect()->route('list_invoice_tokabe');
        }
        if ($inv->status === 'Batal') {
            Alert::error('Tidak Dapat Diedit', 'Invoice yang sudah dibatalkan tidak dapat diedit kembali.');
            return $inv->is_custom == 1
                ? redirect()->route('list_invoice_tokabe_custom')
                : redirect()->route('list_invoice_tokabe');
        }
        $invoice = Invoice::find($inv->invoice) ?? Invoice::first();
        $admin_now = User::find($inv->admin) ?? Auth::user();
        $admin = User::whereIn('role', ['Admin', 'Pemilik'])
            ->where(function ($q) use ($inv) {
                $q->where(function ($sub) {
                    $sub->where('status', 'Aktif')->where('is_invoice_signer', true);
                });
                if (!empty($inv->admin)) {
                    $q->orWhere('id', $inv->admin);
                }
            })
            ->get();
        $order = Order::all();
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $jenisBarang = Barang::with('kategori_item')->where('is_active', 1)->get();
        $items = Item::orderBy('id')->get();
        if ($items->isEmpty()) {
            $defaultItems = [
                ['nama_item' => 'Barang', 'jenis_pajak' => 'ppn'],
                ['nama_item' => 'Barang dan Jasa', 'jenis_pajak' => 'ppn_pph'],
                ['nama_item' => 'Jasa', 'jenis_pajak' => 'pph'],
                ['nama_item' => 'Jasa Periklanan', 'jenis_pajak' => 'ppn_pph'],
            ];
            foreach ($defaultItems as $row) {
                Item::firstOrCreate(
                    ['nama_item' => $row['nama_item']],
                    ['jenis_pajak' => $row['jenis_pajak']]
                );
            }
            $items = Item::orderBy('id')->get();
        }
        $jam = (!empty($inv->tgl_penjualan) && strlen($inv->tgl_penjualan) >= 16) ? substr($inv->tgl_penjualan, 11, 5) : date('H:i');
        $nomor_unik = $inv->nomor_invoice;
        $perusahaan = $inv->perusahaan;
        $nama_adm = $admin_now->nama;
        $sales = $inv->nama_sales;
        
        if (!$perusahaan) {
            $perusahaan  = '-';
        }
        if (!$sales) {
            $sales = '-';
        }
        
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
            
            // Jembatan ALIAS: Kita mengalihkan variabel `harga` menjadi `hargaBarang`.
            // Hal ini memastikan Form Edit yang menggunakan {{$jual->hargaBarang}} tetap dapat terisi nilainya
            // meskipun di database Tokabe nama kolom sebenarnya adalah `harga`.
            $item->hargaBarang = $item->harga;
        }

        try {
            $rekenings = Rekening::orderBy('id')->get();
        } catch (\Throwable $e) {
            $rekenings = collect();
        }
        try {
            $kategoriInvoices = KategoriInvoice::where('is_active', true)->orderBy('nama_kategori')->get();
        } catch (\Throwable $e) {
            $kategoriInvoices = collect();
        }
        $isOwner = Auth::check() && Auth::user()->isOwner();
        $isAdmin = Auth::check() && Auth::user()->isAdmin();
        $isLocked = ($inv->approval !== 'Unlock') && !$isOwner;
        $latestApprovalRequest = $inv->latestApprovalRequest;

        // Material untuk form edit
        return view('pages.invoices.tokabe.edit-invoicesTokabe', compact('inv', 'jam', 'nomor_unik', 'perusahaan', 'admin', 'order', 'sales', 'jenisBarang', 'items', 'nama_adm', 'barang', 'invoice', 'penjualan_barang', 'rekenings', 'kategoriInvoices', 'isLocked', 'isOwner', 'isAdmin', 'latestApprovalRequest'));
    }

    public function updateInvoice(Request $request, $id)
    {
        $penjualan = PenjualanTokabe::findOrFail($id);
        $listPage = (int) $request->input('list_page', 0);
        $listPageParams = $listPage > 1 ? ['list_page' => $listPage] : [];

        if ($penjualan->status === 'Batal') {
            Alert::error('Tidak Dapat Diedit', 'Invoice yang sudah dibatalkan tidak dapat diedit kembali.');
            if ($penjualan->is_custom == 1) {
                return redirect()->route('list_invoice_tokabe_custom', $listPageParams);
            }
            return redirect()->route('list_invoice_tokabe', $listPageParams);
        }

        if (Auth::check() && Auth::user()->role === 'Admin' && $penjualan->approval !== 'Unlock') {
            Alert::error('Akses Ditolak', 'Invoice berstatus Terkunci. Silakan ajukan permintaan Unlock/Edit melalui WhatsApp terlebih dahulu.');
            if ($penjualan->is_custom == 1) {
                return redirect()->route('list_invoice_tokabe_custom', $listPageParams);
            }
            return redirect()->route('list_invoice_tokabe', $listPageParams);
        }

        if ($request->has('item_id') && is_array($request->item_id)) {
            $resolvedItems = [];
            foreach ($request->item_id as $k => $val) {
                $rawVal = trim((string) $val);
                if ($rawVal !== '' && !is_numeric($rawVal)) {
                    $customName = trim(preg_replace('/^custom:/i', '', $rawVal));
                    if ($customName !== '') {
                        $itemObj = Item::firstOrCreate(
                            ['nama_item' => $customName],
                            ['jenis_pajak' => 'tanpa_pajak']
                        );
                        $resolvedItems[$k] = $itemObj->id;
                        continue;
                    }
                }
                $resolvedItems[$k] = $val;
            }
            $request->merge(['item_id' => $resolvedItems]);
        }

        // 1. VALIDASI INPUT TERLEBIH DAHULU (Penting agar data tidak hilang!)
        $request->validate([
            'item_id.*' => ['nullable', 'integer', 'exists:items,id'],
            'jenis_identitas_pajak' => ['nullable', 'in:NPWP,NIK,Non-PKP'],
            'npwp' => ['nullable', 'string', 'max:50'],
            'no_faktur_pajak' => ['nullable', 'string', 'max:50'],
            'layanan' => ['required', 'in:Reguler,Express'],
            'biaya_express' => ['nullable'],
            'pengantaran' => ['required', 'in:Ambil di Tempat,Dikirim'],
            'ongkir' => ['nullable'],
            'alamat_pengiriman' => ['nullable', 'string', 'max:1000'],
            'is_padi_umkm' => ['nullable'],
            'kategori_invoice_id' => ['nullable', 'integer', 'exists:kategori_invoice,id'],
        ]);
        $selectedItems = $request->input('item_id', []) + $request->input('barang_id', []);
        if (!empty($selectedItems)) {
            foreach ($selectedItems as $key => $value) {
                // Mengambil nilai string harga, jika kosong kita set menjadi string kosong ''
                $hrg = $request->hrg[$key] ?? '';
                // Validasi basic: barang, qty, satuan, dan harga harus ada.
                if (empty($value) || empty($request->qty[$key]) || empty($request->satuan[$key]) || $hrg === '') {
                    Alert::error('Error', 'Harap lengkapi semua kolom wajib pada item (Barang, Qty, Satuan, Harga).');
                    return redirect()->back()->withInput();
                }
            }
        }
        
        $nmr_inv = trim((string) ($request->kode . $request->kodeUnik));
        if ($nmr_inv !== '' && $nmr_inv !== $penjualan->nomor_invoice) {
            $isDuplicateInv = PenjualanTokabe::withTrashed()
                ->where('nomor_invoice', $nmr_inv)
                ->where('id', '!=', $penjualan->id)
                ->exists();
            if ($isDuplicateInv) {
                Alert::error('Nomor Invoice Ganda', "Nomor invoice '{$nmr_inv}' sudah digunakan oleh invoice lain.");
                return redirect()->back()->withInput();
            }
        }

        $status = ($request->jns_pem == 'Cash Lunas' || $request->jns_pem == 'Transfer Lunas') ? 'Lunas' : 'Belum Lunas';
        $tgl = !empty($request->tgl_jual) ? trim(explode(' ', $request->tgl_jual)[0]) : substr($penjualan->tgl_penjualan, 0, 10);
        $jam = trim($request->jam ?: (substr($penjualan->tgl_penjualan, 11, 5) ?: date('H:i')));
        if (strlen($jam) === 5) {
            $jam .= ':00';
        }
        $tanggalPenjualan = $tgl . ' ' . $jam;

        if (!empty($request->tgl_selesai)) {
            try {
                $tglJualCheck = Carbon::parse($tgl)->startOfDay();
                $tglSelesaiCheck = Carbon::parse(trim(explode(' ', (string) $request->tgl_selesai)[0]))->startOfDay();
                if ($tglSelesaiCheck->lt($tglJualCheck)) {
                    Alert::error('Tanggal Tidak Valid', 'Tanggal target penyelesaian tidak boleh lebih awal dari tanggal penjualan.');
                    return redirect()->back()->withInput();
                }
            } catch (\Throwable $e) {
                Alert::error('Tanggal Tidak Valid', 'Format tanggal tidak valid.');
                return redirect()->back()->withInput();
            }
        }

        $item = count($selectedItems);

        // Hitung ulang subtotal dari baris item di server agar konsisten & bebas manipulasi
        $tot_harga = $this->calculateSubmittedSubtotal($request);
        $dp = $this->parseCurrencyInt($request->dp ?? '0');

        if(!$request->norek){
            $norek = 'TKB';
        } else {
            $norek = $request->norek;
        }

        // Logika Pengambilan PPN & PPH (mendukung tarif desimal seperti 1.1%, 2.5%, 11.5%)
        $ppnVal = null;
        $kodePpn = null;
        $pphVal = null;

        if ($request->has('ppn') || $request->has('pph')) {
            $rawPpn = $this->parsePercentFloat($request->input('ppn') ?? '0');
            if ($rawPpn > 100) {
                Alert::error('Pajak Tidak Valid', 'Persentase PPN tidak boleh lebih dari 100%.');
                return redirect()->back()->withInput();
            }
            if ($rawPpn > 0) {
                $ppnVal = $rawPpn;
                $kodePpn = $request->input('kode_ppn') ?? '01';
            }
            $rawPph = $this->parsePercentFloat($request->input('pph') ?? '0');
            if ($rawPph > 100) {
                Alert::error('Pajak Tidak Valid', 'Persentase PPh tidak boleh lebih dari 100%.');
                return redirect()->back()->withInput();
            }
            if ($rawPph > 0) {
                $pphVal = $rawPph;
            }
        } else {
            $jenisPotongan = $request->select_potongan ?? $request->input('select-potongan');
            $rawPotongan = $request->biaya_lain ?? ($request->ptg ?? $request->input('biaya_lain'));
            $nilai_potongan = $this->parsePercentFloat($rawPotongan ?? '0');
            if ($nilai_potongan > 100) {
                Alert::error('Pajak Tidak Valid', 'Persentase pajak tidak boleh lebih dari 100%.');
                return redirect()->back()->withInput();
            }
            if ($jenisPotongan == 'PPN' && $nilai_potongan > 0) {
                $ppnVal = $nilai_potongan;
                $kodePpn = $request->input('kode_ppn') ?? '01';
            } else if ($jenisPotongan == 'PPH' && $nilai_potongan > 0) {
                $pphVal = $nilai_potongan;
            }
        }

        $layanan = $request->input('layanan', $penjualan->layanan ?: 'Reguler');
        if (!in_array($layanan, ['Reguler', 'Express'], true)) {
            $layanan = 'Reguler';
        }
        $biayaExpress = $layanan === 'Express'
            ? max(0, $this->parseCurrencyInt($request->has('biaya_express') ? $request->input('biaya_express') : ($penjualan->biaya_express ?? '60000')))
            : 0;

        $pengantaran = $request->input('pengantaran', $penjualan->pengantaran ?: 'Ambil di Tempat');
        if (!in_array($pengantaran, ['Ambil di Tempat', 'Dikirim'], true)) {
            $pengantaran = 'Ambil di Tempat';
        }
        $ongkir = $pengantaran === 'Dikirim'
            ? max(0, $this->parseCurrencyInt($request->input('ongkir') ?? '0'))
            : 0;
        $alamatPengiriman = $pengantaran === 'Dikirim'
            ? (trim((string) $request->input('alamat_pengiriman')) ?: null)
            : null;

        $nominalPpn = $ppnVal ? (int) round($tot_harga * ($ppnVal / 100)) : 0;
        $pphBase = $pphVal ? $this->calculateSubmittedPphBase($request, $tot_harga) : 0;
        $nominalPph = $pphVal ? (int) round($pphBase * ($pphVal / 100)) : 0;
        $isWapuPpn = $ppnVal && in_array((string) $kodePpn, ['02', '03'], true);
        $ppnDitagihKas = $isWapuPpn ? 0 : $nominalPpn;
        $tot_pem = max(0, $tot_harga + $ppnDitagihKas - $nominalPph + $biayaExpress + $ongkir);

        if ($status !== 'Lunas' && $dp > $tot_pem) {
            Alert::error('DP Melebihi Tagihan', 'Nominal DP (Rp ' . number_format($dp, 0, ',', '.') . ') tidak boleh melebihi total tagihan (Rp ' . number_format($tot_pem, 0, ',', '.') . ').');
            return redirect()->back()->withInput();
        }

        if ($status == 'Lunas') {
            $sisa_pem = 0;
        } else {
            $sisa_pem = max(0, $tot_pem - $dp);
        }

        $oldTglPenjualan = $penjualan->tgl_penjualan;

        // 2-4. JALANKAN RESTORE STOK, UPDATE HEADER, DAN INSERT ITEM BARU SECARA ATOMIK
        DB::transaction(function () use (
            $request, $id, $nmr_inv, $tanggalPenjualan, $layanan, $biayaExpress,
            $pengantaran, $ongkir, $alamatPengiriman, $item, $dp, $norek,
            $tot_harga, $status, $ppnVal, $kodePpn, $pphVal, $tot_pem, $sisa_pem
        ) {
            $penjualan = PenjualanTokabe::lockForUpdate()->findOrFail($id);

            // 2. KEMBALIKAN (RESTORE) STOK BARANG SEBELUMNYA (HANYA JIKA BELUM BATAL)
            $pjBarang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();

            if ($penjualan->status !== 'Batal') {
                foreach ($pjBarang as $barang) {
                    $barangObj = Barang::find($barang->barang_id);
                    if ($barangObj) {
                        $barangObj->stok += $barang->qty;
                        $barangObj->save();
                    }
                    if (!empty($barang->material_id) && !empty($barang->material_qty)) {
                        $mIds = json_decode($barang->material_id, true) ?: [];
                        $mQtys = json_decode($barang->material_qty, true) ?: [];
                        foreach ($mIds as $mIdx => $mId) {
                            $matObj = Material::find($mId);
                            $qtyToRestore = $mQtys[$mIdx] ?? 0;
                            if ($matObj && $qtyToRestore > 0) {
                                $matObj->increment('stok', $qtyToRestore);
                            }
                        }
                    }
                }
            }

            // HAPUS ITEM LAMA (Aman di dalam transaksi)
            $penjualan->penjualanBarang()->delete();

            // 3. SIMPAN PENJUALAN
            $penjualan->invoice = $request->input('inv', $penjualan->invoice ?? 5);
            $penjualan->nomor_invoice = !empty($nmr_inv) ? $nmr_inv : $penjualan->nomor_invoice;
            $penjualan->tgl_penjualan = (!empty($request->tgl_jual) || !empty($request->jam)) ? $tanggalPenjualan : $penjualan->tgl_penjualan;
            $penjualan->customer = $request->input('pelanggan', $penjualan->customer);
            $penjualan->perusahaan = $request->input('perusahaan', $penjualan->perusahaan);
            $penjualan->no_telepon = $request->input('tlp', $penjualan->no_telepon);
            $penjualan->admin = $request->input('adm', $penjualan->admin);
            $penjualan->order_by = $request->input('order', $penjualan->order_by);
            $penjualan->nama_sales = $request->input('sales', $penjualan->nama_sales);
            $penjualan->tgl_selesai = $request->input('tgl_selesai', $penjualan->tgl_selesai);
            $penjualan->layanan = $layanan;
            $penjualan->biaya_express = $biayaExpress;
            $penjualan->pengantaran = $pengantaran;
            $penjualan->ongkir = $ongkir;
            $penjualan->alamat_pengiriman = $alamatPengiriman;
            $penjualan->jumlah_item = $item > 0 ? $item : $penjualan->jumlah_item;
            $penjualan->dp = $dp;
            $penjualan->jenis_pembayaran = $request->input('jns_pem', $penjualan->jenis_pembayaran);
            $penjualan->no_rek = $norek;
            $penjualan->total_harga = $tot_harga > 0 ? $tot_harga : $penjualan->total_harga;
            $penjualan->status = !empty($request->jns_pem) ? $status : $penjualan->status;

            $penjualan->ppn = $ppnVal;
            $penjualan->kode_ppn = $kodePpn;
            $penjualan->pph = $pphVal;
        $penjualan->no_bukti_potong_pph = $pphVal ? (trim((string) $request->input('no_bukti_potong_pph', '')) ?: null) : null;
            $penjualan->diskon = null;
            $penjualan->potongan = null;

            $penjualan->total_pembayaran = $tot_pem > 0 ? $tot_pem : $penjualan->total_pembayaran;
            $penjualan->sisa_pembayaran = $sisa_pem;
            if ($request->has('jenis_identitas_pajak')) {
                $jenisIdentitasPajak = $request->input('jenis_identitas_pajak');
                if (!in_array($jenisIdentitasPajak, ['NPWP', 'NIK', 'Non-PKP'], true)) {
                    $jenisIdentitasPajak = $request->filled('npwp') ? 'NPWP' : 'Non-PKP';
                }
                $penjualan->jenis_identitas_pajak = $jenisIdentitasPajak;
                $penjualan->npwp = ($jenisIdentitasPajak === 'Non-PKP')
                    ? null
                    : ($request->filled('npwp') ? trim((string) $request->input('npwp')) : null);
            } else {
                $penjualan->npwp = $request->filled('npwp') ? trim($request->input('npwp')) : $penjualan->npwp;
            }
            if ($request->has('kategori_invoice_id')) {
                $penjualan->kategori_invoice_id = $request->input('kategori_invoice_id') ?: null;
            }
            $penjualan->is_padi_umkm = 0;

            $fakturInput = trim((string)$request->input('no_faktur_pajak'));
            if ($fakturInput !== '') {
                $penjualan->no_faktur_pajak = $fakturInput;
                $penjualan->faktur_pajak_status = 'Lengkap';
            } else {
                $penjualan->no_faktur_pajak = null;
                $penjualan->faktur_pajak_status = 'Belum Diisi';
            }
            $penjualan->approval = 'Lock'; // Otomatis terkunci kembali secara permanen
            $penjualan->approved_at = null;
            $penjualan->save();

            // 4. TAMBAHKAN ITEM BARU & POTONG STOK
            if (!empty($request->barang_id)) {
                foreach ($request->barang_id as $key => $value) {
                    $hrgClean = $this->parseCurrencyInt($request->hrg[$key] ?? 0);
                    $qtyVal = (float) ($request->qty[$key] ?? 0);

                    $barang = Barang::find($value);
                    if ($barang && $barang->is_material_required == 1) {
                        $matIds = [];
                        $matQtys = [];
                        $matPanjangs = [];
                        $matLebars = [];
                    } else {
                        $matIds = $request->material_id[$key] ?? [];
                        $matQtys = $request->material_qty[$key] ?? [];
                        $matPanjangs = $request->material_panjang[$key] ?? [];
                        $matLebars = $request->material_lebar[$key] ?? [];
                    }

                    $itemData = new PenjualanJasaTokabe();
                    $itemData->barang_id = $value;
                    $itemData->penjualan_id = $penjualan->id;
                    $itemData->deskripsi_item = $request->deskripsi_item[$key] ?? null;
                    $itemData->qty = $qtyVal;
                    $itemData->satuan = $request->satuan[$key];
                    $itemData->harga = $hrgClean;
                    $itemData->jumlah_harga = (int) round($qtyVal * $hrgClean);
                    $itemData->material_id = !empty($matIds) ? json_encode(array_values($matIds)) : null;
                    $itemData->material_qty = !empty($matQtys) ? json_encode(array_values($matQtys)) : null;
                    $itemData->material_panjang = !empty($matPanjangs) ? json_encode(array_values($matPanjangs)) : null;
                    $itemData->material_lebar = !empty($matLebars) ? json_encode(array_values($matLebars)) : null;

                    $itemData->save();

                    // Potong Stok Barang Biasa
                    $barang = Barang::find($itemData->barang_id);
                    if ($barang) {
                        $barang->stok -= $itemData->qty;
                        $barang->save();
                    }

                    if (!empty($matIds)) {
                        foreach (array_values($matIds) as $mIndex => $mId) {
                            $material = Material::find($mId);
                            $mQty = array_values($matQtys)[$mIndex] ?? 0;
                            if ($material && $mQty > 0) {
                                $material->decrement('stok', $mQty);
                            }
                        }
                    }
                }
            }

            foreach ($request->input('item_id', []) as $key => $value) {
                $catalogItem = Item::findOrFail($value);
                $hrgClean = $this->parseCurrencyInt($request->input("hrg.$key", '0'));
                $qtyVal = (float) $request->input("qty.$key", 0);

                $itemData = new PenjualanJasaTokabe();
                $itemData->item_id = $catalogItem->id;
                $itemData->barang_id = null;
                $itemData->penjualan_id = $penjualan->id;
                $itemData->deskripsi_item = $request->input("deskripsi_item.$key");
                $itemData->qty = $qtyVal;
                $itemData->satuan = $request->input("satuan.$key");
                $itemData->harga = $hrgClean;
                $itemData->jumlah_harga = (int) round($qtyVal * $hrgClean);
                $itemData->save();
            }
        });

        $penjualan->refresh();
        $this->clearTokabeCaches($oldTglPenjualan);
        $this->clearTokabeCaches($penjualan->tgl_penjualan);
        
        Alert::success('Data Invoice Berhasil diUpdate');
        if ($penjualan->is_custom == 1) {
            return redirect()->route('list_invoice_tokabe_custom', $listPageParams);
        }
        return redirect()->route('list_invoice_tokabe', $listPageParams);
    }
    
    public function ubahStatus($status, $id)
    {
        if (!Auth::check() || !Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat mengubah status invoice.');
            return redirect()->route('list_invoice_tokabe');
        }

        return DB::transaction(function () use ($status, $id) {
            $invoice = PenjualanTokabe::lockForUpdate()->find($id);
            if (!$invoice) {
                return back()->with(['error' => 'Data tidak ditemukan!']);
            }

            if ($status === 'batal') {
                if ($invoice->status === 'Batal') {
                    return back()->with(['batal' => 'Invoice ini sudah berstatus Batal.']);
                }

                $penjBarang = PenjualanJasaTokabe::where('penjualan_id', $invoice->id)->get();

                foreach ($penjBarang as $barang) {
                    $barangObj = Barang::find($barang->barang_id);
                    if ($barangObj) {
                        $barangObj->stok += $barang->qty;
                        $barangObj->save();
                    }

                    if ($barang->material_id && $barang->material_qty) {
                        $matIds = json_decode($barang->material_id, true);
                        $matQtys = json_decode($barang->material_qty, true);

                        if (is_array($matIds)) {
                            foreach ($matIds as $index => $matId) {
                                $materialObj = Material::find($matId);
                                $qtyRestore = (float) ($matQtys[$index] ?? 0);
                                if ($materialObj && $qtyRestore > 0) {
                                    $materialObj->increment('stok', $qtyRestore);
                                }
                            }
                        } else {
                            // Fallback Format Lama
                            $materialObj = Material::find($barang->material_id);
                            $qtyRestore = (float) $barang->material_qty;
                            if ($materialObj && $qtyRestore > 0) {
                                $materialObj->increment('stok', $qtyRestore);
                            }
                        }
                    }
                }

                $invoice->status = 'Batal';
                $invoice->save();
                $this->clearTokabeCaches($invoice->tgl_penjualan);

                return back()->with(['batal' => 'Invoice telah dibatalkan']);
            }

            if ($invoice->status === 'Batal') {
                return back()->with(['error' => 'Invoice yang sudah dibatalkan tidak dapat diubah menjadi Lunas.']);
            }

            $invoice->status = 'Lunas';
            $invoice->sisa_pembayaran = 0;
            $invoice->save();
            $this->clearTokabeCaches($invoice->tgl_penjualan);

            return back()->with(['lunas' => 'Invoice sudah Lunas']);
        });
    }
    
    public function requestEditFaktur(Request $request, $id)
    {
        $inv = PenjualanTokabe::findOrFail($id);
        $user = Auth::user();

        InvoiceApprovalRequest::updateOrCreate(
            [
                'invoice_id' => $inv->id,
                'status' => 'Pending',
            ],
            [
                'user_id' => $user->id,
                'tipe_request' => 'edit_faktur_pajak',
                'catatan_admin' => $request->input('catatan', 'Permintaan izin buka kunci (unlock) invoice untuk pengisian Nomor Faktur Pajak.'),
            ]
        );

        $msgUnlock = urlencode(
            "Halo, saya ingin meminta approval untuk membuka akses invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}* guna perubahan data / pengisian Nomor Faktur Pajak. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n"
            . url("/tokabe-approval/{$inv->id}")
        );
        $waUrl = "https://wa.me/628116029999?text={$msgUnlock}";
        $waUrl = "https://web.whatsapp.com/send?phone=628116029999&text={$msgUnlock}";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "Mengarahkan pengajuan akses edit invoice #{$inv->nomor_invoice} ke WhatsApp (+62 811-6029-999).",
                'wa_url' => $waUrl,
            ]);
        }

        return redirect()->away($waUrl);
    }

    public function unlock($id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menyetujui unlock invoice.');
            return redirect('list-invoice/tokabe');
        }
        $inv = PenjualanTokabe::find($id);
        if (!$inv) {
            Alert::error('Data tidak ditemukan');
            return redirect()->back();
        }
        $inv->approval = 'Unlock';
        $inv->approved_at = now();
        $inv->approved_by = Auth::id();
        $inv->save();

        // Update pending approval request jika ada
        InvoiceApprovalRequest::where('invoice_id', $inv->id)
            ->where('status', 'Pending')
            ->update([
                'status' => 'Approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'catatan_owner' => 'Disetujui oleh Owner untuk pengisian Nomor Faktur Pajak.',
            ]);

        $this->clearTokabeCaches($inv->tgl_penjualan);
        Alert::success('Invoice Tokabe berhasil di-Unlock');

        $targetRoute = ($inv->is_custom == 1) ? route('list_invoice_tokabe_custom') : route('list_invoice_tokabe');
        $referer = request()->headers->get('referer');
        if ($referer && !str_contains($referer, 'tokabe-approval') && !str_contains($referer, 'ubah-status-unlock-tokabe')) {
            return redirect()->back();
        }
        return redirect($targetRoute);
    }

    public function lock($id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat me-lock invoice.');
            return redirect('list-invoice/tokabe');
        }
        $inv = PenjualanTokabe::find($id);
        if (!$inv) {
            Alert::error('Data tidak ditemukan');
            return redirect()->back();
        }
        $inv->approval = 'Lock';
        $inv->approved_at = null;
        $inv->save();
        $this->clearTokabeCaches($inv->tgl_penjualan);
        Alert::success('Invoice Tokabe berhasil di-Lock');
        return redirect()->back();
    }

    public function approvalPage($id)
    {
        $invoice = PenjualanTokabe::findOrFail($id);
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', '.');
        $latestRequest = $invoice->latestApprovalRequest;
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
        }
        return view('pages.invoices.tokabe.approval', compact('invoice', 'penjualan_barang', 'barang', 'latestRequest'));
    }

    public function pelunasanPage($id)
    {
        $invoice = PenjualanTokabe::findOrFail($id);
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', '.');
        $invoice->formatted_sisa_pembayaran = number_format($invoice->sisa_pembayaran, 0, ',', '.');
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
        }
        return view('pages.invoices.tokabe.pelunasan', compact('invoice', 'penjualan_barang', 'barang'));
    }

    public function batalPage($id)
    {
        $invoice = PenjualanTokabe::findOrFail($id);
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', '.');
        $invoice->formatted_sisa_pembayaran = number_format($invoice->sisa_pembayaran, 0, ',', '.');
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
        }
        return view('pages.invoices.tokabe.batal', compact('invoice', 'penjualan_barang', 'barang'));
    }

    public function deletePage($id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat mengakses halaman konfirmasi penghapusan invoice.');
            return redirect()->back();
        }

        $invoice = PenjualanTokabe::findOrFail($id);
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $invoice->formatted_total_pembayaran = number_format($invoice->total_pembayaran, 0, ',', '.');
        $invoice->formatted_sisa_pembayaran = number_format($invoice->sisa_pembayaran, 0, ',', '.');
        $barang = [];
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
        }
        return view('pages.invoices.tokabe.delete', compact('invoice', 'penjualan_barang', 'barang'));
    }

    public function statusLunas($id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat menyetujui pelunasan invoice.');
            return redirect('list-invoice/tokabe');
        }
        $inv = PenjualanTokabe::find($id);
        if (!$inv) {
            Alert::error('Data tidak ditemukan');
            return redirect()->back();
        }
        if ($inv->status === 'Batal') {
            Alert::error('Gagal', 'Invoice yang sudah dibatalkan tidak dapat diubah menjadi Lunas.');
            return redirect()->back();
        }
        $inv->status = 'Lunas';
        $inv->sisa_pembayaran = 0;
        $inv->save();
        $this->clearTokabeCaches($inv->tgl_penjualan);
        Alert::success('Invoice Tokabe Sudah Lunas');
        if ($inv->is_custom == 1) {
            return redirect()->route('list_invoice_tokabe_custom');
        }
        return redirect()->route('list_invoice_tokabe');
    }

    public function storeStatusBatal(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik yang dapat membatalkan invoice.');
            return redirect('list-invoice/tokabe');
        }
        $invoice = PenjualanTokabe::findOrFail($id);
        if ($invoice->status !== 'Batal') {
            $penjBarang = PenjualanJasaTokabe::where('penjualan_id', $invoice->id)->get();
            foreach ($penjBarang as $barang) {
                $barangObj = Barang::find($barang->barang_id);
                if ($barangObj) {
                    $barangObj->stok += $barang->qty;
                    $barangObj->save();
                }
                if (!empty($barang->material_id) && !empty($barang->material_qty)) {
                    $mIds = json_decode($barang->material_id, true) ?: [];
                    $mQtys = json_decode($barang->material_qty, true) ?: [];
                    foreach ($mIds as $mIdx => $mId) {
                        $matObj = Material::find($mId);
                        $qtyToRestore = $mQtys[$mIdx] ?? 0;
                        if ($matObj && $qtyToRestore > 0) {
                            $matObj->increment('stok', $qtyToRestore);
                        }
                    }
                }
            }
        }
        $invoice->status = 'Batal';
        $invoice->alasan_batal = $request->alasan_batal;
        $invoice->save();
        $this->clearTokabeCaches($invoice->tgl_penjualan);
        if ($invoice->is_custom == 1) {
            return redirect()->route('list_invoice_tokabe_custom')->with('batal', 'Invoice Tokabe berhasil dibatalkan.');
        }
        return redirect()->route('list_invoice_tokabe')->with('batal', 'Invoice Tokabe berhasil dibatalkan.');
    }

    public function cetakInvoiceTKB(Request $request, $id)
    {
        $type = strtolower($request->query('type', 'asli'));
        if (!in_array($type, ['asli', 'copy'])) {
            $type = 'asli';
        }
        $penjualan = PenjualanTokabe::findOrFail($id);
        $invoice = Invoice::find($penjualan->invoice) ?? Invoice::first();
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $admin_now = User::find($penjualan->admin) ?? (Auth::user() ?? User::first());
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_pembayaran, 0, ',', '.');
        
        if ($penjualan->status == 'Lunas' && $penjualan->jenis_pembayaran != 'Cash Lunas' && $penjualan->jenis_pembayaran != 'Transfer Lunas') {
            $sisaBayarMod = 0 . '(Lunas)';
        } else {
            $sisaBayarMod = number_format($penjualan->sisa_pembayaran, 0, ',', '.');
        }
        $admin = $admin_now->nama;
        $tanggal =  $penjualan->tgl_penjualan;
        Carbon::setLocale('id');

        $tanggalString = Carbon::parse($tanggal)->toDateString();
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        $toko="Total Karya Berkah";
        
        $norek = $this->resolveNorek($penjualan->no_rek);
        
        if ($penjualan->dp == null) {
            $dp = 0;
        } else {
            $dp = number_format($penjualan->dp, 0, ',', '.');
        }

        if ($penjualan->diskon != null || $penjualan->potongan != null || $penjualan->ppn != null || $penjualan->pph != null) {
            if ($penjualan->diskon || $penjualan->ppn || $penjualan->pph) {
                $pengali = $penjualan->diskon ?: ($penjualan->ppn ?: $penjualan->pph);
                
                // Jika Diskon, nilainya minus di tampilan harga
                if ($penjualan->diskon) {
                    $biayaLain = number_format($pengali * -$penjualan->total_harga / 100, 0, ',', '.');
                } else {
                    $biayaLain = number_format($pengali * $penjualan->total_harga / 100, 0, ',', '.');
                }
                $persen = $pengali;
            } else {
                $biayaLain = 'Rp.' . number_format($penjualan->potongan, 0, ',', '.');
            }
        } else {
            $biayaLain = 0;
            $persen = null;
        }

        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
            $hargaMod[] = number_format($item->harga, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }

        return view('pages.invoices.tokabe.downloadTKB', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'toko', 'totHargaMod', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'type'));
    }

    public function cetakBulkInvoiceTKB(Request $request)
    {
        $type = strtolower((string) $request->query('type', 'asli'));
        if (!in_array($type, ['asli', 'copy'], true)) {
            $type = 'asli';
        }

        $rawIds = $request->query('ids', '');
        $ids = is_array($rawIds) ? $rawIds : explode(',', (string) $rawIds);
        $ids = array_values(array_unique(array_filter(array_map('trim', $ids), fn ($v) => $v !== '')));

        if (empty($ids)) {
            Alert::error('Tidak Ada Invoice', 'Pilih minimal 1 invoice untuk dicetak.');
            return redirect()->route('list_invoice_tokabe');
        }

        $ids = array_slice($ids, 0, 100);
        $records = PenjualanTokabe::with(['user', 'penjualanBarang', 'kategoriInvoice'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy(fn ($item) => (string) $item->id);

        Carbon::setLocale('id');

        $sheets = [];
        foreach ($ids as $id) {
            $penjualan = $records->get((string) $id);
            if (!$penjualan) {
                continue;
            }

            $penjualan_barang = $penjualan->penjualanBarang ?? collect();
            $barang = [];
            $hargaMod = [];
            $jumlahHarga = [];
            foreach ($penjualan_barang as $item) {
                $barang[] = $this->productForInvoiceLine($item);
                $hargaMod[] = number_format($item->harga, 0, ',', '.');
                $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
            }

            if ($penjualan->status == 'Lunas' && $penjualan->jenis_pembayaran != 'Cash Lunas' && $penjualan->jenis_pembayaran != 'Transfer Lunas') {
                $sisaBayarMod = '0(Lunas)';
            } else {
                $sisaBayarMod = number_format($penjualan->sisa_pembayaran ?? 0, 0, ',', '.');
            }

            $sheets[] = [
                'penjualan'        => $penjualan,
                'penjualan_barang' => $penjualan_barang,
                'barang'           => $barang,
                'hargaMod'         => $hargaMod,
                'jumlahHarga'      => $jumlahHarga,
                'norek'            => $this->resolveNorek($penjualan->no_rek),
                'sisaBayarMod'     => $sisaBayarMod,
                'formatTanggal'    => Carbon::parse($penjualan->tgl_penjualan)->isoFormat('DD MMMM YYYY'),
                'admin'            => optional($penjualan->user)->nama ?: (optional(Auth::user())->nama ?: 'Admin'),
                'singlePrintUrl'   => !empty($penjualan->is_telkomsel)
                    ? route('cetak.inv.telkomsel', ['id' => $penjualan->id, 'type' => $type])
                    : route('cetak.inv.tkb', ['id' => $penjualan->id, 'type' => $type]),
            ];
        }

        if (empty($sheets)) {
            Alert::error('Data Tidak Ditemukan', 'Invoice yang dipilih tidak ditemukan.');
            return redirect()->route('list_invoice_tokabe');
        }

        return view('pages.invoices.tokabe.cetak-bulk', compact('sheets', 'type'));
    }

    public function viewDownloadInvoiceTKB($id)
    {
        $penjualan = PenjualanTokabe::find($id);
        $invoice = Invoice::where('id', $penjualan->invoice)->first();
        $namaInvoice = $invoice->nama_invoice;
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $admin_now = User::where('id', $penjualan->admin)->first();
        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_pembayaran, 0, ',', '.');
        if ($penjualan->status == 'Lunas' && $penjualan->jenis_pembayaran != 'Cash Lunas' && $penjualan->jenis_pembayaran != 'Transfer Lunas') {
            $sisaBayarMod = 0 . '(Lunas)';
        } else {
            $sisaBayarMod = number_format($penjualan->sisa_pembayaran, 0, ',', '.');
        }
        $admin = $admin_now->nama;
        $tanggal =  $penjualan->tgl_penjualan;
        Carbon::setLocale('id');
        $persen = '';
        
        $tanggalString = Carbon::parse($tanggal)->toDateString();
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        $norek = $this->resolveNorek($penjualan->no_rek);
        
        if ($penjualan->dp == null) {
            $dp = 0;
        } else {
            $dp = number_format($penjualan->dp, 0, ',', '.');
        }

        if ($penjualan->diskon != null || $penjualan->potongan != 0 || $penjualan->ppn != null || $penjualan->pph != null) {
            if ($penjualan->diskon || $penjualan->ppn || $penjualan->pph) {
                $pengali = $penjualan->diskon ?: ($penjualan->ppn ?: $penjualan->pph);
                $potongan = $pengali / 100 * $penjualan->total_harga;
                $biayaLain = 'Rp.' . number_format($potongan, 0, ',', '.');
            } else {
                $biayaLain = 'Rp.' . number_format($penjualan->potongan, 0, ',', '.');
            }
        } else {
            $biayaLain = 0;
        }

        if ($penjualan->diskon) {
            $persen = number_format($penjualan->diskon, 0, ',', '.') . '%';
        } else if ($penjualan->ppn) {
            $persen = number_format($penjualan->ppn, 0, ',', '.') . '%';
        } else if ($penjualan->pph) {
            $persen = number_format($penjualan->pph, 0, ',', '.') . '%';
        }
        
        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
            $hargaMod[] = number_format($item->harga, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }
        return view('pages.invoices.tokabe.downloadTKB', compact('invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'dp', 'biayaLain', 'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'namaInvoice'));
    }

    public function downloadPdfInvoiceTKB(Request $request, $id)
    {
        $paper = strtolower($request->query('paper', 'a4'));
        if (!in_array($paper, ['a4', 'a5', 'a6'])) {
            $paper = 'a4';
        }

        $orientation = strtolower($request->query('orientation', 'portrait'));
        if (!in_array($orientation, ['portrait', 'landscape'])) {
            $orientation = 'portrait';
        }

        $type = strtolower($request->query('type', 'asli'));
        if (!in_array($type, ['asli', 'copy', 'none'])) {
            $type = 'asli';
        }

        $penjualan = PenjualanTokabe::findOrFail($id);
        $invoice = Invoice::find($penjualan->invoice) ?? Invoice::first();
        $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $admin_now = User::find($penjualan->admin) ?? (Auth::user() ?? User::first());

        $barang = [];
        $hargaMod = [];
        $jumlahHarga = [];
        $totHargaMod = number_format($penjualan->total_pembayaran, 0, ',', '.');

        if ($penjualan->status == 'Lunas' && $penjualan->jenis_pembayaran != 'Cash Lunas' && $penjualan->jenis_pembayaran != 'Transfer Lunas') {
            $sisaBayarMod = '0';
        } else {
            $sisaBayarMod = number_format($penjualan->sisa_pembayaran, 0, ',', '.');
        }

        $admin = $admin_now ? $admin_now->nama : 'Oky Irawan';
        Carbon::setLocale('id');
        $tanggalString = Carbon::parse($penjualan->tgl_penjualan)->toDateString();
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');
        $norek = $this->resolveNorek($penjualan->no_rek);
        $dp = $penjualan->dp == null ? 0 : number_format($penjualan->dp, 0, ',', '.');

        foreach ($penjualan_barang as $item) {
            $barang[] = $this->productForInvoiceLine($item);
            $hargaMod[] = number_format($item->harga, 0, ',', '.');
            $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
        }

        // Embed LogoTKB.png as base64 (otomatis hitam-putih/grayscale jika mode COPY / fotocopy)
        $logoPath = public_path('images/LogoTKB.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            if ($type === 'copy' && function_exists('imagecreatefrompng') && function_exists('imagefilter')) {
                $img = @imagecreatefrompng($logoPath);
                if ($img) {
                    imagealphablending($img, false);
                    imagesavealpha($img, true);
                    imagefilter($img, IMG_FILTER_GRAYSCALE);
                    imagefilter($img, IMG_FILTER_CONTRAST, -10);
                    ob_start();
                    imagepng($img);
                    $pngData = ob_get_clean();
                    imagedestroy($img);
                    $logoBase64 = 'data:image/png;base64,' . base64_encode($pngData);
                }
            }
            if (!$logoBase64) {
                $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
            }
        }

        $pdf = Pdf::loadView('pages.invoices.tokabe.pdfTKB', compact(
            'invoice', 'penjualan', 'barang', 'penjualan_barang',
            'hargaMod', 'jumlahHarga', 'norek', 'totHargaMod', 'dp',
            'sisaBayarMod', 'formatTanggal', 'admin', 'type',
            'paper', 'orientation', 'logoBase64'
        ))
            ->setPaper($paper, $orientation)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi' => 96,
                'defaultFont' => 'DejaVu Sans',
            ]);

        $safeInvoiceNo = preg_replace('/[^A-Za-z0-9\-_]/', '_', $penjualan->nomor_invoice ?? 'Invoice_' . $id);
        $safeCustomer = preg_replace('/[^A-Za-z0-9\-_]/', '_', $penjualan->customer ?? 'Tokabe');
        $filename = "Invoice_{$safeInvoiceNo}_{$safeCustomer}_" . strtoupper($paper) . "_" . ucfirst($orientation) . ".pdf";

        return $pdf->download($filename);
    }


    
    
    public function publicDownloadTokabe(Request $request, $id)
{
    // 1. CEK KEAMANAN LINK (Signature)
    if (! $request->hasValidSignature()) {
        abort(403, 'Maaf, Link download ini sudah kadaluarsa atau tidak valid.');
    }

    // 2. LOGIKA DATA
    $penjualan = PenjualanTokabe::find($id);
    
    if (!$penjualan) {
        abort(404);
    }

    $invoice = Invoice::where('id', $penjualan->invoice)->first();
    $namaInvoice = $invoice->nama_invoice;
    $penjualan_barang = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
    $admin_now = User::where('id', $penjualan->admin)->first();
    
    $barang = [];
    $hargaMod = [];
    $jumlahHarga = [];
    
    // --- LOGIKA BIAYA LAIN & TOTAL HARGA ---
    $nominalBiayaLain = 0;
    $persen = '';

    if ($penjualan->diskon || $penjualan->ppn || $penjualan->pph) {
        $pengali = $penjualan->diskon ?: ($penjualan->ppn ?: $penjualan->pph);
        $nominalBiayaLain = ($pengali / 100) * $penjualan->total_harga;
        $biayaLain = 'Rp.' . number_format($nominalBiayaLain, 0, ',', '.');
        $persen = number_format($pengali, 0, ',', '.') . '%';
    } else if ($penjualan->potongan && $penjualan->potongan != 0) {
        $nominalBiayaLain = $penjualan->potongan;
        $biayaLain = 'Rp.' . number_format($nominalBiayaLain, 0, ',', '.');
    } else {
        $biayaLain = 0;
    }

    // Update total harga dengan menambahkan biaya lain
    $totalPlusBiaya = $penjualan->total_harga + $nominalBiayaLain;
    $totHargaMod = number_format($totalPlusBiaya, 0, ',', '.');
    // ---------------------------------------

    if ($penjualan->status == 'Lunas' && !in_array($penjualan->jenis_pembayaran, ['Cash Lunas', 'Transfer Lunas'])) {
        $sisaBayarMod = 0 . '(Lunas)';
    } else {
        $sisaBayarMod = number_format($penjualan->sisa_pembayaran, 0, ',', '.');
    }

    $admin = $admin_now ? $admin_now->nama : 'Admin';
    $tanggal = $penjualan->tgl_penjualan;
    Carbon::setLocale('id');
    
    $tanggalString = Carbon::parse($tanggal)->toDateString();
    $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

    $norek = $this->resolveNorek($penjualan->no_rek);
    
    $dp = ($penjualan->dp == null) ? 0 : number_format($penjualan->dp, 0, ',', '.');

    foreach ($penjualan_barang as $item) {
        $barang[] = $this->productForInvoiceLine($item);
        $hargaMod[] = number_format($item->harga, 0, ',', '.');
        $jumlahHarga[] = number_format($item->jumlah_harga, 0, ',', '.');
    }
    
    return view('pages.invoices.tokabe.public-download-tkb', compact(
        'invoice', 'penjualan', 'barang', 'penjualan_barang', 'hargaMod', 
        'jumlahHarga', 'norek', 'totHargaMod', 'dp', 'biayaLain', 
        'sisaBayarMod', 'formatTanggal', 'admin', 'persen', 'namaInvoice'
    ));
}

    private function productForInvoiceLine(PenjualanJasaTokabe $line): \Illuminate\Support\Collection
    {
        $product = $line->item ?? $line->barang;

        return $product ? collect([$product]) : collect();
    }

    private function resolveRekeningInfo($no_rek, $rekenings, $activeRek = null): array
    {
        $rek = null;
        if (!empty($no_rek)) {
            if (is_numeric($no_rek)) {
                $rek = $rekenings->get((int) $no_rek) ?? $rekenings->get((string) $no_rek);
            } else {
                $needle = mb_strtolower(trim((string) $no_rek));
                $rek = $rekenings->first(function ($item) use ($needle) {
                    return mb_strtolower((string) $item->nama_bank) === $needle
                        || str_contains(mb_strtolower((string) $item->atas_nama), $needle);
                });
            }
        }

        if ($rek) {
            $bank = $rek->nama_bank;
            $nomor = $rek->nomor_rekening;
            $atasNama = $rek->atas_nama;
        } elseif (strtoupper(trim((string) $no_rek)) === 'TKB' || stripos((string) $no_rek, 'BSI') !== false) {
            $bsiRek = $rekenings->first(function ($item) {
                return stripos((string) $item->nama_bank, 'BSI') !== false;
            });
            $bank = $bsiRek ? $bsiRek->nama_bank : 'BSI';
            $nomor = $bsiRek ? $bsiRek->nomor_rekening : '3557999999';
            $atasNama = $bsiRek ? $bsiRek->atas_nama : 'PT. Total Karya Berkah';
        } elseif ($no_rek === 'BNI') {
            $bank = 'BNI';
            $nomor = '8331119999';
            $atasNama = 'Yusni Kurniasih';
        } elseif ($no_rek === 'TKBBNI') {
            $bank = 'BNI';
            $nomor = '3528289999';
            $atasNama = 'PT. Total Karya Berkah';
        } else {
            $bsiRek = $rekenings->first(function ($item) {
                return stripos((string) $item->nama_bank, 'BSI') !== false;
            });
            $bank = $bsiRek ? $bsiRek->nama_bank : 'BSI';
            $nomor = $bsiRek ? $bsiRek->nomor_rekening : '3557999999';
            $atasNama = $bsiRek ? $bsiRek->atas_nama : 'PT. Total Karya Berkah';
        }

        return [
            'bank' => $bank,
            'nomor' => $nomor,
            'atas_nama' => $atasNama,
            'label' => "{$bank} - {$nomor}",
            'formatted' => "{$bank} | A/N : {$atasNama} | No. Rek : {$nomor}",
        ];
    }

    private function buildRekeningFilterOptions($penjualan, $rekenings): array
    {
        $counts = [];
        foreach ($penjualan as $inv) {
            $label = $inv->rekening_label ?? '';
            if ($label === '') {
                continue;
            }
            $counts[$label] = ($counts[$label] ?? 0) + 1;
        }

        foreach ($rekenings as $rek) {
            $label = "{$rek->nama_bank} - {$rek->nomor_rekening}";
            if (!array_key_exists($label, $counts)) {
                $counts[$label] = 0;
            }
        }

        arsort($counts);

        $options = [];
        foreach ($counts as $label => $count) {
            $options[] = [
                'label' => $label,
                'count' => $count,
            ];
        }

        return $options;
    }

    private function resolveNorek($no_rek)
    {
        if (!empty($no_rek)) {
            if (is_numeric($no_rek)) {
                $rek = Rekening::find($no_rek);
                if ($rek) return $rek->formatted;
            } elseif (strtoupper(trim((string) $no_rek)) === 'TKB' || stripos((string) $no_rek, 'BSI') !== false) {
                $bsiRek = Rekening::where('nama_bank', 'LIKE', '%BSI%')->first();
                return $bsiRek ? $bsiRek->formatted : "BSI | A/N : PT. Total Karya Berkah | No. Rek : 3557999999";
            } elseif ($no_rek == "BNI") {
                return "BNI | A/N : Yusni Kurniasih | No. Rek : 8331119999";
            } elseif ($no_rek == "TKBBNI") {
                return "BNI | A/N : PT. Total Karya Berkah | No. Rek : 3528289999";
            } else {
                $rek = Rekening::where('nama_bank', $no_rek)->orWhere('atas_nama', 'LIKE', "%{$no_rek}%")->first();
                if ($rek) return $rek->formatted;
            }
        }

        $bsiRek = Rekening::where('nama_bank', 'LIKE', '%BSI%')->first();
        if ($bsiRek) {
            return $bsiRek->formatted;
        }

        return "BSI | A/N : PT. Total Karya Berkah | No. Rek : 3557999999";
    }

    /**
     * Buat 1 permintaan bulk (multiple invoice) dengan 1 perintah saja (edit, pelunasan, batal, atau hapus)
     * dan kembalikan 1 link WhatsApp ke Owner.
     */
    public function submitBulkRequest(Request $request)
    {
        $validated = $request->validate([
            'action_type' => 'required|in:edit,pelunasan,batal,hapus',
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'integer|exists:penjualan_tokabe,id',
            'reason' => 'required_if:action_type,batal|nullable|string|max:1000',
        ], [
            'action_type.required' => 'Pilih 1 jenis permintaan terlebih dahulu.',
            'action_type.in' => 'Jenis permintaan tidak valid.',
            'invoice_ids.required' => 'Pilih minimal 1 invoice.',
            'reason.required_if' => 'Alasan pembatalan wajib diisi untuk request Batal.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['invoice_ids'])));
        $invoices = PenjualanTokabe::whereIn('id', $ids)->orderByDesc('tgl_penjualan')->get();

        if ($invoices->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Invoice yang dipilih tidak ditemukan.'], 422);
        }

        $actionType = $validated['action_type'];
        $reason = trim((string) ($validated['reason'] ?? ''));

        if ($actionType === 'batal' && mb_strlen($reason) < 3) {
            return response()->json(['status' => 'error', 'message' => 'Alasan pembatalan minimal 3 karakter.'], 422);
        }

        $token = Str::random(32);
        $bulk = InvoiceBulkRequest::create([
            'token' => $token,
            'action_type' => $actionType,
            'invoice_ids' => $invoices->pluck('id')->all(),
            'reason' => $reason !== '' ? $reason : null,
            'status' => 'pending',
            'requested_by' => Auth::id(),
        ]);

        $labelMap = [
            'edit' => 'EDIT / UNLOCK INVOICE',
            'pelunasan' => 'PELUNASAN INVOICE',
            'batal' => 'PEMBATALAN INVOICE',
            'hapus' => 'HAPUS INVOICE',
        ];
        $aksiLabel = $labelMap[$actionType] ?? strtoupper($actionType);
        $pengaju = Auth::user()->nama ?? 'Admin';
        $approvalLink = route('tokabe.bulk.approval.page', $bulk->token);

        $lines = [];
        foreach ($invoices as $idx => $inv) {
            $num = $idx + 1;
            $tot = number_format((float) $inv->total_pembayaran, 0, ',', '.');
            $lines[] = "{$num}. *{$inv->nomor_invoice}* - {$inv->customer} (Rp {$tot})";
        }

        $waMessage = "Halo Owner, saya *{$pengaju}* mengajukan permintaan massal *{$aksiLabel}* untuk *{$invoices->count()} invoice*:\n\n"
            . implode("\n", $lines) . "\n";

        if ($reason !== '') {
            $waMessage .= "\n*Alasan:* {$reason}\n";
        }

        $waMessage .= "\nSilakan klik 1 link berikut untuk menyetujui atau menolak seluruh permintaan:\n"
            . $approvalLink;

        $waUrl = 'https://wa.me/628116029999?text=' . urlencode($waMessage);

        return response()->json([
            'status' => 'success',
            'wa_url' => $waUrl,
            'approval_url' => $approvalLink,
            'count' => $invoices->count(),
            'message' => 'Permintaan berhasil dicatat. Mengarahkan ke WhatsApp Owner...',
        ]);
    }

    /**
     * Halaman persetujuan 1 link khusus Pemilik (Owner) untuk multiple invoice dengan 1 perintah.
     */
    public function bulkApprovalPage(string $token)
    {
        $bulk = InvoiceBulkRequest::with(['requester', 'reviewer'])
            ->where('token', $token)
            ->firstOrFail();

        $ids = is_array($bulk->invoice_ids) ? $bulk->invoice_ids : [];
        $invoices = PenjualanTokabe::withTrashed()
            ->whereIn('id', $ids)
            ->orderByDesc('tgl_penjualan')
            ->get();

        return view('pages.invoices.tokabe.bulk-approval-tokabe', compact('bulk', 'invoices'));
    }

    /**
     * Eksekusi persetujuan 1 perintah (edit / pelunasan / batal / hapus) oleh Pemilik.
     */
    public function approveBulkRequest(Request $request, string $token)
    {
        $bulk = InvoiceBulkRequest::where('token', $token)->firstOrFail();

        if ($bulk->status !== 'pending') {
            Alert::info('Sudah Diproses', 'Permintaan massal ini sudah diproses sebelumnya.');
            return redirect()->route('tokabe.bulk.approval.page', $token);
        }

        $selectedIds = $request->input('selected_ids', $bulk->invoice_ids ?? []);
        $selectedIds = array_values(array_intersect(
            array_map('intval', is_array($selectedIds) ? $selectedIds : []),
            array_map('intval', is_array($bulk->invoice_ids) ? $bulk->invoice_ids : [])
        ));

        if (empty($selectedIds)) {
            Alert::warning('Pilih Invoice', 'Pilih minimal 1 invoice untuk disetujui.');
            return redirect()->back();
        }

        $alasanBatal = trim((string) ($request->input('alasan_batal') ?: $bulk->reason ?: 'Dibatalkan berdasarkan persetujuan Owner'));

        DB::beginTransaction();
        try {
            $invoices = PenjualanTokabe::whereIn('id', $selectedIds)->get();
            $processed = 0;

            foreach ($invoices as $inv) {
                if ($bulk->action_type === 'edit') {
                    $inv->update([
                        'approval' => 'Unlock',
                        'approved_at' => now(),
                        'approved_by' => Auth::id(),
                    ]);
                    $processed++;
                } elseif ($bulk->action_type === 'pelunasan') {
                    if ($inv->status !== 'Lunas' && $inv->status !== 'Batal') {
                        $jns = (stripos((string) $inv->jenis_pembayaran, 'Cash') !== false)
                            ? 'Cash Lunas'
                            : 'Transfer Lunas';
                        $inv->update([
                            'status' => 'Lunas',
                            'sisa_pembayaran' => 0,
                            'dp' => null,
                            'jenis_pembayaran' => $jns,
                        ]);
                        $processed++;
                    }
                } elseif ($bulk->action_type === 'batal') {
                    if ($inv->status !== 'Batal') {
                        $inv->update([
                            'status' => 'Batal',
                            'alasan_batal' => $alasanBatal,
                            'sisa_pembayaran' => 0,
                        ]);
                        $processed++;
                    }
                } elseif ($bulk->action_type === 'hapus') {
                    $inv->delete();
                    $processed++;
                }
            }

            $bulk->update([
                'status' => 'approved',
                'reason' => $bulk->action_type === 'batal' ? $alasanBatal : $bulk->reason,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            DB::commit();
            Cache::flush();

            Alert::success('Berhasil Disetujui', "Permintaan massal ({$bulk->action_type}) berhasil diproses untuk {$processed} invoice.");
            return redirect()->route('list_invoice_tokabe');
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error('Gagal Memproses', $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Eksekusi aksi massal langsung khusus Pemilik (Owner) tanpa request WA.
     */
    public function executeBulkOwnerAction(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isOwner()) {
            return response()->json(['status' => 'error', 'message' => 'Hanya Pemilik (Owner) yang dapat menjalankan aksi langsung ini.'], 403);
        }

        $validated = $request->validate([
            'action_type' => 'required|in:unlock,lock,pelunasan,batal,hapus',
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'integer|exists:penjualan_tokabe,id',
            'reason' => 'required_if:action_type,batal|nullable|string|max:1000',
        ], [
            'action_type.required' => 'Pilih 1 perintah terlebih dahulu.',
            'invoice_ids.required' => 'Pilih minimal 1 invoice.',
            'reason.required_if' => 'Alasan pembatalan wajib diisi.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['invoice_ids'])));
        $actionType = $validated['action_type'];
        $reason = trim((string) ($validated['reason'] ?? ''));

        if ($actionType === 'batal' && mb_strlen($reason) < 3) {
            return response()->json(['status' => 'error', 'message' => 'Alasan pembatalan minimal 3 karakter.'], 422);
        }

        DB::beginTransaction();
        try {
            $invoices = PenjualanTokabe::whereIn('id', $ids)->get();
            $processed = 0;

            foreach ($invoices as $inv) {
                if ($actionType === 'unlock') {
                    $inv->update([
                        'approval' => 'Unlock',
                        'approved_at' => now(),
                        'approved_by' => Auth::id(),
                    ]);
                    $processed++;
                } elseif ($actionType === 'lock') {
                    $inv->update([
                        'approval' => 'Lock',
                        'approved_at' => null,
                    ]);
                    $processed++;
                } elseif ($actionType === 'pelunasan') {
                    if ($inv->status !== 'Lunas' && $inv->status !== 'Batal') {
                        $jns = (stripos((string) $inv->jenis_pembayaran, 'Cash') !== false)
                            ? 'Cash Lunas'
                            : 'Transfer Lunas';
                        $inv->update([
                            'status' => 'Lunas',
                            'sisa_pembayaran' => 0,
                            'dp' => null,
                            'jenis_pembayaran' => $jns,
                        ]);
                        $processed++;
                    }
                } elseif ($actionType === 'batal') {
                    if ($inv->status !== 'Batal') {
                        $inv->update([
                            'status' => 'Batal',
                            'alasan_batal' => $reason,
                            'sisa_pembayaran' => 0,
                        ]);
                        $processed++;
                    }
                } elseif ($actionType === 'hapus') {
                    $inv->delete();
                    $processed++;
                }
            }

            DB::commit();
            Cache::flush();

            return response()->json([
                'status' => 'success',
                'processed' => $processed,
                'message' => "Aksi massal ({$actionType}) berhasil diterapkan pada {$processed} invoice.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Tolak permintaan massal oleh Pemilik.
     */
    public function rejectBulkRequest(string $token)
    {
        $bulk = InvoiceBulkRequest::where('token', $token)->firstOrFail();

        $bulk->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        Alert::info('Ditolak', 'Permintaan massal invoice telah ditolak.');
        return redirect()->route('list_invoice_tokabe');
    }
}