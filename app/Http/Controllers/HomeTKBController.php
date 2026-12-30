<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenjualanTokabe;
use App\Models\Pembelian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class HomeTKBController extends Controller
{
   
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        
    }

    
    function index(Request $request) {

        Carbon::setLocale('id');

        // $penjualan = Penjualan::orderByDesc('tgl_penjualan')->take(10)->get();
        $yearNow = Carbon::now()->year;
        $monthNow = Carbon::now()->month;

        $dataPerjam = $this->getPenjualan();
        $dataPenjualan = $this->getDataPenjualan();
        $dataPenjualanLastYear = $this->getDataPenjualanLastYear();

        $dataPerminggu = $this->getPerminggu();
        $dataPerbulan = $this->getPerbulan();
        $dataPerbulanLastYear = $this->getPerbulanLastYear();

        $totalPerminggu = $this->getTotalPerMinggu();
        $totalPerbulan = $this->getTotalPerBulan();
        $totalPertahun = $this->getTotalPerTahun();
        $totalPertahunLalu = $this->getTotalPerTahunLalu();
       


        $hourArray = $dataPerjam['jamPenjualan'];
        $dateArray = $dataPenjualan['tanggalPenjualan'];
        $dateArrayLastYear = $dataPenjualanLastYear['tanggalPenjualanLastYear'];

        $weekArray = $dataPerminggu['tanggalPenjualan'];
        $monthArray = $dataPerbulan['bulanPenjualan'];
        $monthArrayLastYear = $dataPerbulanLastYear['bulanPenjualanLastYear'];

        $totalJamArray = $dataPerjam['totalPerjam'];
        $totalHarianArray = $dataPenjualan['totalHarian'];
        $totalHarianArrayLastYear = $dataPenjualanLastYear['totalHarianLastYear'];

        $totalMingguanArray = $dataPerminggu['totalHarian'];
        $totalBulananArray = $dataPerbulan['totalBulanan'];
        $totalBulananArrayLastYear = $dataPerbulanLastYear['totalBulananLastYear'];

        $jumlahPerHari = number_format(array_sum($dataPerjam['totalPerjam']), 0, ',', ',');
        $jumlahPerMinggu = number_format(array_sum($dataPerminggu['totalHarian']), 0, ',', ',');

        // Week For Donut Chart
        $datasInWeek = $totalPerminggu['weekDatas'];
        $percentageInWeek = $totalPerminggu['weekIn'];
        $percentageNotPaidWeek = $totalPerminggu['weekNotPaid'];
        $percentageCanceledWeek = $totalPerminggu['weekCanceled'];
        // Month For Donut Chart
        $datasInMonth = $totalPerbulan['monthDatas'];
        $percentageInMonth = $totalPerbulan['monthIn'];
        $percentageNotPaidMonth = $totalPerbulan['monthNotPaid'];
        $percentageCanceledMonth = $totalPerbulan['monthCanceled'];
        // Year For Donut Chart
        $datasInYear = $totalPertahun['yearDatas'];
        $percentageInYear = $totalPertahun['yearIn'];
        $percentageNotPaidYear = $totalPertahun['yearNotPaid'];
        $percentageCanceledYear = $totalPertahun['yearCanceled'];

        // Last Year For Donut Chart
        $datasInLastYear = $totalPertahunLalu['lastYearDatas'];
        $percentageInLastYear = $totalPertahunLalu['lastYearIn'];
        $percentageNotPaidLastYear = $totalPertahunLalu['lastYearNotPaid'];
        $percentageCanceledLastYear = $totalPertahunLalu['lastYearCanceled'];

        //data for vendorchart
       


        $jumlahPerBulan = number_format(PenjualanTokabe::where('jenis_pembayaran', '<>', 'PO')->where(function ($q) { $q->whereNull('status')->orWhere('status', '<>', 'Batal'); })->whereMonth('tgl_penjualan', $monthNow)->whereYear('tgl_penjualan', $yearNow)->sum('total_harga'), 0, ',', ',');
        $jumlahPerTahun = number_format(PenjualanTokabe::where('jenis_pembayaran', '<>', 'PO')->where(function ($q) { $q->whereNull('status')->orWhere('status', '<>', 'Batal'); })->whereYear('tgl_penjualan', $yearNow)->sum('total_harga'), 0, ',', ',');

        $jumlahBBPerTahun = number_format(PenjualanTokabe::where('jenis_pembayaran', '<>', 'PO')->whereYear('tgl_penjualan', $yearNow)->where('status', 'Belum Lunas')->sum('sisa_pembayaran'), 0, ',', ',');
        $jumlahBBPerBulan = number_format(PenjualanTokabe::where('jenis_pembayaran', '<>', 'PO')->whereMonth('tgl_penjualan', $monthNow)->whereYear('tgl_penjualan', $yearNow)->where('status', 'Belum Lunas')->sum('sisa_pembayaran'), 0, ',', ',');

        // foreach ($penjualan as $jual) {
        //     $jual->formatted_date = Carbon::parse($jual->tgl_penjualan)->isoFormat('DD MMMM YYYY');
        //     $jual->formatted_sisa = number_format($jual->sisa_pembayaran);
        // }


        // Ambil daftar tahun unik dari data penjualan
        $availableYears = PenjualanTokabe::selectRaw('YEAR(tgl_penjualan) as year')
            ->distinct()
            ->whereNotNull('tgl_penjualan')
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

        // Data Penjualan Berdasarkan Item & Pilihan Pajak (Cached 60s for speed)
        $dataPembelianBarang = Cache::remember('tkb_dashboard_pembelian_barang_' . $yearNow . '_' . $monthNow, 60, function () {
            return [
                'jenis' => [
                    'today' => $this->getPembelianByJenisBarang('today', 'jenis'),
                    'week' => $this->getPembelianByJenisBarang('week', 'jenis'),
                    'month' => $this->getPembelianByJenisBarang('month', 'jenis'),
                    'year' => $this->getPembelianByJenisBarang('year', 'jenis'),
                    'last_year' => $this->getPembelianByJenisBarang('last_year', 'jenis'),
                    'all' => $this->getPembelianByJenisBarang('all', 'jenis'),
                ],
                'pajak' => [
                    'today' => $this->getPembelianByJenisBarang('today', 'pajak'),
                    'week' => $this->getPembelianByJenisBarang('week', 'pajak'),
                    'month' => $this->getPembelianByJenisBarang('month', 'pajak'),
                    'year' => $this->getPembelianByJenisBarang('year', 'pajak'),
                    'last_year' => $this->getPembelianByJenisBarang('last_year', 'pajak'),
                    'all' => $this->getPembelianByJenisBarang('all', 'pajak'),
                ],
                'kategori' => [
                    'today' => $this->getPembelianByJenisBarang('today', 'kategori'),
                    'week' => $this->getPembelianByJenisBarang('week', 'kategori'),
                    'month' => $this->getPembelianByJenisBarang('month', 'kategori'),
                    'year' => $this->getPembelianByJenisBarang('year', 'kategori'),
                    'last_year' => $this->getPembelianByJenisBarang('last_year', 'kategori'),
                    'all' => $this->getPembelianByJenisBarang('all', 'kategori'),
                ],
            ];
        });

        $dataPembelianInvoice = collect();
        try {
            $dataPembelianInvoice = Pembelian::query()
                ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                ->where('pembelian.status', '<>', 'Batal')
                ->selectRaw('jenis_invoice as label, vendor.nama_vendor as vendor, tanggal, COUNT(*) as total_transaksi, SUM(pembelian.sisa) as total_nominal, COALESCE(SUM(pembelian.jumlah_harga), 0) as total_pembelian, COALESCE(SUM(pembelian.terbayar), 0) as terbayar, SUM(ppn_nominal) as total_ppn, SUM(pph_nominal) as total_pph')
                ->groupBy('jenis_invoice', 'vendor.nama_vendor', 'tanggal')
                ->orderBy('jenis_invoice')
                ->get()
                ->map(fn ($row) => [
                    'label' => $row->label ?: 'Tanpa Jenis',
                    'vendor' => $row->vendor,
                    'tanggal' => \Carbon\Carbon::parse($row->tanggal)->format('Y-m-d'),
                    'total_transaksi' => (int) $row->total_transaksi,
                    'total_nominal' => (float) $row->total_nominal,
                    'total_pembelian' => (float) $row->total_pembelian,
                    'terbayar' => (float) $row->terbayar,
                    'total_ppn' => (float) $row->total_ppn,
                    'total_pph' => (float) $row->total_pph,
                ])->values();
        } catch (\Throwable $e) {}

        $daftarTagihanVendor = collect();
        try {
            $daftarTagihanVendor = Pembelian::query()
                ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                ->where('pembelian.status', '<>', 'Batal')
                ->selectRaw('vendor.nama_vendor, sum(pembelian.jumlah_harga) as total_pembelian, sum(pembelian.terbayar) as terbayar, sum(pembelian.sisa) as sisa_tagihan')
                ->groupBy('vendor.id', 'vendor.nama_vendor')
                ->orderByDesc('sisa_tagihan')
                ->orderByDesc('total_pembelian')
                ->get()
                ->map(fn ($item) => [
                    'nama_vendor' => $item->nama_vendor,
                    'total_pembelian' => (float) $item->total_pembelian,
                    'terbayar' => (float) ($item->terbayar ?? ($item->total_pembelian - $item->sisa_tagihan)),
                    'sisa_tagihan' => (float) $item->sisa_tagihan,
                ])->values();
        } catch (\Throwable $e) {}

        $netIncomeData = Cache::remember('tkb_dashboard_net_income_' . Carbon::now()->format('Y-m-d'), 30, function () {
            return $this->getNetIncomeBreakdownData();
        });

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $taxBulanRaw = (string) $request->query('tax_bulan', (string) $monthNow);
        $taxTahun = (int) $request->query('tax_tahun', $yearNow);
        if ($taxTahun < 2020 || $taxTahun > 2099) {
            $taxTahun = $yearNow;
        }
        $taxBulan = ($taxBulanRaw === 'all') ? null : max(1, min(12, (int) $taxBulanRaw));
        if ($taxBulanRaw !== 'all') {
            $taxBulanRaw = (string) $taxBulan;
        }

        $perfBulanRaw = (string) $request->query('perf_bulan', 'all');
        $perfTahun = (int) $request->query('perf_tahun', $yearNow);
        if ($perfTahun < 2020 || $perfTahun > 2099) {
            $perfTahun = $yearNow;
        }
        $perfBulan = ($perfBulanRaw === 'all') ? null : max(1, min(12, (int) $perfBulanRaw));
        if ($perfBulanRaw !== 'all') {
            $perfBulanRaw = (string) $perfBulan;
        }

        foreach ([$taxTahun, $perfTahun] as $yr) {
            if (!in_array($yr, $availableYears)) {
                $availableYears[] = $yr;
            }
        }
        rsort($availableYears);

        $taxCompliance = Cache::remember("tkb_dashboard_exec_tax_{$taxTahun}_{$taxBulanRaw}", 60, function () use ($taxBulan, $taxTahun) {
            return $this->getTaxComplianceSummary($taxBulan, $taxTahun);
        });
        $agingCashflow = Cache::remember('tkb_dashboard_exec_insights_' . Carbon::now()->format('Y-m-d') . '_aging', 60, function () {
            return $this->getAgingAndVendorDueData();
        });
        $customerSalesSph = Cache::remember("tkb_dashboard_exec_perf_{$perfTahun}_{$perfBulanRaw}", 60, function () use ($perfBulan, $perfTahun) {
            return $this->getCustomerSalesSphData($perfBulan, $perfTahun);
        });
        $pendingApprovals = $this->getPendingApprovalsSummary();

        return view('pages.welcomeTKB', compact('jumlahPerBulan', 'jumlahPerTahun', 'dateArray','dateArrayLastYear', 'monthArray','monthArrayLastYear', 'totalHarianArray','totalHarianArrayLastYear', 'totalBulananArray','totalBulananArrayLastYear', 'hourArray', 'totalJamArray', 'weekArray', 'totalMingguanArray', 'jumlahPerHari', 'jumlahPerMinggu', 'datasInWeek', 'percentageInWeek', 'percentageNotPaidWeek', 'percentageCanceledWeek', 'datasInMonth', 'percentageInMonth', 'percentageNotPaidMonth', 'percentageCanceledMonth', 'datasInYear', 'percentageInYear', 'percentageNotPaidYear', 'percentageCanceledYear', 'datasInLastYear', 'percentageInLastYear', 'percentageNotPaidLastYear', 'percentageCanceledLastYear', 'jumlahBBPerBulan', 'jumlahBBPerTahun', 'dataPembelianBarang', 'dataPembelianInvoice', 'daftarTagihanVendor', 'availableYears', 'netIncomeData', 'taxCompliance', 'agingCashflow', 'pendingApprovals', 'customerSalesSph', 'taxBulanRaw', 'taxTahun', 'perfBulanRaw', 'perfTahun', 'bulanList'));
    }

    public function getPembelianByJenisBarang($timeframe = 'year', $groupBy = 'jenis', $customParams = [], $taxFilter = 'all')
    {
        try {
            $yearNow = Carbon::now()->year;
            $monthNow = Carbon::now()->month;
            $today = Carbon::today()->toDateString();
            $lastYear = Carbon::now()->subYear()->year;

            // Query strictly dari Management Item (tabel items)
            $baseQuery = DB::table('penjualan_jasa_tokabe')
                ->join('items', 'penjualan_jasa_tokabe.item_id', '=', 'items.id')
                ->join('penjualan_tokabe', 'penjualan_jasa_tokabe.penjualan_id', '=', 'penjualan_tokabe.id')
                ->whereNull('penjualan_jasa_tokabe.deleted_at')
                ->whereNull('penjualan_tokabe.deleted_at')
                ->where('penjualan_tokabe.status', '<>', 'Batal')
                ->select(
                    'items.id as item_id',
                    'items.nama_item',
                    'items.jenis_pajak',
                    'penjualan_jasa_tokabe.qty',
                    'penjualan_jasa_tokabe.jumlah_harga',
                    'penjualan_tokabe.tgl_penjualan'
                );

            if ($timeframe === 'today') {
                $baseQuery->whereDate('penjualan_tokabe.tgl_penjualan', $today);
            } elseif ($timeframe === 'week') {
                $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
                $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
                $baseQuery->whereBetween('penjualan_tokabe.tgl_penjualan', [$startOfWeek, $endOfWeek]);
            } elseif ($timeframe === 'month') {
                $baseQuery->whereMonth('penjualan_tokabe.tgl_penjualan', $monthNow)
                          ->whereYear('penjualan_tokabe.tgl_penjualan', $yearNow);
            } elseif ($timeframe === 'year') {
                $baseQuery->whereYear('penjualan_tokabe.tgl_penjualan', $yearNow);
            } elseif ($timeframe === 'last_year') {
                $baseQuery->whereYear('penjualan_tokabe.tgl_penjualan', $lastYear);
            } elseif ($timeframe === 'custom') {
                $type = $customParams['filter_type'] ?? 'date';
                if ($type === 'date' && !empty($customParams['date'])) {
                    $baseQuery->whereDate('penjualan_tokabe.tgl_penjualan', $customParams['date']);
                } elseif ($type === 'month' && !empty($customParams['month']) && !empty($customParams['year'])) {
                    $baseQuery->whereMonth('penjualan_tokabe.tgl_penjualan', (int)$customParams['month'])
                              ->whereYear('penjualan_tokabe.tgl_penjualan', (int)$customParams['year']);
                } elseif ($type === 'year' && !empty($customParams['year'])) {
                    $baseQuery->whereYear('penjualan_tokabe.tgl_penjualan', (int)$customParams['year']);
                } elseif ($type === 'range' && !empty($customParams['start_date']) && !empty($customParams['end_date'])) {
                    $baseQuery->whereBetween('penjualan_tokabe.tgl_penjualan', [$customParams['start_date'], $customParams['end_date'] . ' 23:59:59']);
                }
            }

            $subQuery = DB::query()->fromSub($baseQuery, 'sub');

            if ($taxFilter && $taxFilter !== 'all') {
                $subQuery->where('jenis_pajak', $taxFilter);
            }

            $taxLabels = [
                'ppn' => 'PPN',
                'pph' => 'PPh',
                'ppn_pph' => 'PPN & PPh',
                'tanpa_pajak' => 'Tanpa Pajak',
            ];

            if ($groupBy === 'pajak') {
                $results = $subQuery->select(
                    'jenis_pajak as raw_label',
                    DB::raw('SUM(qty) as total_qty'),
                    DB::raw('SUM(jumlah_harga) as total_nominal'),
                    DB::raw('COUNT(*) as total_transaksi')
                )
                ->groupBy('jenis_pajak')
                ->orderByDesc('total_nominal')
                ->get();

                $labels = [];
                $nominal = [];
                $qty = [];
                $items = [];

                foreach ($results as $row) {
                    $humanLabel = $taxLabels[$row->raw_label] ?? ucfirst(str_replace('_', ' ', $row->raw_label));
                    $labels[] = $humanLabel;
                    $nominal[] = (float) $row->total_nominal;
                    $qty[] = (int) $row->total_qty;
                    $items[] = [
                        'label' => $humanLabel,
                        'raw_tax' => $row->raw_label,
                        'total_qty' => (int) $row->total_qty,
                        'total_nominal' => (float) $row->total_nominal,
                        'formatted_nominal' => 'Rp. ' . number_format((float) $row->total_nominal, 0, ',', '.'),
                        'total_transaksi' => (int) $row->total_transaksi,
                    ];
                }
            } else {
                // GroupBy jenis: Item dari Manajemen Item (items table)
                $results = $subQuery->select(
                    'nama_item as label',
                    'jenis_pajak',
                    DB::raw('SUM(qty) as total_qty'),
                    DB::raw('SUM(jumlah_harga) as total_nominal'),
                    DB::raw('COUNT(*) as total_transaksi')
                )
                ->groupBy('nama_item', 'jenis_pajak')
                ->orderByDesc('total_nominal')
                ->get();

                $labels = [];
                $nominal = [];
                $qty = [];
                $items = [];

                foreach ($results as $row) {
                    $humanTax = $taxLabels[$row->jenis_pajak] ?? ucfirst(str_replace('_', ' ', $row->jenis_pajak));
                    $labels[] = $row->label;
                    $nominal[] = (float) $row->total_nominal;
                    $qty[] = (int) $row->total_qty;
                    $items[] = [
                        'label' => $row->label,
                        'jenis_pajak' => $row->jenis_pajak,
                        'jenis_pajak_label' => $humanTax,
                        'total_qty' => (int) $row->total_qty,
                        'total_nominal' => (float) $row->total_nominal,
                        'formatted_nominal' => 'Rp. ' . number_format((float) $row->total_nominal, 0, ',', '.'),
                        'total_transaksi' => (int) $row->total_transaksi,
                    ];
                }
            }

            return [
                'labels' => $labels,
                'nominal' => $nominal,
                'qty' => $qty,
                'items' => $items,
                'total_nominal_sum' => array_sum($nominal),
                'formatted_total_nominal' => 'Rp. ' . number_format(array_sum($nominal), 0, ',', '.'),
                'total_qty_sum' => array_sum($qty),
                'count' => count($labels),
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'nominal' => [],
                'qty' => [],
                'items' => [],
                'total_nominal_sum' => 0,
                'formatted_total_nominal' => 'Rp. 0',
                'total_qty_sum' => 0,
                'count' => 0,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getBarangDataAjax(Request $request)
    {
        Carbon::setLocale('id');

        $timeframe = $request->input('timeframe', 'year');
        $taxFilter = $request->input('tax_filter', 'all');
        $filterType = $request->input('filter_type', 'date');
        $date = $request->input('date');
        $month = $request->input('month');
        $year = $request->input('year');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $customParams = [
            'filter_type' => $filterType,
            'date' => $date,
            'month' => $month,
            'year' => $year,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        $dataJenis = $this->getPembelianByJenisBarang($timeframe, 'jenis', $customParams, $taxFilter);
        $dataPajak = $this->getPembelianByJenisBarang($timeframe, 'pajak', $customParams, $taxFilter);
        $dataKategori = $this->getPembelianByJenisBarang($timeframe, 'kategori', $customParams, $taxFilter);

        $periodLabel = 'Tahun Ini (' . Carbon::now()->year . ')';
        if ($timeframe === 'today') {
            $periodLabel = 'Hari Ini (' . Carbon::today()->isoFormat('D MMMM YYYY') . ')';
        } elseif ($timeframe === 'week') {
            $periodLabel = 'Minggu Ini (' . Carbon::now()->startOfWeek()->isoFormat('D MMM') . ' - ' . Carbon::now()->endOfWeek()->isoFormat('D MMM YYYY') . ')';
        } elseif ($timeframe === 'month') {
            $periodLabel = 'Bulan Ini (' . Carbon::now()->isoFormat('MMMM YYYY') . ')';
        } elseif ($timeframe === 'year') {
            $periodLabel = 'Tahun Ini (' . Carbon::now()->year . ')';
        } elseif ($timeframe === 'last_year') {
            $periodLabel = 'Tahun Lalu (' . Carbon::now()->subYear()->year . ')';
        } elseif ($timeframe === 'all') {
            $periodLabel = 'Semua Periode';
        } elseif ($timeframe === 'custom') {
            if ($filterType === 'date' && !empty($date)) {
                $periodLabel = 'Tanggal ' . Carbon::parse($date)->locale('id')->isoFormat('D MMMM YYYY');
            } elseif ($filterType === 'month' && !empty($month) && !empty($year)) {
                $periodLabel = 'Bulan ' . Carbon::createFromDate((int)$year, (int)$month, 1)->locale('id')->isoFormat('MMMM YYYY');
            } elseif ($filterType === 'year' && !empty($year)) {
                $periodLabel = 'Tahun ' . $year;
            } elseif ($filterType === 'range' && !empty($startDate) && !empty($endDate)) {
                $periodLabel = 'Rentang ' . Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y');
            }
        }

        return response()->json([
            'status' => 'success',
            'timeframe' => $timeframe,
            'tax_filter' => $taxFilter,
            'period_label' => $periodLabel,
            'data' => [
                'jenis' => $dataJenis,
                'pajak' => $dataPajak,
                'kategori' => $dataKategori,
            ]
        ]);
    }

    /**
     * Helper: Query Pendapatan Kas Masuk Aktual dari penjualan_tokabe (tanpa duplikasi nomor_invoice,
     * hanya menghitung uang yang benar-benar diterima: Lunas = total_pembayaran, Belum Lunas = dp).
     */
    private function queryPendapatanByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT
                tanggal,
                SUM(kas_masuk) AS total_harian
            FROM (
                SELECT
                    nomor_invoice,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS tanggal,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_harga, 0)
                        WHEN status = 'Belum Lunas' THEN LEAST(COALESCE(dp, 0), COALESCE(total_harga, 0))
                        ELSE 0
                    END) AS kas_masuk
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                    AND status <> 'Batal'
                    AND deleted_at IS NULL
                    AND DATE(tgl_penjualan) BETWEEN ? AND ?
                GROUP BY nomor_invoice
            ) AS dedup
            GROUP BY tanggal
            ORDER BY tanggal ASC";

        $rows = DB::select($sql, [$startDate, $endDate]);
        $map = [];
        foreach ($rows as $r) {
            $map[$r->tanggal] = (float) $r->total_harian;
        }
        return $map;
    }

    private static ?bool $hasBebanBelanjaTable = null;
    private static ?bool $hasSptMasaTable = null;

    /**
     * Helper: Query Beban Belanja Aktual dari tabel beban_belanja per tanggal.
     */
    private function queryBebanBelanjaByDateRange(string $startDate, string $endDate): array
    {
        $map = [];
        try {
            if (self::$hasBebanBelanjaTable === null) {
                self::$hasBebanBelanjaTable = Schema::hasTable('beban_belanja');
            }
            if (!self::$hasBebanBelanjaTable) {
                return $map;
            }
            $rows = DB::table('beban_belanja')
                ->whereNull('deleted_at')
                ->whereBetween(DB::raw('DATE(tanggal)'), [$startDate, $endDate])
                ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m-%d') as tanggal, SUM(COALESCE(nominal, 0)) as total_beban")
                ->groupBy(DB::raw("DATE_FORMAT(tanggal, '%Y-%m-%d')"))
                ->get();
            foreach ($rows as $r) {
                $map[$r->tanggal] = (float) $r->total_beban;
            }
        } catch (\Throwable $e) {}
        return $map;
    }

    /**
     * Helper: Query Beban SPT Masa yang SUDAH DIBAYARKAN (status = 'Lunas') per tanggal pembayaran.
     */
    private function queryBebanSptByDateRange(string $startDate, string $endDate): array
    {
        $map = [];
        try {
            if (self::$hasSptMasaTable === null) {
                self::$hasSptMasaTable = Schema::hasTable('spt_masa');
            }
            if (!self::$hasSptMasaTable) {
                return $map;
            }
            $rows = DB::table('spt_masa')
                ->whereNull('deleted_at')
                ->where('status', 'Lunas')
                ->whereNotIn('jenis_pajak', ['SPT Masa PPN', 'PPN Masa'])
                ->whereBetween(
                    DB::raw("COALESCE(DATE(tgl_bayar), STR_TO_DATE(CONCAT(masa_pajak_tahun, '-', LPAD(masa_pajak_bulan, 2, '0'), '-01'), '%Y-%m-%d'))"),
                    [$startDate, $endDate]
                )
                ->selectRaw("DATE_FORMAT(COALESCE(DATE(tgl_bayar), STR_TO_DATE(CONCAT(masa_pajak_tahun, '-', LPAD(masa_pajak_bulan, 2, '0'), '-01'), '%Y-%m-%d')), '%Y-%m-%d') as tanggal, SUM(COALESCE(nominal_pajak, 0)) as total_spt")
                ->groupBy('tanggal')
                ->get();
            foreach ($rows as $r) {
                $map[$r->tanggal] = (float) $r->total_spt;
            }
        } catch (\Throwable $e) {}
        return $map;
    }

    /**
     * Build complete Net Income breakdown for a list of dates (YYYY-MM-DD).
     */
    private function buildDailyNetIncomeDataset(array $dateList): array
    {
        if (empty($dateList)) {
            return [
                'categories' => [],
                'pendapatan' => [],
                'beban_belanja' => [],
                'beban_spt' => [],
                'pengeluaran' => [],
                'pendapatan_bersih' => [],
                'summary' => [
                    'total_pendapatan' => 0,
                    'total_beban_belanja' => 0,
                    'total_beban_spt' => 0,
                    'total_pengeluaran' => 0,
                    'pendapatan_bersih' => 0,
                ],
            ];
        }

        $startDate = reset($dateList);
        $endDate = end($dateList);

        $pendapatanMap = $this->queryPendapatanByDateRange($startDate, $endDate);
        $belanjaMap = $this->queryBebanBelanjaByDateRange($startDate, $endDate);
        $sptMap = $this->queryBebanSptByDateRange($startDate, $endDate);

        $pendapatanArr = [];
        $belanjaArr = [];
        $sptArr = [];
        $pengeluaranArr = [];
        $bersihArr = [];

        foreach ($dateList as $d) {
            $inc = (float) ($pendapatanMap[$d] ?? 0);
            $bel = (float) ($belanjaMap[$d] ?? 0);
            $spt = (float) ($sptMap[$d] ?? 0);
            $exp = $bel + $spt;
            $net = $inc - $exp;

            $pendapatanArr[] = $inc;
            $belanjaArr[] = $bel;
            $sptArr[] = $spt;
            $pengeluaranArr[] = $exp;
            $bersihArr[] = $net;
        }

        $totalPendapatan = array_sum($pendapatanArr);
        $totalBelanja = array_sum($belanjaArr);
        $totalSpt = array_sum($sptArr);
        $totalPengeluaran = $totalBelanja + $totalSpt;
        $totalBersih = $totalPendapatan - $totalPengeluaran;

        return [
            'categories' => array_values($dateList),
            'pendapatan' => $pendapatanArr,
            'beban_belanja' => $belanjaArr,
            'beban_spt' => $sptArr,
            'pengeluaran' => $pengeluaranArr,
            'pendapatan_bersih' => $bersihArr,
            'summary' => [
                'total_pendapatan' => $totalPendapatan,
                'total_beban_belanja' => $totalBelanja,
                'total_beban_spt' => $totalSpt,
                'total_pengeluaran' => $totalPengeluaran,
                'pendapatan_bersih' => $totalBersih,
            ],
        ];
    }

    /**
     * Build complete Net Income breakdown for a target Year (grouped by month YYYY-MM).
     */
    private function buildMonthlyNetIncomeDataset(int $targetYear, int $maxMonth = 12): array
    {
        $startDate = sprintf('%04d-01-01', $targetYear);
        $endDate = Carbon::createFromDate($targetYear, $maxMonth, 1)->endOfMonth()->toDateString();

        $pendapatanDaily = $this->queryPendapatanByDateRange($startDate, $endDate);
        $belanjaDaily = $this->queryBebanBelanjaByDateRange($startDate, $endDate);
        $sptDaily = $this->queryBebanSptByDateRange($startDate, $endDate);

        $categories = [];
        $pendapatanMonthMap = [];
        $belanjaMonthMap = [];
        $sptMonthMap = [];

        for ($m = 1; $m <= $maxMonth; $m++) {
            $key = sprintf('%04d-%02d', $targetYear, $m);
            $categories[] = $key;
            $pendapatanMonthMap[$key] = 0.0;
            $belanjaMonthMap[$key] = 0.0;
            $sptMonthMap[$key] = 0.0;
        }

        foreach ($pendapatanDaily as $dt => $val) {
            $ym = substr($dt, 0, 7);
            if (isset($pendapatanMonthMap[$ym])) {
                $pendapatanMonthMap[$ym] += $val;
            }
        }
        foreach ($belanjaDaily as $dt => $val) {
            $ym = substr($dt, 0, 7);
            if (isset($belanjaMonthMap[$ym])) {
                $belanjaMonthMap[$ym] += $val;
            }
        }
        foreach ($sptDaily as $dt => $val) {
            $ym = substr($dt, 0, 7);
            if (isset($sptMonthMap[$ym])) {
                $sptMonthMap[$ym] += $val;
            }
        }

        $pendapatanArr = [];
        $belanjaArr = [];
        $sptArr = [];
        $pengeluaranArr = [];
        $bersihArr = [];

        foreach ($categories as $ym) {
            $inc = (float) $pendapatanMonthMap[$ym];
            $bel = (float) $belanjaMonthMap[$ym];
            $spt = (float) $sptMonthMap[$ym];
            $exp = $bel + $spt;
            $net = $inc - $exp;

            $pendapatanArr[] = $inc;
            $belanjaArr[] = $bel;
            $sptArr[] = $spt;
            $pengeluaranArr[] = $exp;
            $bersihArr[] = $net;
        }

        $totalPendapatan = array_sum($pendapatanArr);
        $totalBelanja = array_sum($belanjaArr);
        $totalSpt = array_sum($sptArr);
        $totalPengeluaran = $totalBelanja + $totalSpt;
        $totalBersih = $totalPendapatan - $totalPengeluaran;

        return [
            'categories' => $categories,
            'pendapatan' => $pendapatanArr,
            'beban_belanja' => $belanjaArr,
            'beban_spt' => $sptArr,
            'pengeluaran' => $pengeluaranArr,
            'pendapatan_bersih' => $bersihArr,
            'summary' => [
                'total_pendapatan' => $totalPendapatan,
                'total_beban_belanja' => $totalBelanja,
                'total_beban_spt' => $totalSpt,
                'total_pengeluaran' => $totalPengeluaran,
                'pendapatan_bersih' => $totalBersih,
            ],
        ];
    }

    /**
     * Precompute Net Income breakdown for all 5 default dashboard tabs (day, week, month, year, lastYear).
     */
    public function getNetIncomeBreakdownData(): array
    {
        $now = Carbon::now();
        $todayStr = $now->toDateString();

        // 1. Day (Hari Ini)
        $dayData = $this->buildDailyNetIncomeDataset([$todayStr]);

        // 2. Week (Minggu Ini: Senin s/d hari ini)
        $startOfWeek = $now->copy()->startOfWeek(Carbon::MONDAY);
        $weekDates = [];
        $cursor = $startOfWeek->copy();
        while ($cursor->lte($now)) {
            $weekDates[] = $cursor->toDateString();
            $cursor->addDay();
        }
        $weekData = $this->buildDailyNetIncomeDataset($weekDates);

        // 3. Month (Bulan Ini: Tgl 1 s/d hari ini)
        $monthDates = [];
        for ($d = 1; $d <= $now->day; $d++) {
            $monthDates[] = sprintf('%04d-%02d-%02d', $now->year, $now->month, $d);
        }
        $monthData = $this->buildDailyNetIncomeDataset($monthDates);

        // 4. Year (Tahun Ini: Jan s/d bulan berjalan)
        $yearData = $this->buildMonthlyNetIncomeDataset($now->year, $now->month);

        // 5. Last Year (Tahun Lalu: Jan s/d Des)
        $lastYearData = $this->buildMonthlyNetIncomeDataset($now->year - 1, 12);

        return [
            'day' => $dayData,
            'week' => $weekData,
            'month' => $monthData,
            'year' => $yearData,
            'lastYear' => $lastYearData,
        ];
    }


    /**
     * Hitung struktur status pembayaran (Terbayar, Belum Bayar, Batal) dan persentase
     * perubahan dibanding periode sebelumnya untuk rentang tanggal tertentu.
     */
    private function buildPaymentStatusStructure(string $startDate, string $endDate, ?string $prevStartDate = null, ?string $prevEndDate = null): array
    {
        $calcTotals = function (string $from, string $to): array {
            $invoices = PenjualanTokabe::whereBetween(DB::raw('DATE(tgl_penjualan)'), [$from, $to])->get();

            $moneyIn = 0.0;
            $remainNotPaid = 0.0;
            $canceledPaid = 0.0;

            foreach ($invoices as $inv) {
                $total = (float) ($inv->total_pembayaran ?? 0);
                $dp = (float) ($inv->dp ?? 0);

                if ($inv->status == 'Belum Lunas') {
                    $moneyIn += $dp;
                    $remainNotPaid += ($total - $dp);
                } elseif ($inv->status == 'Lunas') {
                    $moneyIn += $total;
                } else {
                    $canceledPaid += $total;
                }
            }

            return [$moneyIn, $remainNotPaid, $canceledPaid];
        };

        [$moneyIn, $remainNotPaid, $canceledPaid] = $calcTotals($startDate, $endDate);

        $preMoneyIn = 0.0;
        $preRemainNotPaid = 0.0;
        $preCanceledPaid = 0.0;
        if (!empty($prevStartDate) && !empty($prevEndDate)) {
            [$preMoneyIn, $preRemainNotPaid, $preCanceledPaid] = $calcTotals($prevStartDate, $prevEndDate);
        }

        $percentPaid = ($preMoneyIn != 0.0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0.0;
        $percentUnpaid = ($preRemainNotPaid != 0.0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0.0;
        $percentCanceled = ($preCanceledPaid != 0.0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0.0;

        return [
            'datas' => [$moneyIn, $remainNotPaid, $canceledPaid],
            'percent_paid' => number_format($percentPaid, 2, '.', ''),
            'percent_unpaid' => number_format($percentUnpaid, 2, '.', ''),
            'percent_canceled' => number_format($percentCanceled, 2, '.', ''),
            'total' => $moneyIn + $remainNotPaid + $canceledPaid,
        ];
    }

    public function getPaymentChartDataAjax(Request $request)
    {
        Carbon::setLocale('id');

        $filterType = $request->input('filter_type', 'date'); // 'date', 'month', 'year', 'range'
        $date = $request->input('date');
        $month = (int)$request->input('month');
        $year = (int)$request->input('year');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($filterType === 'range' && !empty($startDate) && !empty($endDate)) {
            $startObj = Carbon::parse($startDate);
            $endObj = Carbon::parse($endDate);
            $periodLabel = 'Rentang ' . $startObj->format('d/m/Y') . ' - ' . $endObj->format('d/m/Y');
            $dateList = [];
            $cursor = $startObj->copy();
            while ($cursor->lte($endObj) && count($dateList) <= 366) {
                $dateList[] = $cursor->toDateString();
                $cursor->addDay();
            }
            $dataset = $this->buildDailyNetIncomeDataset($dateList);

            $rangeDays = max(1, $startObj->diffInDays($endObj) + 1);
            $prevEndObj = $startObj->copy()->subDay();
            $prevStartObj = $prevEndObj->copy()->subDays($rangeDays - 1);
            $paymentStatus = $this->buildPaymentStatusStructure(
                $startObj->toDateString(),
                $endObj->toDateString(),
                $prevStartObj->toDateString(),
                $prevEndObj->toDateString()
            );

            return response()->json([
                'status' => 'success',
                'filter_type' => 'range',
                'period_label' => $periodLabel,
                'payment_status' => $paymentStatus,
                'data' => array_merge($dataset, [
                    'dates' => $dataset['categories'],
                    'totals' => $dataset['pendapatan'],
                    'total_transaksi' => $dataset['summary']['total_pendapatan'],
                ]),
            ]);
        } elseif ($filterType === 'date' && !empty($date)) {
            $dateObj = Carbon::parse($date);
            $periodLabel = 'Tanggal ' . $dateObj->copy()->locale('id')->isoFormat('D MMMM YYYY');
            $cleanDate = $dateObj->toDateString();
            $prevDate = $dateObj->copy()->subDay()->toDateString();
            $dataset = $this->buildDailyNetIncomeDataset([$cleanDate]);
            $paymentStatus = $this->buildPaymentStatusStructure($cleanDate, $cleanDate, $prevDate, $prevDate);

            return response()->json([
                'status' => 'success',
                'filter_type' => 'date',
                'period_label' => $periodLabel,
                'payment_status' => $paymentStatus,
                'data' => array_merge($dataset, [
                    'hours' => [$cleanDate],
                    'totals' => $dataset['pendapatan'],
                    'total_transaksi' => $dataset['summary']['total_pendapatan'],
                    'formatted_total' => 'Rp. ' . number_format($dataset['summary']['total_pendapatan'], 0, ',', '.'),
                ]),
            ]);
        } elseif ($filterType === 'month' && !empty($month) && !empty($year)) {
            $monthStartObj = Carbon::createFromDate($year, $month, 1);
            $periodLabel = 'Bulan ' . $monthStartObj->copy()->locale('id')->isoFormat('MMMM YYYY');
            $now = Carbon::now();
            if ($year === $now->year && $month === $now->month) {
                $daysInMonth = $now->day;
            } else {
                $daysInMonth = $monthStartObj->daysInMonth;
            }

            $dateList = [];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateList[] = sprintf('%04d-%02d-%02d', $year, $month, $d);
            }
            $dataset = $this->buildDailyNetIncomeDataset($dateList);
            $totalsByDate = [];
            foreach ($dataset['categories'] as $idx => $dt) {
                $totalsByDate[$dt] = $dataset['pendapatan'][$idx] ?? 0;
            }

            $monthStartStr = $monthStartObj->copy()->startOfMonth()->toDateString();
            $monthEndStr = $monthStartObj->copy()->endOfMonth()->toDateString();
            $prevMonthStartStr = $monthStartObj->copy()->subMonth()->startOfMonth()->toDateString();
            $prevMonthEndStr = $monthStartObj->copy()->subMonth()->endOfMonth()->toDateString();
            $paymentStatus = $this->buildPaymentStatusStructure(
                $monthStartStr,
                $monthEndStr,
                $prevMonthStartStr,
                $prevMonthEndStr
            );

            return response()->json([
                'status' => 'success',
                'filter_type' => 'month',
                'period_label' => $periodLabel,
                'payment_status' => $paymentStatus,
                'data' => array_merge($dataset, [
                    'year' => $year,
                    'month' => sprintf('%02d', $month),
                    'days_in_month' => $daysInMonth,
                    'totals_by_date' => $totalsByDate,
                ]),
            ]);
        } elseif ($filterType === 'year' && !empty($year)) {
            $periodLabel = 'Tahun ' . $year;
            $now = Carbon::now();
            $maxMonth = ($year === $now->year) ? $now->month : 12;
            $dataset = $this->buildMonthlyNetIncomeDataset($year, $maxMonth);

            $totalsByMonth = [];
            foreach ($dataset['categories'] as $idx => $ym) {
                $mNum = (int) substr($ym, 5, 2);
                $totalsByMonth[$mNum] = $dataset['pendapatan'][$idx] ?? 0;
            }

            $yearStartStr = sprintf('%04d-01-01', $year);
            $yearEndStr = sprintf('%04d-12-31', $year);
            $prevYearStartStr = sprintf('%04d-01-01', $year - 1);
            $prevYearEndStr = sprintf('%04d-12-31', $year - 1);
            $paymentStatus = $this->buildPaymentStatusStructure(
                $yearStartStr,
                $yearEndStr,
                $prevYearStartStr,
                $prevYearEndStr
            );

            return response()->json([
                'status' => 'success',
                'filter_type' => 'year',
                'period_label' => $periodLabel,
                'payment_status' => $paymentStatus,
                'data' => array_merge($dataset, [
                    'year' => $year,
                    'is_current_year' => ($year === $now->year),
                    'current_month' => $now->month,
                    'current_date' => $now->day,
                    'totals_by_month' => $totalsByMonth,
                ]),
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Parameter tidak valid']);
    }

    public function getPenjualan()
    {
        try {
            $sql = "SELECT
                jam_penjualan,
                SUM(kas_masuk) AS total_perjam
            FROM (
                SELECT
                    nomor_invoice,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d %H:%i') AS jam_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS kas_masuk
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND DATE(tgl_penjualan) = CURDATE()
                GROUP BY nomor_invoice
            ) AS dedup
            GROUP BY jam_penjualan
            ORDER BY jam_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $jam_penjualan = [];
                $total_perjam = [];
                foreach ($results as $row) {
                    $datetime = date('H:i', strtotime($row->jam_penjualan));
                    $datetime_with_offset = date('Y-m-d H:i', strtotime($datetime . ' +7 hours'));
                    $jam_penjualan[] = $datetime_with_offset;
                    $total_perjam[] = (float) $row->total_perjam;
                }
                return [
                    'jamPenjualan' => $jam_penjualan,
                    'totalPerjam' => $total_perjam,
                ];
            } else {
                return [
                    'jamPenjualan' => [],
                    'totalPerjam' => [],
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error in getPerjam: ' . $e->getMessage());
            return [
                'jamPenjualan' => [],
                'totalPerjam' => [],
            ];
        }
    }

    public function getDataPenjualan()
    {
        try {
            $sql = "SELECT
                tanggal_penjualan,
                bulan_penjualan,
                SUM(total_harian) AS total_harian,
                SUM(total_bulanan) AS total_bulanan
            FROM (
                SELECT
                    nomor_invoice,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS tanggal_penjualan,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS bulan_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS total_harian,
                    CASE WHEN MONTH(MAX(tgl_penjualan)) = MONTH(NOW()) AND YEAR(MAX(tgl_penjualan)) = YEAR(NOW()) THEN
                        MAX(CASE
                            WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                            WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                            ELSE 0
                        END)
                    ELSE 0 END AS total_bulanan
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND MONTH(tgl_penjualan) = MONTH(NOW())
                AND YEAR(tgl_penjualan) = YEAR(NOW())
                GROUP BY nomor_invoice
            ) AS subquery
            GROUP BY tanggal_penjualan, bulan_penjualan
            ORDER BY tanggal_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $bulan_penjualan = [];
                $tanggal_penjualan = [];
                $total_harian = [];
                $total_bulanan = [];

                foreach ($results as $row) {
                    $tanggal_penjualan[] = $row->bulan_penjualan;
                    $total_harian[] = (float) $row->total_harian;
                    $total_bulanan[] = (float) $row->total_bulanan;
                }

                return [
                    'bulanPenjualan' => $bulan_penjualan,
                    'tanggalPenjualan' => $tanggal_penjualan,
                    'totalHarian' => $total_harian,
                    'totalBulanan' => $total_bulanan,
                ];
            } else {
                return [
                    'bulanPenjualan' => [],
                    'tanggalPenjualan' => [],
                    'totalHarian' => [],
                    'totalBulanan' => [],
                ];
            }
        } catch (\PDOException $e) {
            return 'Error';
        }
    }

    public function getDataPenjualanLastYear()
    {
        try {
            $sql = "SELECT
                tanggal_penjualan,
                bulan_penjualan,
                SUM(total_harian) AS total_harian,
                SUM(total_bulanan) AS total_bulanan
            FROM (
                SELECT
                    nomor_invoice,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS tanggal_penjualan,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS bulan_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS total_harian,
                    CASE WHEN MONTH(MAX(tgl_penjualan)) <= MONTH(NOW()) AND YEAR(MAX(tgl_penjualan)) = YEAR(NOW()) - 1 THEN
                        MAX(CASE
                            WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                            WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                            ELSE 0
                        END)
                    ELSE 0 END AS total_bulanan
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND MONTH(tgl_penjualan) <= MONTH(NOW())
                AND YEAR(tgl_penjualan) = YEAR(NOW()) - 1
                GROUP BY nomor_invoice
            ) AS subquery
            GROUP BY tanggal_penjualan, bulan_penjualan
            ORDER BY tanggal_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $tanggal_penjualan = [];
                $total_harian = [];
                $total_bulanan = [];

                foreach ($results as $row) {
                    $tanggal_penjualan[] = $row->bulan_penjualan;
                    $total_harian[] = (float) $row->total_harian;
                    $total_bulanan[] = (float) $row->total_bulanan;
                }

                return [
                    'tanggalPenjualanLastYear' => $tanggal_penjualan,
                    'totalHarianLastYear' => $total_harian,
                    'totalBulananLastYear' => $total_bulanan,
                ];
            } else {
                return [
                    'tanggalPenjualanLastYear' => [],
                    'totalHarianLastYear' => [],
                    'totalBulananLastYear' => [],
                ];
            }
        } catch (\PDOException $e) {
            return 'Error';
        }
    }

    public function getPerminggu()
    {
        try {
            $sql = "SELECT
                tanggal_penjualan,
                SUM(total_harian) AS total_harian
            FROM (
                SELECT
                    nomor_invoice,
                    DATE_FORMAT(MAX(tgl_penjualan), '%Y-%m-%d') AS tanggal_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS total_harian
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND tgl_penjualan >= DATE(NOW() - INTERVAL (DAYOFWEEK(NOW()) - 2) DAY)
                AND tgl_penjualan <= DATE(NOW() - INTERVAL (DAYOFWEEK(NOW()) - 8) DAY)
                GROUP BY nomor_invoice
            ) AS subquery
            GROUP BY tanggal_penjualan
            ORDER BY tanggal_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $tanggal_penjualan = [];
                $total_harian = [];

                foreach ($results as $row) {
                    $tanggal_penjualan[] = $row->tanggal_penjualan;
                    $total_harian[] = (float) $row->total_harian;
                }

                return [
                    'tanggalPenjualan' => $tanggal_penjualan,
                    'totalHarian' => $total_harian,
                ];
            } else {
                return [
                    'tanggalPenjualan' => [],
                    'totalHarian' => [],
                ];
            }
        } catch (\PDOException $e) {
            return 'Error';
        }
    }

    function getPerbulan()
    {
        try {
            $sql = "SELECT
                DATE_FORMAT(tgl_penjualan, '%Y-%m') AS bulan_penjualan,
                SUM(kas_masuk) AS total_bulanan
            FROM (
                SELECT
                    nomor_invoice,
                    MAX(tgl_penjualan) AS tgl_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS kas_masuk
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND YEAR(tgl_penjualan) = YEAR(NOW())
                GROUP BY nomor_invoice
            ) AS subquery
            GROUP BY DATE_FORMAT(tgl_penjualan, '%Y-%m')
            ORDER BY bulan_penjualan DESC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $bulan_penjualan = [];
                $total_bulanan = [];

                foreach ($results as $row) {
                    $bulan_penjualan[] = $row->bulan_penjualan;
                    $total_bulanan[] = (float) $row->total_bulanan;
                }

                return [
                    'bulanPenjualan' => $bulan_penjualan,
                    'totalBulanan' => $total_bulanan,
                ];
            } else {
                return [
                    'bulanPenjualan' => [],
                    'totalBulanan' => [],
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error in getPerbulan: ' . $e->getMessage());
            return [
                'bulanPenjualan' => [],
                'totalBulanan' => [],
            ];
        }
    }
    
    function getPerbulanLastYear()
    {
        try {
            $sql = "SELECT
                DATE_FORMAT(tgl_penjualan, '%Y-%m') AS bulan_penjualan,
                SUM(kas_masuk) AS total_bulanan
            FROM (
                SELECT
                    nomor_invoice,
                    MAX(tgl_penjualan) AS tgl_penjualan,
                    MAX(CASE
                        WHEN status = 'Lunas' THEN COALESCE(total_pembayaran, 0)
                        WHEN status = 'Belum Lunas' THEN COALESCE(dp, 0)
                        ELSE 0
                    END) AS kas_masuk
                FROM penjualan_tokabe
                WHERE jenis_pembayaran <> 'PO'
                AND status <> 'Batal'
                AND deleted_at IS NULL
                AND YEAR(tgl_penjualan) = YEAR(NOW()) - 1
                GROUP BY nomor_invoice
            ) AS subquery
            GROUP BY DATE_FORMAT(tgl_penjualan, '%Y-%m')
            ORDER BY bulan_penjualan ASC";

            $results = DB::select($sql);

            if (!empty($results)) {
                $bulan_penjualan_last_year = [];
                $total_bulanan_last_year = [];

                foreach ($results as $row) {
                    $bulan_penjualan_last_year[] = $row->bulan_penjualan;
                    $total_bulanan_last_year[] = (float) $row->total_bulanan;
                }

                return [
                    'bulanPenjualanLastYear' => $bulan_penjualan_last_year,
                    'totalBulananLastYear' => $total_bulanan_last_year,
                ];
            } else {
                return [
                    'bulanPenjualanLastYear' => [],
                    'totalBulananLastYear' => [],
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error in getPerbulanLastYear: ' . $e->getMessage());
            return [
                'bulanPenjualanLastYear' => [],
                'totalBulananLastYear' => [],
            ];
        }
    }

    function getTotalPerMinggu()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->startOfWeek()->isoFormat('YYYY-MM-DD');
        $endDate = $today->endOfWeek()->isoFormat('YYYY-MM-DD');
        $previousWeekStart = $today->subWeek()->startOfWeek()->isoFormat('YYYY-MM-DD');
        $previousWeekEnd = $today->endOfWeek()->isoFormat('YYYY-MM-DD');

        $invoice = PenjualanTokabe::whereBetween('tgl_penjualan', [$startDate, $endDate])->get();
        $previousInv = PenjualanTokabe::whereBetween('tgl_penjualan', [$previousWeekStart, $previousWeekEnd])->get();
        $penjualanInvoice = $invoice->sum('total_pembayaran');
        $bayar = [];
        $blmBayar = [];
        $btlBayar = [];
        $preBayar = [];
        $preBlmBayar = [];
        $preBtlBayar = [];
        foreach ($invoice as $inv) {

            if ($inv->status == 'Belum Lunas') {
                $bayar[] = $inv->dp;
                $blmBayar[] = $inv->total_pembayaran - $inv->dp;
            } elseif ($inv->status == 'Lunas') {
                $bayar[] = $inv->total_pembayaran;
            } else {
                $btlBayar[] = $inv->total_pembayaran;
            }
        }
        foreach ($previousInv as $preinv) {
            if ($preinv->status == 'Belum Lunas') {
                $preBayar[] = $preinv->dp;
                $preBlmBayar[] = $preinv->total_pembayaran - $preinv->dp;
            } elseif ($preinv->status == 'Lunas') {
                $preBayar[] = $preinv->total_pembayaran;
            } else {
                $preBtlBayar[] = $preinv->total_pembayaran;
            }
        }
        $moneyIn = array_sum($bayar);
        $remainNotPaid = array_sum($blmBayar);
        $canceledPaid = array_sum($btlBayar);
        $preMoneyIn = array_sum($preBayar);
        $preRemainNotPaid = array_sum($preBlmBayar);
        $preCanceledPaid = array_sum($preBtlBayar);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = ($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0;
        // return [$canceledPaid, $preCanceledPaid, $moneyInIncreasePercentage, $canceledPaidIncreasePercentage, $remainNotPaidDecreasePercentage];
        // return [$moneyIn, $remainNotPaid, $canceledPaid];
        return [
            'weekDatas' => $datas,
            'weekIn' => $moneyInIncreasePercentage,
            'weekNotPaid' => $remainNotPaidDecreasePercentage,
            'weekCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    function getTotalPerBulan()
    {
        Carbon::setLocale('id');
        $today = Carbon::now()->addHours(7);

        $startDate = $today->startOfMonth()->isoFormat('YYYY-MM-DD');
        $endDate = $today->endOfMonth()->isoFormat('YYYY-MM-DD');
        $previousMonthStart = $today->subMonth()->startOfMonth()->isoFormat('YYYY-MM-DD');
        $previousMonthEnd = $today->endOfMonth()->isoFormat('YYYY-MM-DD');
        $invoice = PenjualanTokabe::whereBetween('tgl_penjualan', [$startDate, $endDate])->get();

        $invoicetest = PenjualanTokabe::where('tgl_penjualan', $endDate)->get();
        // dd($invoicetest);

        $previousInv = PenjualanTokabe::whereBetween('tgl_penjualan', [$previousMonthStart, $previousMonthEnd])->get();
        // $penjualanInvoice = $invoice->sum('total_pembayaran');
        $bayar = [];
        $blmBayar = [];
        $btlBayar = [];
        $preBayar = [];
        $preBlmBayar = [];
        $preBtlBayar = [];

        foreach ($invoice as $inv) {
            if ($inv->status == 'Belum Lunas') {
                $bayar[] = $inv->dp;
                $blmBayar[] = $inv->total_pembayaran - $inv->dp;
            } elseif ($inv->status == 'Lunas') {
                $bayar[] = $inv->total_pembayaran;
            } else {
                $btlBayar[] = $inv->total_pembayaran;
            }
        }

        foreach ($previousInv as $preinv) {
            if ($preinv->status == 'Belum Lunas') {
                $preBayar[] = $preinv->dp;
                $preBlmBayar[] = $preinv->total_pembayaran - $preinv->dp;
            } elseif ($preinv->status == 'Lunas') {
                $preBayar[] = $preinv->total_pembayaran;
            } else {
                $preBtlBayar[] = $preinv->total_pembayaran;
            }
        }


        $moneyIn = array_sum($bayar);
        $remainNotPaid = array_sum($blmBayar);
        $canceledPaid = array_sum($btlBayar);
        $preMoneyIn = array_sum($preBayar);
        $preRemainNotPaid = array_sum($preBlmBayar);
        $preCanceledPaid = array_sum($preBtlBayar);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);

        return [
            'monthDatas' => $datas,
            'monthIn' => $moneyInIncreasePercentage,
            'monthNotPaid' => $remainNotPaidDecreasePercentage,
            'monthCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    function getTotalPerTahun()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->startOfYear()->isoFormat('YYYY-MM-DD');
        $endDate = $today->endOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearStart = $today->subYear()->startOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearEnd = $today->endOfYear()->isoFormat('YYYY-MM-DD');

        $invoice = PenjualanTokabe::whereBetween('tgl_penjualan', [$startDate, $endDate])->get();
        $previousInv = PenjualanTokabe::whereBetween('tgl_penjualan', [$previousYearStart, $previousYearEnd])->get();
        $penjualanInvoice = $invoice->sum('total_pembayaran');
        $bayar = [];
        $blmBayar = [];
        $btlBayar = [];
        $preBayar = [];
        $preBlmBayar = [];
        $preBtlBayar = [];

        foreach ($invoice as $inv) {
            if ($inv->status == 'Belum Lunas') {
                $bayar[] = $inv->dp;
                $blmBayar[] = $inv->total_pembayaran - $inv->dp;
            } elseif ($inv->status == 'Lunas') {
                $bayar[] = $inv->total_pembayaran;
            } else {
                $btlBayar[] = $inv->total_pembayaran;
            }
        }

        foreach ($previousInv as $preinv) {
            if ($preinv->status == 'Belum Lunas') {
                $preBayar[] = $preinv->dp;
                $preBlmBayar[] = $preinv->total_pembayaran - $preinv->dp;
            } elseif ($preinv->status == 'Lunas') {
                $preBayar[] = $preinv->total_pembayaran;
            } else {
                $preBtlBayar[] = $preinv->total_pembayaran;
            }
        }

        $moneyIn = array_sum($bayar);
        $remainNotPaid = array_sum($blmBayar);
        $canceledPaid = array_sum($btlBayar);
        $preMoneyIn = array_sum($preBayar);
        $preRemainNotPaid = array_sum($preBlmBayar);
        $preCanceledPaid = array_sum($preBtlBayar);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);
        // dd($canceledPaid, $preBtlBayar);
        return [
            'yearDatas' => $datas,
            'yearIn' => $moneyInIncreasePercentage,
            'yearNotPaid' => $remainNotPaidDecreasePercentage,
            'yearCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    function getTotalPerTahunLalu()
    {
        Carbon::setLocale('id');
        $today = Carbon::now();
        $startDate = $today->copy()->subYear()->startOfYear()->isoFormat('YYYY-MM-DD');
        $endDate = $today->copy()->subYear()->endOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearStart = $today->copy()->subYears(2)->startOfYear()->isoFormat('YYYY-MM-DD');
        $previousYearEnd = $today->copy()->subYears(2)->endOfYear()->isoFormat('YYYY-MM-DD');

        $invoice = PenjualanTokabe::whereBetween('tgl_penjualan', [$startDate, $endDate])->get();
        $previousInv = PenjualanTokabe::whereBetween('tgl_penjualan', [$previousYearStart, $previousYearEnd])->get();

        $bayar = [];
        $blmBayar = [];
        $btlBayar = [];
        $preBayar = [];
        $preBlmBayar = [];
        $preBtlBayar = [];

        foreach ($invoice as $inv) {
            if ($inv->status == 'Belum Lunas') {
                $bayar[] = $inv->dp;
                $blmBayar[] = $inv->total_pembayaran - $inv->dp;
            } elseif ($inv->status == 'Lunas') {
                $bayar[] = $inv->total_pembayaran;
            } else {
                $btlBayar[] = $inv->total_pembayaran;
            }
        }

        foreach ($previousInv as $preinv) {
            if ($preinv->status == 'Belum Lunas') {
                $preBayar[] = $preinv->dp;
                $preBlmBayar[] = $preinv->total_pembayaran - $preinv->dp;
            } elseif ($preinv->status == 'Lunas') {
                $preBayar[] = $preinv->total_pembayaran;
            } else {
                $preBtlBayar[] = $preinv->total_pembayaran;
            }
        }

        $moneyIn = array_sum($bayar);
        $remainNotPaid = array_sum($blmBayar);
        $canceledPaid = array_sum($btlBayar);
        $preMoneyIn = array_sum($preBayar);
        $preRemainNotPaid = array_sum($preBlmBayar);
        $preCanceledPaid = array_sum($preBtlBayar);

        $datas = [$moneyIn, $remainNotPaid, $canceledPaid];

        $moneyInIncreasePercentage = number_format((($preMoneyIn != 0) ? (($moneyIn - $preMoneyIn) / $preMoneyIn) * 100 : 0), 2);
        $remainNotPaidDecreasePercentage = number_format((($preRemainNotPaid != 0) ? (($preRemainNotPaid - $remainNotPaid) / $preRemainNotPaid) * 100 : 0), 2);
        $canceledPaidIncreasePercentage = number_format((($preCanceledPaid != 0) ? (($canceledPaid - $preCanceledPaid) / $preCanceledPaid) * 100 : 0), 2);

        return [
            'lastYearDatas' => $datas,
            'lastYearIn' => $moneyInIncreasePercentage,
            'lastYearNotPaid' => $remainNotPaidDecreasePercentage,
            'lastYearCanceled' => $canceledPaidIncreasePercentage,
        ];
    }

    /**
     * Ringkasan & kepatuhan perpajakan bulan berjalan + estimasi margin & top 3 kategori beban.
     * Aman untuk stdClass dari DB::table() (menggunakan static helper PenjualanTokabe).
     */
    private function getTaxComplianceSummary(?int $selectedMonth = null, ?int $selectedYear = null): array
    {
        Carbon::setLocale('id');
        $now = Carbon::now();
        $monthNow = $selectedMonth;
        $yearNow = $selectedYear ?: $now->year;

        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodeLabel = $monthNow !== null
            ? (($bulanNames[$monthNow] ?? $monthNow) . ' ' . $yearNow)
            : ('Semua Bulan ' . $yearNow);

        $summary = [
            'periode_label' => $periodeLabel,
            'tahun' => $yearNow,
            'ppn_keluaran_sendiri' => 0.0,
            'ppn_keluaran_wapu' => 0.0,
            'pph23_customer' => 0.0,
            'ppn_masukan_kredit' => 0.0,
            'ppn_masukan_non_kredit' => 0.0,
            'pph23_vendor' => 0.0,
            'estimasi_ppn_selisih' => 0.0,
            'estimasi_ppn_status' => 'Nihil',
            'inv_belum_faktur_pajak' => 0,
            'inv_belum_bupot_pph' => 0,
            'spt_terlambat_count' => 0,
            'spt_belum_bayar_count' => 0,
            'spt_belum_bayar_nominal' => 0.0,
            'omzet_dpp_bulan' => 0.0,
            'hpp_pembelian_bulan' => 0.0,
            'beban_ops_bulan' => 0.0,
            'estimasi_laba_bulan' => 0.0,
            'margin_persen' => 0.0,
            'top_beban_kategori' => [],
            'ppn_keluaran_list' => [],
            'ppn_masukan_list' => [],
            'pph23_customer_list' => [],
            'pph23_vendor_list' => [],
            'inv_belum_faktur_list' => [],
            'inv_belum_bupot_list' => [],
            'spt_belum_bayar_list' => [],
        ];

        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        // 1. PPN Keluaran, PPh 23 Customer, & Omzet DPP bulan berjalan
        try {
            $invoices = DB::table('penjualan_tokabe')
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '<>', 'Batal');
                })
                ->where(function ($q) {
                    $q->whereNull('jenis_pembayaran')->orWhere('jenis_pembayaran', '<>', 'PO');
                })
                ->whereYear('tgl_penjualan', $yearNow)
                ->when($monthNow !== null, fn ($q) => $q->whereMonth('tgl_penjualan', $monthNow))
                ->select(
                    'id',
                    'nomor_invoice',
                    'tgl_penjualan',
                    'customer',
                    'total_harga',
                    'total_pembayaran',
                    'ppn',
                    'pph',
                    'diskon',
                    'potongan',
                    'kode_ppn',
                    'biaya_express',
                    'ongkir',
                    'is_telkomsel',
                    'is_custom'
                )
                ->orderByDesc('tgl_penjualan')
                ->get();

            foreach ($invoices as $inv) {
                $totalHarga = (float) ($inv->total_harga ?? 0);
                $summary['omzet_dpp_bulan'] += $totalHarga;
                $tglLabel = !empty($inv->tgl_penjualan) ? Carbon::parse($inv->tgl_penjualan)->format('d M Y') : '-';
                $editUrl = !empty($inv->is_telkomsel)
                    ? route('edit.inv.telkomsel', $inv->id)
                    : route('edit.inv.tkb', $inv->id);

                $ppnPct = (float) ($inv->ppn ?? 0);
                if ($ppnPct > 0) {
                    $ppnNom = round($totalHarga * $ppnPct / 100);
                    $effKode = trim((string) ($inv->kode_ppn ?? ''));
                    if ($effKode === '' && !empty($inv->is_telkomsel)) {
                        $effKode = '03';
                    }
                    $checkObj = (object) ['ppn' => $ppnPct, 'kode_ppn' => $effKode];
                    $isWapu = PenjualanTokabe::isWapuInvoice($checkObj);
                    if ($isWapu) {
                        $summary['ppn_keluaran_wapu'] += $ppnNom;
                    } else {
                        $summary['ppn_keluaran_sendiri'] += $ppnNom;
                    }
                    $summary['ppn_keluaran_list'][] = [
                        'id' => $inv->id,
                        'nomor_invoice' => $inv->nomor_invoice ?: ('#' . $inv->id),
                        'tanggal' => $tglLabel,
                        'customer' => trim((string) ($inv->customer ?? '')) ?: '-',
                        'kode_ppn' => $effKode ?: '01',
                        'is_wapu' => $isWapu,
                        'dpp' => $totalHarga,
                        'ppn_pct' => $ppnPct,
                        'ppn_nominal' => $ppnNom,
                        'edit_url' => $editUrl,
                    ];
                }

                $pphPct = (float) ($inv->pph ?? 0);
                if ($pphPct > 0) {
                    $pphNom = (float) PenjualanTokabe::calcPphNominal($inv);
                    $summary['pph23_customer'] += $pphNom;
                    $summary['pph23_customer_list'][] = [
                        'id' => $inv->id,
                        'nomor_invoice' => $inv->nomor_invoice ?: ('#' . $inv->id),
                        'tanggal' => $tglLabel,
                        'customer' => trim((string) ($inv->customer ?? '')) ?: '-',
                        'dpp' => $totalHarga,
                        'pph_pct' => $pphPct,
                        'pph_nominal' => $pphNom,
                        'edit_url' => $editUrl,
                    ];
                }
            }
        } catch (\Throwable $e) {}

        // 2. PPN Masukan, PPh 23 Vendor, & HPP Pembelian bulan berjalan
        try {
            $hasKreditCol = Schema::hasColumn('pembelian', 'is_ppn_kredit');
            $pembelianQuery = DB::table('pembelian')
                ->leftJoin('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                ->where(function ($q) {
                    $q->whereNull('pembelian.status')->orWhere('pembelian.status', '<>', 'Batal');
                })
                ->whereYear('pembelian.tanggal', $yearNow)
                ->when($monthNow !== null, fn ($q) => $q->whereMonth('pembelian.tanggal', $monthNow))
                ->orderByDesc('pembelian.tanggal');

            $cols = [
                'pembelian.id',
                'pembelian.id_vendor',
                'pembelian.nomor_inv',
                'pembelian.tanggal',
                'vendor.nama_vendor',
                'pembelian.jumlah_harga',
                'pembelian.ppn_nominal',
                'pembelian.pph_nominal',
                DB::raw('COALESCE((SELECT SUM(total) FROM pembelian_barang WHERE pembelian_barang.pembelian_id = pembelian.id), 0) as barang_subtotal'),
            ];
            if ($hasKreditCol) {
                $cols[] = 'pembelian.is_ppn_kredit';
            }
            $pembelians = $pembelianQuery->select($cols)->get();

            foreach ($pembelians as $p) {
                $ppnNom = (float) ($p->ppn_nominal ?? 0);
                $pphNom = (float) ($p->pph_nominal ?? 0);
                $jumlah = (float) ($p->jumlah_harga ?? 0);
                $barangSubtotal = (float) ($p->barang_subtotal ?? 0);
                $dppPembelian = $barangSubtotal > 0 ? $barangSubtotal : max(0, $jumlah - $ppnNom);
                $summary['hpp_pembelian_bulan'] += $dppPembelian;
                $tglLabel = !empty($p->tanggal) ? Carbon::parse($p->tanggal)->format('d M Y') : '-';
                $vendorUrl = !empty($p->id_vendor) ? route('pembelian.vendor.show', $p->id_vendor) : route('pembelian.index');

                if ($pphNom > 0) {
                    $summary['pph23_vendor'] += $pphNom;
                    $summary['pph23_vendor_list'][] = [
                        'vendor' => $p->nama_vendor ?: 'Vendor',
                        'nomor_inv' => $p->nomor_inv ?: '-',
                        'tanggal' => $tglLabel,
                        'pph_nominal' => $pphNom,
                        'vendor_url' => $vendorUrl,
                    ];
                }

                if ($ppnNom > 0) {
                    $isKredit = $hasKreditCol ? ((int) ($p->is_ppn_kredit ?? 1) === 1) : true;
                    if ($isKredit) {
                        $summary['ppn_masukan_kredit'] += $ppnNom;
                    } else {
                        $summary['ppn_masukan_non_kredit'] += $ppnNom;
                    }
                    $summary['ppn_masukan_list'][] = [
                        'vendor' => $p->nama_vendor ?: 'Vendor',
                        'nomor_inv' => $p->nomor_inv ?: '-',
                        'tanggal' => $tglLabel,
                        'is_kredit' => $isKredit,
                        'ppn_nominal' => $ppnNom,
                        'vendor_url' => $vendorUrl,
                    ];
                }
            }
        } catch (\Throwable $e) {}

        $selisihPpn = $summary['ppn_keluaran_sendiri'] - $summary['ppn_masukan_kredit'];
        $summary['estimasi_ppn_selisih'] = $selisihPpn;
        if ($selisihPpn > 0) {
            $summary['estimasi_ppn_status'] = 'Kurang Bayar';
        } elseif ($selisihPpn < 0) {
            $summary['estimasi_ppn_status'] = 'Lebih Bayar';
        } else {
            $summary['estimasi_ppn_status'] = 'Nihil';
        }

        // 3. Kepatuhan Dokumen Pajak (Tahun Berjalan) — daftar lengkap invoice
        try {
            $missingFpRows = DB::table('penjualan_tokabe')
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', '<>', 'Batal');
                })
                ->where(function ($q) {
                    $q->whereNull('jenis_pembayaran')->orWhere('jenis_pembayaran', '<>', 'PO');
                })
                ->whereYear('tgl_penjualan', $yearNow)
                ->when($monthNow !== null, fn ($q) => $q->whereMonth('tgl_penjualan', $monthNow))
                ->where('ppn', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('no_faktur_pajak')->orWhereRaw("TRIM(no_faktur_pajak) = ''");
                })
                ->select('id', 'nomor_invoice', 'tgl_penjualan', 'customer', 'total_harga', 'ppn', 'kode_ppn', 'is_telkomsel')
                ->orderByDesc('tgl_penjualan')
                ->get();

            foreach ($missingFpRows as $inv) {
                $totalHarga = (float) ($inv->total_harga ?? 0);
                $ppnPct = (float) ($inv->ppn ?? 0);
                $effKode = trim((string) ($inv->kode_ppn ?? ''));
                if ($effKode === '' && !empty($inv->is_telkomsel)) {
                    $effKode = '03';
                }
                $summary['inv_belum_faktur_list'][] = [
                    'id' => $inv->id,
                    'nomor_invoice' => $inv->nomor_invoice ?: ('#' . $inv->id),
                    'tanggal' => !empty($inv->tgl_penjualan) ? Carbon::parse($inv->tgl_penjualan)->format('d M Y') : '-',
                    'customer' => trim((string) ($inv->customer ?? '')) ?: '-',
                    'kode_ppn' => $effKode ?: '01',
                    'dpp' => $totalHarga,
                    'ppn_pct' => $ppnPct,
                    'ppn_nominal' => round($totalHarga * $ppnPct / 100),
                    'edit_url' => !empty($inv->is_telkomsel)
                        ? route('edit.inv.telkomsel', $inv->id)
                        : route('edit.inv.tkb', $inv->id),
                ];
            }
            $summary['inv_belum_faktur_pajak'] = count($summary['inv_belum_faktur_list']);
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasColumn('penjualan_tokabe', 'no_bukti_potong_pph')) {
                $missingBupotRows = DB::table('penjualan_tokabe')
                    ->whereNull('deleted_at')
                    ->where(function ($q) {
                        $q->whereNull('status')->orWhere('status', '<>', 'Batal');
                    })
                    ->where(function ($q) {
                        $q->whereNull('jenis_pembayaran')->orWhere('jenis_pembayaran', '<>', 'PO');
                    })
                    ->whereYear('tgl_penjualan', $yearNow)
                    ->when($monthNow !== null, fn ($q) => $q->whereMonth('tgl_penjualan', $monthNow))
                    ->where('pph', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('no_bukti_potong_pph')->orWhereRaw("TRIM(no_bukti_potong_pph) = ''");
                    })
                    ->select(
                        'id',
                        'nomor_invoice',
                        'tgl_penjualan',
                        'customer',
                        'total_harga',
                        'total_pembayaran',
                        'ppn',
                        'pph',
                        'diskon',
                        'potongan',
                        'kode_ppn',
                        'biaya_express',
                        'ongkir',
                        'is_telkomsel'
                    )
                    ->orderByDesc('tgl_penjualan')
                    ->get();

                foreach ($missingBupotRows as $inv) {
                    $summary['inv_belum_bupot_list'][] = [
                        'id' => $inv->id,
                        'nomor_invoice' => $inv->nomor_invoice ?: ('#' . $inv->id),
                        'tanggal' => !empty($inv->tgl_penjualan) ? Carbon::parse($inv->tgl_penjualan)->format('d M Y') : '-',
                        'customer' => trim((string) ($inv->customer ?? '')) ?: '-',
                        'dpp' => (float) ($inv->total_harga ?? 0),
                        'pph_pct' => (float) ($inv->pph ?? 0),
                        'pph_nominal' => (float) PenjualanTokabe::calcPphNominal($inv),
                        'edit_url' => !empty($inv->is_telkomsel)
                            ? route('edit.inv.telkomsel', $inv->id)
                            : route('edit.inv.tkb', $inv->id),
                    ];
                }
                $summary['inv_belum_bupot_pph'] = count($summary['inv_belum_bupot_list']);
            }
        } catch (\Throwable $e) {}

        // 4. Status SPT Masa (belum dibayar / terlambat) — daftar lengkap SPT
        try {
            if (Schema::hasTable('spt_masa')) {
                $today = Carbon::today();
                $unpaidSpts = DB::table('spt_masa')
                    ->whereNull('deleted_at')
                    ->where('masa_pajak_tahun', $yearNow)
                    ->whereIn('status', ['Belum Dibayar', 'Menunggu Pembayaran', 'Terlambat'])
                    ->select(
                        'id',
                        'nomor_spt',
                        'jenis_pajak',
                        'masa_pajak_bulan',
                        'masa_pajak_tahun',
                        'nomor_billing',
                        'tgl_jatuh_tempo',
                        'status',
                        'nominal_pajak'
                    )
                    ->orderBy('tgl_jatuh_tempo', 'asc')
                    ->get();

                $lateCount = 0;
                $unpaidTotal = 0.0;
                foreach ($unpaidSpts as $r) {
                    $nom = (float) ($r->nominal_pajak ?? 0);
                    $unpaidTotal += $nom;
                    if (($r->status ?? '') === 'Terlambat') {
                        $lateCount++;
                    }
                    $jtoCarbon = !empty($r->tgl_jatuh_tempo) ? Carbon::parse($r->tgl_jatuh_tempo)->startOfDay() : null;
                    $daysDiff = $jtoCarbon ? (int) $today->diffInDays($jtoCarbon, false) : null;
                    $bulanNum = (int) ($r->masa_pajak_bulan ?? 0);
                    $masaLabel = ($bulanNames[$bulanNum] ?? $bulanNum) . ' ' . ($r->masa_pajak_tahun ?? '');

                    $summary['spt_belum_bayar_list'][] = [
                        'id' => $r->id,
                        'nomor_spt' => $r->nomor_spt ?: ('#' . $r->id),
                        'jenis_pajak' => $r->jenis_pajak ?: '-',
                        'masa_label' => trim($masaLabel),
                        'nomor_billing' => $r->nomor_billing ?: '-',
                        'jto_label' => $jtoCarbon ? $jtoCarbon->format('d M Y') : '-',
                        'days_diff' => $daysDiff,
                        'status' => $r->status ?: '-',
                        'nominal_pajak' => $nom,
                        'url' => route('spt-masa.index', [
                            'jenis_pajak' => $r->jenis_pajak,
                            'masa_pajak_tahun' => $r->masa_pajak_tahun,
                            'masa_pajak_bulan' => $r->masa_pajak_bulan,
                        ]),
                    ];
                }

                $summary['spt_terlambat_count'] = $lateCount;
                $summary['spt_belum_bayar_count'] = count($summary['spt_belum_bayar_list']);
                $summary['spt_belum_bayar_nominal'] = $unpaidTotal;
            }
        } catch (\Throwable $e) {}

        // 5. Beban Operasional & Top 3 Kategori Beban bulan berjalan
        try {
            if (Schema::hasTable('beban_belanja')) {
                $summary['beban_ops_bulan'] = (float) DB::table('beban_belanja')
                    ->whereNull('deleted_at')
                    ->whereYear('tanggal', $yearNow)
                    ->when($monthNow !== null, fn ($q) => $q->whereMonth('tanggal', $monthNow))
                    ->sum('nominal');

                if (Schema::hasTable('kategori_beban')) {
                    $topRows = DB::table('beban_belanja')
                        ->join('kategori_beban', 'beban_belanja.kategori_id', '=', 'kategori_beban.id')
                        ->whereNull('beban_belanja.deleted_at')
                        ->whereYear('beban_belanja.tanggal', $yearNow)
                        ->when($monthNow !== null, fn ($q) => $q->whereMonth('beban_belanja.tanggal', $monthNow))
                        ->selectRaw('kategori_beban.nama_kategori, SUM(COALESCE(beban_belanja.nominal, 0)) as total_nominal')
                        ->groupBy('kategori_beban.id', 'kategori_beban.nama_kategori')
                        ->orderByDesc('total_nominal')
                        ->limit(3)
                        ->get();

                    $summary['top_beban_kategori'] = $topRows->map(function ($row) {
                        return [
                            'nama_kategori' => $row->nama_kategori ?: 'Lainnya',
                            'total_nominal' => (float) $row->total_nominal,
                        ];
                    })->values()->all();
                }
            }
        } catch (\Throwable $e) {}

        $laba = $summary['omzet_dpp_bulan'] - $summary['hpp_pembelian_bulan'] - $summary['beban_ops_bulan'];
        $summary['estimasi_laba_bulan'] = $laba;
        $summary['margin_persen'] = $summary['omzet_dpp_bulan'] > 0
            ? round(($laba / $summary['omzet_dpp_bulan']) * 100, 1)
            : 0.0;

        return $summary;
    }

    /**
     * Aging Piutang Customer (4 bucket + Top 5) & Jadwal Jatuh Tempo Tagihan Vendor + Sisa Anggaran.
     */
    private function getAgingAndVendorDueData(): array
    {
        $today = Carbon::today();
        $due14Limit = $today->copy()->addDays(14);

        $data = [
            'aging_buckets' => [
                'b0_30' => ['label' => '0–30 Hari', 'count' => 0, 'nominal' => 0.0],
                'b31_60' => ['label' => '31–60 Hari', 'count' => 0, 'nominal' => 0.0],
                'b61_90' => ['label' => '61–90 Hari', 'count' => 0, 'nominal' => 0.0],
                'b90_plus' => ['label' => '> 90 Hari', 'count' => 0, 'nominal' => 0.0],
            ],
            'aging_total_nominal' => 0.0,
            'aging_total_count' => 0,
            'top_customers' => [],
            'vendor_overdue_count' => 0,
            'vendor_overdue_nominal' => 0.0,
            'vendor_due14_count' => 0,
            'vendor_due14_nominal' => 0.0,
            'vendor_upcoming' => [],
            'total_sisa_anggaran' => 0.0,
        ];

        // 1. Aging Piutang Customer
        try {
            $unpaidInvoices = DB::table('penjualan_tokabe')
                ->whereNull('deleted_at')
                ->where('status', 'Belum Lunas')
                ->where('sisa_pembayaran', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('jenis_pembayaran')->orWhere('jenis_pembayaran', '<>', 'PO');
                })
                ->select('customer', 'tgl_penjualan', 'sisa_pembayaran')
                ->get();

            $customerMap = [];

            foreach ($unpaidInvoices as $inv) {
                $sisa = (float) ($inv->sisa_pembayaran ?? 0);
                if ($sisa <= 0) {
                    continue;
                }

                $days = 0;
                if (!empty($inv->tgl_penjualan)) {
                    $invDate = Carbon::parse($inv->tgl_penjualan)->startOfDay();
                    $days = max(0, $invDate->diffInDays($today, false));
                }

                if ($days <= 30) {
                    $bucketKey = 'b0_30';
                } elseif ($days <= 60) {
                    $bucketKey = 'b31_60';
                } elseif ($days <= 90) {
                    $bucketKey = 'b61_90';
                } else {
                    $bucketKey = 'b90_plus';
                }

                $data['aging_buckets'][$bucketKey]['count']++;
                $data['aging_buckets'][$bucketKey]['nominal'] += $sisa;
                $data['aging_total_count']++;
                $data['aging_total_nominal'] += $sisa;

                $custName = trim((string) ($inv->customer ?? ''));
                if ($custName === '') {
                    $custName = 'Tanpa Nama';
                }
                if (!isset($customerMap[$custName])) {
                    $customerMap[$custName] = [
                        'customer' => $custName,
                        'invoice_count' => 0,
                        'max_days' => 0,
                        'total_sisa' => 0.0,
                    ];
                }
                $customerMap[$custName]['invoice_count']++;
                $customerMap[$custName]['max_days'] = max($customerMap[$custName]['max_days'], (int) $days);
                $customerMap[$custName]['total_sisa'] += $sisa;
            }

            usort($customerMap, fn ($a, $b) => $b['total_sisa'] <=> $a['total_sisa']);
            $data['top_customers'] = array_values($customerMap);
        } catch (\Throwable $e) {}

        // 2. Jadwal Jatuh Tempo Tagihan Vendor
        try {
            $unpaidVendor = DB::table('pembelian')
                ->join('vendor', 'pembelian.id_vendor', '=', 'vendor.id')
                ->where('pembelian.status', '<>', 'Lunas')
                ->where('pembelian.status', '<>', 'Batal')
                ->where('pembelian.sisa', '>', 0)
                ->selectRaw("vendor.nama_vendor, pembelian.nomor_inv, pembelian.sisa, COALESCE(pembelian.tanggal_jto, pembelian.tgl_jto, pembelian.tanggal) as jto")
                ->orderByRaw("COALESCE(pembelian.tanggal_jto, pembelian.tgl_jto, pembelian.tanggal) ASC")
                ->get();

            foreach ($unpaidVendor as $row) {
                $sisa = (float) ($row->sisa ?? 0);
                $jtoDate = !empty($row->jto) ? Carbon::parse($row->jto)->startOfDay() : $today->copy();
                $daysDiff = $today->diffInDays($jtoDate, false); // negatif = overdue

                if ($jtoDate->lt($today)) {
                    $data['vendor_overdue_count']++;
                    $data['vendor_overdue_nominal'] += $sisa;
                } elseif ($jtoDate->lte($due14Limit)) {
                    $data['vendor_due14_count']++;
                    $data['vendor_due14_nominal'] += $sisa;
                }

                $data['vendor_upcoming'][] = [
                    'vendor' => $row->nama_vendor ?: 'Vendor',
                    'nomor_inv' => $row->nomor_inv ?: '-',
                    'jto' => $jtoDate->format('d M Y'),
                    'days_diff' => (int) $daysDiff,
                    'sisa' => $sisa,
                ];
            }
        } catch (\Throwable $e) {}

        // 3. Total Sisa Anggaran Aktif
        try {
            if (Schema::hasTable('budget')) {
                $data['total_sisa_anggaran'] = (float) DB::table('budget')
                    ->whereNull('deleted_at')
                    ->sum('anggaran');
            }
        } catch (\Throwable $e) {}

        return $data;
    }

    /**
     * Antrian Approval Pending untuk Pemilik / Developer (tanpa cache agar responsif).
     */
    private function getPendingApprovalsSummary(): array
    {
        if (!Auth::check() || !Auth::user()->isPemilikOrDev()) {
            return ['is_owner' => false, 'total' => 0, 'items' => []];
        }

        $invCount = 0;
        try {
            if (Schema::hasTable('invoice_approval_requests')) {
                $invCount += (int) DB::table('invoice_approval_requests')->where('status', 'Pending')->count();
            }
            if (Schema::hasTable('invoice_bulk_requests')) {
                $invCount += (int) DB::table('invoice_bulk_requests')->where('status', 'Pending')->count();
            }
        } catch (\Throwable $e) {}

        $pembelianCount = 0;
        try {
            if (Schema::hasTable('pembelian')) {
                $pembelianCount += (int) DB::table('pembelian')->where('approval', 'Pending')->count();
            }
            if (Schema::hasTable('pembelian_pembayaran')) {
                $pembelianCount += (int) DB::table('pembelian_pembayaran')->where('status_approval', 'Pending')->count();
            }
        } catch (\Throwable $e) {}

        $sptCount = 0;
        try {
            if (Schema::hasTable('spt_masa')) {
                $sptCount = (int) DB::table('spt_masa')
                    ->whereNull('deleted_at')
                    ->where(function ($q) {
                        $q->where('request_status', 'Pending')->orWhere('approval', 'Pending');
                    })
                    ->count();
            }
        } catch (\Throwable $e) {}

        $sphCount = 0;
        try {
            if (Schema::hasTable('sph')) {
                $sphCount = (int) DB::table('sph')->where('request_status', 'Pending')->count();
            }
        } catch (\Throwable $e) {}

        $splCount = 0;
        try {
            if (Schema::hasTable('spl')) {
                $splCount = (int) DB::table('spl')
                    ->whereNull('deleted_at')
                    ->where('request_status', 'Pending')
                    ->count();
            }
        } catch (\Throwable $e) {}

        $items = [
            ['label' => 'Invoice Keluar', 'count' => $invCount, 'url' => route('list_invoice_tokabe'), 'icon' => 'ri-file-list-3-line'],
            ['label' => 'Pembelian & Cicilan', 'count' => $pembelianCount, 'url' => route('pembelian.index'), 'icon' => 'ri-shopping-bag-3-line'],
            ['label' => 'SPT Masa', 'count' => $sptCount, 'url' => route('spt-masa.approval.page'), 'icon' => 'ri-scales-3-line'],
            ['label' => 'SPH', 'count' => $sphCount, 'url' => route('sph.index'), 'icon' => 'ri-mail-send-line'],
            ['label' => 'SPL', 'count' => $splCount, 'url' => route('spl.index'), 'icon' => 'ri-file-text-line'],
        ];

        $total = $invCount + $pembelianCount + $sptCount + $sphCount + $splCount;

        return [
            'is_owner' => true,
            'total' => $total,
            'items' => $items,
        ];
    }

    /**
     * Widget Top 10 Customer, Performa Sales (`nama_sales`), & Statistik SPH.
     */
    private function getCustomerSalesSphData(?int $selectedMonth, int $selectedYear): array
    {
        $now = Carbon::now();
        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodeLabel = $selectedMonth !== null
            ? (($bulanNames[$selectedMonth] ?? $selectedMonth) . ' ' . $selectedYear)
            : ('Semua Bulan ' . $selectedYear);

        $data = [
            'periode_label' => $periodeLabel,
            'total_omzet' => 0.0,
            'total_invoice_periode' => 0,
            'top_customers' => [],
            'order_by_breakdown' => [],
            'sales_by_name' => [],
            'admin_performance' => [],
            'sales_performance' => [],
            'sph_total' => 0,
            'sph_aktif' => 0,
            'sph_batal' => 0,
            'sph_pending' => 0,
            'spb_total' => 0,
            'spb_aktif' => 0,
            'spb_batal' => 0,
            'spj_total' => 0,
            'spl_total' => 0,
            'surat_total_periode' => 0,
            'recent_surat' => [],
            'recent_sph' => [],
        ];

        // 1. Top 10 Customer, Sumber Order (order_by), Nama Sales, & PIC Admin dari penjualan_tokabe
        try {
            $orderChannels = ['Procurement', 'WhatsApp', 'Sales'];
            if (Schema::hasTable('order')) {
                $dbChannels = DB::table('order')->pluck('order_by')->filter()->values()->all();
                foreach ($dbChannels as $ch) {
                    $chTrim = trim((string) $ch);
                    if ($chTrim !== '' && !in_array($chTrim, $orderChannels, true)) {
                        $orderChannels[] = $chTrim;
                    }
                }
            }

            $orderMap = [];
            foreach ($orderChannels as $ch) {
                $orderMap[$ch] = [
                    'channel' => $ch,
                    'invoice_count' => 0,
                    'lunas_count' => 0,
                    'total_omzet' => 0.0,
                ];
            }

            $rows = DB::table('penjualan_tokabe')
                ->leftJoin('users', 'penjualan_tokabe.admin', '=', 'users.id')
                ->whereNull('penjualan_tokabe.deleted_at')
                ->where(function ($q) {
                    $q->whereNull('penjualan_tokabe.status')->orWhere('penjualan_tokabe.status', '<>', 'Batal');
                })
                ->where(function ($q) {
                    $q->whereNull('penjualan_tokabe.jenis_pembayaran')->orWhere('penjualan_tokabe.jenis_pembayaran', '<>', 'PO');
                })
                ->whereYear('penjualan_tokabe.tgl_penjualan', $selectedYear)
                ->when($selectedMonth !== null, fn ($q) => $q->whereMonth('penjualan_tokabe.tgl_penjualan', $selectedMonth))
                ->select(
                    'penjualan_tokabe.customer',
                    'penjualan_tokabe.order_by',
                    'penjualan_tokabe.nama_sales',
                    'penjualan_tokabe.total_harga',
                    'penjualan_tokabe.status',
                    'users.nama as admin_nama'
                )
                ->get();

            $customerMap = [];
            $salesMap = [];
            $adminMap = [];
            $totalOmzet = 0.0;

            foreach ($rows as $row) {
                $omzet = (float) ($row->total_harga ?? 0);
                $isLunas = ($row->status ?? '') === 'Lunas';
                $totalOmzet += $omzet;
                $data['total_invoice_periode']++;

                // Customer
                $custKey = trim((string) ($row->customer ?? ''));
                if ($custKey === '') {
                    $custKey = 'Tanpa Nama';
                }
                if (!isset($customerMap[$custKey])) {
                    $customerMap[$custKey] = [
                        'customer' => $custKey,
                        'invoice_count' => 0,
                        'total_omzet' => 0.0,
                        'total_lunas' => 0.0,
                    ];
                }
                $customerMap[$custKey]['invoice_count']++;
                $customerMap[$custKey]['total_omzet'] += $omzet;
                if ($isLunas) {
                    $customerMap[$custKey]['total_lunas'] += $omzet;
                }

                // Order By normalization (Procurement, WhatsApp, Sales, dll.)
                $rawOrder = trim((string) ($row->order_by ?? ''));
                if ($rawOrder === '') {
                    $orderKey = 'Lainnya';
                } elseif (stripos($rawOrder, 'whatsapp') !== false) {
                    $orderKey = 'WhatsApp';
                } elseif (stripos($rawOrder, 'procurement') !== false) {
                    $orderKey = 'Procurement';
                } elseif (stripos($rawOrder, 'sales') !== false) {
                    $orderKey = 'Sales';
                } else {
                    $orderKey = $rawOrder;
                }
                if (!isset($orderMap[$orderKey])) {
                    $orderMap[$orderKey] = [
                        'channel' => $orderKey,
                        'invoice_count' => 0,
                        'lunas_count' => 0,
                        'total_omzet' => 0.0,
                    ];
                }
                $orderMap[$orderKey]['invoice_count']++;
                if ($isLunas) {
                    $orderMap[$orderKey]['lunas_count']++;
                }
                $orderMap[$orderKey]['total_omzet'] += $omzet;

                // Sales by name (hanya yang terisi valid)
                $salesKey = trim((string) ($row->nama_sales ?? ''));
                if ($salesKey !== '' && $salesKey !== '-') {
                    if (!isset($salesMap[$salesKey])) {
                        $salesMap[$salesKey] = [
                            'sales' => $salesKey,
                            'invoice_count' => 0,
                            'lunas_count' => 0,
                            'total_omzet' => 0.0,
                        ];
                    }
                    $salesMap[$salesKey]['invoice_count']++;
                    if ($isLunas) {
                        $salesMap[$salesKey]['lunas_count']++;
                    }
                    $salesMap[$salesKey]['total_omzet'] += $omzet;
                }

                // PIC / Admin
                $adminKey = trim((string) ($row->admin_nama ?? ''));
                if ($adminKey === '') {
                    $adminKey = 'Tanpa Admin';
                }
                if (!isset($adminMap[$adminKey])) {
                    $adminMap[$adminKey] = [
                        'admin' => $adminKey,
                        'invoice_count' => 0,
                        'lunas_count' => 0,
                        'total_omzet' => 0.0,
                    ];
                }
                $adminMap[$adminKey]['invoice_count']++;
                if ($isLunas) {
                    $adminMap[$adminKey]['lunas_count']++;
                }
                $adminMap[$adminKey]['total_omzet'] += $omzet;
            }

            $data['total_omzet'] = $totalOmzet;

            foreach ($customerMap as &$c) {
                $c['share_persen'] = $totalOmzet > 0 ? round(($c['total_omzet'] / $totalOmzet) * 100, 1) : 0.0;
            }
            unset($c);
            usort($customerMap, fn ($a, $b) => $b['total_omzet'] <=> $a['total_omzet']);
            $data['top_customers'] = array_slice(array_values($customerMap), 0, 10);

            foreach ($orderMap as &$o) {
                $o['share_persen'] = $totalOmzet > 0 ? round(($o['total_omzet'] / $totalOmzet) * 100, 1) : 0.0;
            }
            unset($o);
            usort($orderMap, function ($a, $b) {
                if ($b['total_omzet'] !== $a['total_omzet']) {
                    return $b['total_omzet'] <=> $a['total_omzet'];
                }
                return strcmp($a['channel'], $b['channel']);
            });
            $data['order_by_breakdown'] = array_values($orderMap);

            foreach ($salesMap as &$s) {
                $s['share_persen'] = $totalOmzet > 0 ? round(($s['total_omzet'] / $totalOmzet) * 100, 1) : 0.0;
            }
            unset($s);
            usort($salesMap, fn ($a, $b) => $b['total_omzet'] <=> $a['total_omzet']);
            $data['sales_by_name'] = array_values($salesMap);
            $data['sales_performance'] = $data['sales_by_name'];

            foreach ($adminMap as &$a) {
                $a['share_persen'] = $totalOmzet > 0 ? round(($a['total_omzet'] / $totalOmzet) * 100, 1) : 0.0;
            }
            unset($a);
            usort($adminMap, fn ($a, $b) => $b['total_omzet'] <=> $a['total_omzet']);
            $data['admin_performance'] = array_values($adminMap);
        } catch (\Throwable $e) {}

        // 2. Ringkasan 4 Jenis Surat (SPH, SPB, SPJ, SPL) — konsisten 100% mengikuti periode filter
        $recentSuratPool = [];

        // 2a. SPH (Surat Penawaran Harga)
        try {
            if (Schema::hasTable('sph')) {
                $hasSphStatus = Schema::hasColumn('sph', 'status');
                $hasSphReqStatus = Schema::hasColumn('sph', 'request_status');
                $sphCols = ['nomor_sph', 'tujuan_instansi', 'perihal'];
                $sphCols[] = DB::raw('COALESCE(tanggal_sph, DATE(created_at)) as ref_date');
                if ($hasSphStatus) $sphCols[] = 'status';
                if ($hasSphReqStatus) $sphCols[] = 'request_status';

                $sphRows = DB::table('sph')
                    ->whereRaw('YEAR(COALESCE(tanggal_sph, DATE(created_at))) = ?', [$selectedYear])
                    ->when($selectedMonth !== null, fn ($q) => $q->whereRaw('MONTH(COALESCE(tanggal_sph, DATE(created_at))) = ?', [$selectedMonth]))
                    ->select($sphCols)
                    ->orderByRaw('COALESCE(tanggal_sph, DATE(created_at)) DESC')
                    ->orderByDesc('id')
                    ->get();

                $data['sph_total'] = $sphRows->count();
                foreach ($sphRows as $sr) {
                    $st = $hasSphStatus ? (string) ($sr->status ?? 'Aktif') : 'Aktif';
                    if ($st === 'Batal') {
                        $data['sph_batal']++;
                    } else {
                        $data['sph_aktif']++;
                    }
                    if ($hasSphReqStatus && ($sr->request_status ?? '') === 'Pending') {
                        $data['sph_pending']++;
                    }
                    $refDate = !empty($sr->ref_date) ? Carbon::parse($sr->ref_date) : null;
                    $recentSuratPool[] = [
                        'tipe' => 'SPH',
                        'nomor' => $sr->nomor_sph ?: '-',
                        'tujuan' => trim((string) ($sr->tujuan_instansi ?? '')) ?: (trim((string) ($sr->perihal ?? '')) ?: '-'),
                        'tanggal' => $refDate ? $refDate->format('d M Y') : '-',
                        'sort_date' => $refDate ? $refDate->format('Y-m-d') : '0000-00-00',
                        'status' => $st,
                        'url' => route('sph.index'),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        // 2b. SPB (Surat Pengiriman Barang)
        try {
            if (Schema::hasTable('spb')) {
                $spbRows = DB::table('spb')
                    ->whereYear('created_at', $selectedYear)
                    ->when($selectedMonth !== null, fn ($q) => $q->whereMonth('created_at', $selectedMonth))
                    ->select('id', 'nama_spb', 'perusahaan', 'customer', 'status', 'created_at')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->get();

                $data['spb_total'] = $spbRows->count();
                foreach ($spbRows as $sr) {
                    $st = (string) ($sr->status ?? 'Aktif');
                    if ($st === 'Batal') {
                        $data['spb_batal']++;
                    } else {
                        $data['spb_aktif']++;
                    }
                    $refDate = !empty($sr->created_at) ? Carbon::parse($sr->created_at) : null;
                    $recentSuratPool[] = [
                        'tipe' => 'SPB',
                        'nomor' => 'SPB #' . $sr->id,
                        'tujuan' => trim((string) ($sr->perusahaan ?? '')) ?: (trim((string) ($sr->customer ?? '')) ?: '-'),
                        'tanggal' => $refDate ? $refDate->format('d M Y') : '-',
                        'sort_date' => $refDate ? $refDate->format('Y-m-d') : '0000-00-00',
                        'status' => $st,
                        'url' => route('daftar-spb'),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        // 2c. SPJ (Surat Perintah Jalan)
        try {
            if (Schema::hasTable('spj')) {
                $spjRows = DB::table('spj')
                    ->whereRaw('YEAR(COALESCE(tanggal_tugas, DATE(created_at))) = ?', [$selectedYear])
                    ->when($selectedMonth !== null, fn ($q) => $q->whereRaw('MONTH(COALESCE(tanggal_tugas, DATE(created_at))) = ?', [$selectedMonth]))
                    ->select('nomor_spj', 'perusahaan', 'tujuan', 'status', DB::raw('COALESCE(tanggal_tugas, DATE(created_at)) as ref_date'))
                    ->orderByRaw('COALESCE(tanggal_tugas, DATE(created_at)) DESC')
                    ->orderByDesc('id')
                    ->get();

                $data['spj_total'] = $spjRows->count();
                foreach ($spjRows as $sr) {
                    $refDate = !empty($sr->ref_date) ? Carbon::parse($sr->ref_date) : null;
                    $recentSuratPool[] = [
                        'tipe' => 'SPJ',
                        'nomor' => $sr->nomor_spj ?: '-',
                        'tujuan' => trim((string) ($sr->perusahaan ?? '')) ?: (trim((string) ($sr->tujuan ?? '')) ?: '-'),
                        'tanggal' => $refDate ? $refDate->format('d M Y') : '-',
                        'sort_date' => $refDate ? $refDate->format('Y-m-d') : '0000-00-00',
                        'status' => (string) ($sr->status ?? 'Aktif'),
                        'url' => route('spj.index'),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        // 2d. SPL (Surat Lainnya)
        try {
            if (Schema::hasTable('spl')) {
                $hasSplSoftDel = Schema::hasColumn('spl', 'deleted_at');
                $splQuery = DB::table('spl')
                    ->when($hasSplSoftDel, fn ($q) => $q->whereNull('deleted_at'))
                    ->whereRaw('YEAR(COALESCE(tanggal, DATE(created_at))) = ?', [$selectedYear])
                    ->when($selectedMonth !== null, fn ($q) => $q->whereRaw('MONTH(COALESCE(tanggal, DATE(created_at))) = ?', [$selectedMonth]))
                    ->select('nomor_spl', 'kepada_yth', 'hal', 'status', DB::raw('COALESCE(tanggal, DATE(created_at)) as ref_date'))
                    ->orderByRaw('COALESCE(tanggal, DATE(created_at)) DESC')
                    ->orderByDesc('id');

                $splRows = $splQuery->get();
                $data['spl_total'] = $splRows->count();
                foreach ($splRows as $sr) {
                    $refDate = !empty($sr->ref_date) ? Carbon::parse($sr->ref_date) : null;
                    $recentSuratPool[] = [
                        'tipe' => 'SPL',
                        'nomor' => $sr->nomor_spl ?: '-',
                        'tujuan' => trim((string) ($sr->kepada_yth ?? '')) ?: (trim((string) ($sr->hal ?? '')) ?: '-'),
                        'tanggal' => $refDate ? $refDate->format('d M Y') : '-',
                        'sort_date' => $refDate ? $refDate->format('Y-m-d') : '0000-00-00',
                        'status' => (string) ($sr->status ?? 'Aktif'),
                        'url' => route('spl.index'),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        $data['surat_total_periode'] = $data['sph_total'] + $data['spb_total'] + $data['spj_total'] + $data['spl_total'];
        usort($recentSuratPool, fn ($a, $b) => strcmp($b['sort_date'], $a['sort_date']));
        $data['recent_surat'] = array_slice($recentSuratPool, 0, 5);
        $data['recent_sph'] = $data['recent_surat'];

        return $data;
    }
}

