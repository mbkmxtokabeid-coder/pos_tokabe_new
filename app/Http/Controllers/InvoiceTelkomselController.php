<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Item;
use App\Models\Order;
use App\Models\PenjualanJasaTokabe;
use App\Models\PenjualanTokabe;
use App\Models\Rekening;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class InvoiceTelkomselController extends Controller
{
    public const DEFAULT_BILL_TO = 'Telkomsel Smart Office';

    public const DEFAULT_BILL_TO_ADDRESS = "No Kav 52, Jl Gatot Subroto\nRT.6/RW.1\nTel: 08362263838 \nFax : 08363341859";

    public const DEFAULT_NPWP = '40.705.203.4-124.000';

    public const DEFAULT_PAY_TO_NAME = 'PT. Total Karya Berkah';

    public const DEFAULT_PAY_TO_ADDRESS = "Jl Setia Budi Komplek Setia Budi Point No D-10 Kelurahan Tanjungsari, Kec. Medan Selayang\n20132";

    public const DEFAULT_PAY_TO_EMAIL = 'totalkaryaberkah@gmail.com';

    public function index(Request $request)
    {
        $query = PenjualanTokabe::with(['user', 'penjualanBarang'])
            ->where('is_telkomsel', true)
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('nomor_invoice', 'LIKE', "%{$s}%")
                    ->orWhere('no_po', 'LIKE', "%{$s}%")
                    ->orWhere('no_bast', 'LIKE', "%{$s}%")
                    ->orWhere('customer', 'LIKE', "%{$s}%")
                    ->orWhere('npwp', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Lunas', 'Belum Lunas'])) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();
        $rekenings = Rekening::all()->keyBy('id');

        $summary = [
            'total_count' => $invoices->count(),
            'lunas_count' => $invoices->where('status', 'Lunas')->count(),
            'belum_lunas_count' => $invoices->where('status', 'Belum Lunas')->count(),
            'total_nominal' => (float) $invoices->sum('total_pembayaran'),
            'total_piutang' => (float) $invoices->where('status', 'Belum Lunas')->sum('sisa_pembayaran'),
        ];

        return view('pages.invoices.telkomsel.daftar-invoiceTelkomsel', compact('invoices', 'rekenings', 'summary'));
    }

    public function create()
    {
        $tokabeCtrl = app(PenjualanTokabeController::class);
        $now = Carbon::now(new DateTimeZone('Asia/Jakarta'));
        $hariIni = $now->format('Y-m-d');
        $formatJam = $now->format('H:i');
        $no_invoice = $tokabeCtrl->generateNoInvoice($hariIni);

        $admins = User::whereIn('role', ['Admin', 'Pemilik'])
            ->where('status', 'Aktif')
            ->where('is_invoice_signer', true)
            ->get();

        $rekenings = Rekening::orderBy('id')->get();
        $defaultRekening = $rekenings->first(function ($r) {
            return stripos($r->nama_bank, 'Mandiri') !== false || $r->nomor_rekening === '1050009589999';
        }) ?? $rekenings->first();
        $defaultRekeningId = $defaultRekening ? $defaultRekening->id : null;
        $orders = Order::all();
        $items = Item::orderBy('nama_item')->get();

        $defaultBillTo = self::DEFAULT_BILL_TO;
        $defaultAddress = self::DEFAULT_BILL_TO_ADDRESS;
        $defaultNpwp = self::DEFAULT_NPWP;
        $defaultPayToName = self::DEFAULT_PAY_TO_NAME;
        $defaultPayToAddress = self::DEFAULT_PAY_TO_ADDRESS;
        $defaultPayToEmail = self::DEFAULT_PAY_TO_EMAIL;

        return view('pages.invoices.telkomsel.addInvoiceTelkomsel', compact(
            'no_invoice', 'hariIni', 'formatJam', 'admins', 'rekenings', 'defaultRekeningId',
            'orders', 'items', 'defaultBillTo', 'defaultAddress', 'defaultNpwp',
            'defaultPayToName', 'defaultPayToAddress', 'defaultPayToEmail'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan' => 'required|string|max:255',
            'no_po' => 'required|string|max:100',
            'no_bast' => 'required|string|max:100',
            'npwp' => 'required|string|max:50',
            'reference_buyer' => 'nullable|string|max:191',
            'bill_to_address' => 'nullable|string|max:1000',
            'pay_to_name' => 'nullable|string|max:255',
            'pay_to_address' => 'nullable|string|max:1000',
            'pay_to_email' => 'nullable|string|max:191',
            'tlp' => 'nullable|string|max:50',
            'adm' => 'required|integer|exists:users,id',
            'tgl_jual' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_jual',
            'jns_pem' => 'required|in:PO,Transfer DP,Transfer Lunas,Cash Belum Lunas',
            'no_rek' => 'nullable|string|max:100',
            'ppn' => 'nullable|numeric|min:0|max:100',
            'kode_ppn' => 'nullable|in:01,02,03,04',
            'pph' => 'nullable|numeric|min:0|max:100',
            'deskripsi_item' => 'required|array|min:1',
            'deskripsi_item.*' => 'required|string',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:1',
            'hrg' => 'nullable|array',
            'hrg.*' => 'nullable',
            'amount' => 'required|array|min:1',
            'amount.*' => 'required',
            'satuan' => 'nullable|array',
            'satuan.*' => 'nullable|integer|min:1',
        ], [
            'pelanggan.required' => 'Bill To / Nama pelanggan wajib diisi.',
            'no_po.required' => 'NO PO wajib diisi.',
            'no_bast.required' => 'NO BAST wajib diisi.',
            'npwp.required' => 'NPWP wajib diisi.',
            'adm.required' => 'Nama Admin wajib dipilih.',
            'tgl_jual.required' => 'Invoice Date wajib dipilih.',
            'tgl_selesai.required' => 'Delivery Date wajib dipilih.',
            'tgl_selesai.after_or_equal' => 'Delivery Date tidak boleh lebih awal dari Invoice Date.',
            'deskripsi_item.required' => 'Minimal harus ada 1 baris item.',
            'deskripsi_item.*.required' => 'Deskripsi item wajib diisi.',
            'amount.*.required' => 'Amount IDR wajib diisi.',
            'satuan.*.integer' => 'Unit harus berupa angka bulat (tanpa huruf atau simbol).',
            'satuan.*.min' => 'Unit minimal bernilai 1.',
        ]);

        $tokabeCtrl = app(PenjualanTokabeController::class);
        $nomorInvoice = trim((string) $request->input('nomor_invoice'));
        if ($nomorInvoice === '' || PenjualanTokabe::withTrashed()->where('nomor_invoice', $nomorInvoice)->exists()) {
            $nomorInvoice = $tokabeCtrl->generateNoInvoice($request->tgl_jual);
        }

        $invoiceModel = Invoice::where('perusahaan_id', 2)->first() ?? Invoice::first();

        DB::beginTransaction();
        try {
            $descriptions = $request->input('deskripsi_item', []);
            $qtys = $request->input('qty', []);
            $prices = $request->input('hrg', []);
            $amounts = $request->input('amount', []);
            $units = $request->input('satuan', []);
            $itemIds = $request->input('item_id', []);

            $grossAmount = 0;
            $lines = [];
            foreach ($descriptions as $i => $desc) {
                $qty = max(1, (float) ($qtys[$i] ?? 1));
                $unitClean = preg_replace('/[^0-9]/', '', (string) ($units[$i] ?? ''));
                $unitNum = $unitClean !== '' ? (int) $unitClean : 0;
                $unitStr = $unitNum > 0 ? (string) $unitNum : '';
                $price = (float) preg_replace('/[^0-9]/', '', (string) ($prices[$i] ?? 0));
                $manualAmount = (float) preg_replace('/[^0-9]/', '', (string) ($amounts[$i] ?? 0));

                if ($manualAmount > 0) {
                    $lineTotal = $manualAmount;
                } elseif ($price > 0) {
                    $multiplier = $unitNum > 0 ? $unitNum : $qty;
                    $lineTotal = round($price * $multiplier);
                } else {
                    $lineTotal = 0;
                }

                $grossAmount += $lineTotal;
                $lines[] = [
                    'item_id' => ! empty($itemIds[$i]) ? (int) $itemIds[$i] : null,
                    'deskripsi_item' => trim($desc),
                    'satuan' => $unitStr,
                    'qty' => $qty,
                    'harga' => $price,
                    'jumlah_harga' => $lineTotal,
                ];
            }

            $ppnPct = (float) ($request->input('ppn', 11) ?: 0);
            $kodePpn = $ppnPct > 0 ? ($request->input('kode_ppn') ?: '03') : null;
            $pphPct = (float) ($request->input('pph', 0) ?: 0);
            $vatAmount = round(($ppnPct / 100) * $grossAmount);
            $pphAmount = round(($pphPct / 100) * $grossAmount);
            $isWapu = $ppnPct > 0 && in_array($kodePpn, ['02', '03'], true);
            $netAmount = max(0, $grossAmount + ($isWapu ? 0 : $vatAmount) - $pphAmount);

            $jenisPembayaran = $request->jns_pem;
            $dp = (float) preg_replace('/[^0-9]/', '', (string) $request->input('dp', 0));
            $isLunas = in_array($jenisPembayaran, ['Transfer Lunas', 'Cash Lunas']);
            if (!$isLunas && $dp > $netAmount) {
                DB::rollBack();
                Alert::error('DP Melebihi Tagihan', 'Nominal DP tidak boleh melebihi total tagihan (Rp ' . number_format($netAmount, 0, ',', '.') . ').');

                return redirect()->back()->withInput();
            }
            $status = $isLunas ? 'Lunas' : 'Belum Lunas';
            $sisaPembayaran = $isLunas ? 0 : max(0, $netAmount - $dp);

            $jam = $request->input('jam') ?: Carbon::now(new DateTimeZone('Asia/Jakarta'))->format('H:i');

            $penjualan = PenjualanTokabe::create([
                'invoice' => $invoiceModel ? $invoiceModel->id : 1,
                'nomor_invoice' => $nomorInvoice,
                'tgl_penjualan' => $request->tgl_jual.' '.$jam.':00',
                'tgl_selesai' => $request->tgl_selesai,
                'customer' => trim($request->pelanggan),
                'perusahaan' => 'PT. Telekomunikasi Selular (Telkomsel)',
                'no_telepon' => trim((string) ($request->tlp ?: '08362263838')),
                'npwp' => trim($request->npwp),
                'no_faktur_pajak' => trim((string) $request->input('no_faktur_pajak', '')) ?: null,
                'faktur_pajak_status' => trim((string) $request->input('no_faktur_pajak', '')) !== '' ? 'Lengkap' : 'Belum Diisi',
                'no_po' => trim($request->no_po),
                'no_bast' => trim($request->no_bast),
                'reference_buyer' => trim((string) $request->input('reference_buyer', '')),
                'bill_to_address' => trim((string) $request->input('bill_to_address', self::DEFAULT_BILL_TO_ADDRESS)),
                'pay_to_name' => trim((string) ($request->input('pay_to_name') ?: self::DEFAULT_PAY_TO_NAME)),
                'pay_to_address' => trim((string) ($request->input('pay_to_address') ?: self::DEFAULT_PAY_TO_ADDRESS)),
                'pay_to_email' => trim((string) ($request->input('pay_to_email') ?? '')),
                'admin' => $request->adm,
                'order_by' => $request->input('order') ?: 'Langsung',
                'nama_sales' => $request->input('sales') ?: '-',
                'jumlah_item' => count($lines),
                'dp' => $dp > 0 ? $dp : null,
                'potongan' => 0,
                'diskon' => 0,
                'ppn' => $ppnPct,
                'kode_ppn' => $kodePpn,
                'pph' => $pphPct,
                'jenis_pembayaran' => $jenisPembayaran,
                'no_rek' => trim((string) ($request->input('no_rek') ?: 'Bank Mandiri')),
                'total_harga' => $grossAmount,
                'total_pembayaran' => $netAmount,
                'sisa_pembayaran' => $sisaPembayaran,
                'status' => $status,
                'approval' => 'Lock',
                'is_custom' => 0,
                'is_telkomsel' => true,
            ]);

            foreach ($lines as $line) {
                PenjualanJasaTokabe::create([
                    'penjualan_id' => $penjualan->id,
                    'item_id' => $line['item_id'],
                    'deskripsi_item' => $line['deskripsi_item'],
                    'satuan' => $line['satuan'],
                    'qty' => $line['qty'],
                    'harga' => $line['harga'],
                    'jumlah_harga' => $line['jumlah_harga'],
                ]);
            }

            DB::commit();
            Alert::success('Berhasil', "Invoice Telkomsel {$nomorInvoice} berhasil dibuat.");

            $listPage = (int) $request->input('list_page', 0);
            return redirect()->route('list_invoice_tokabe', $listPage > 1 ? ['list_page' => $listPage] : []);
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error('Gagal Menyimpan', $e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $inv = PenjualanTokabe::with(['penjualanBarang', 'latestApprovalRequest'])
            ->where('is_telkomsel', true)
            ->findOrFail($id);

        if ($inv->status === 'Batal') {
            Alert::error('Tidak Dapat Diedit', 'Invoice Telkomsel yang sudah dibatalkan tidak dapat diedit kembali.');

            return redirect()->route('list_invoice_tokabe');
        }

        // Auto-lock jika sudah lewat 6 jam sejak di-unlock
        if ($inv->approval === 'Unlock' && $inv->approved_at && Carbon::parse($inv->approved_at)->lt(now()->subHours(6))) {
            $inv->update(['approval' => 'Lock', 'approved_at' => null]);
            $inv->refresh();
        }

        $admins = User::whereIn('role', ['Admin', 'Pemilik'])
            ->where(function ($q) use ($inv) {
                $q->where(function ($sub) {
                    $sub->where('status', 'Aktif')->where('is_invoice_signer', true);
                });
                if (! empty($inv->admin)) {
                    $q->orWhere('id', $inv->admin);
                }
            })
            ->get();

        $rekenings = Rekening::orderBy('id')->get();
        $orders = Order::all();
        $items = Item::orderBy('nama_item')->get();

        $tglJual = Carbon::parse($inv->tgl_penjualan)->format('Y-m-d');
        $jamJual = Carbon::parse($inv->tgl_penjualan)->format('H:i');
        $tglSelesai = $inv->tgl_selesai ? Carbon::parse($inv->tgl_selesai)->format('Y-m-d') : $tglJual;

        $isOwner = Auth::check() && Auth::user()->isOwner();
        $isAdmin = Auth::check() && Auth::user()->isAdmin();
        $isUnlocked = $inv->approval === 'Unlock';
        $isLocked = ! $isUnlocked && ! $isOwner;
        $latestApprovalRequest = $inv->latestApprovalRequest;

        $defaultPayToName = self::DEFAULT_PAY_TO_NAME;
        $defaultPayToAddress = self::DEFAULT_PAY_TO_ADDRESS;
        $defaultPayToEmail = self::DEFAULT_PAY_TO_EMAIL;

        return view('pages.invoices.telkomsel.editInvoiceTelkomsel', compact(
            'inv', 'admins', 'rekenings', 'orders', 'items', 'tglJual', 'jamJual', 'tglSelesai',
            'isOwner', 'isAdmin', 'isUnlocked', 'isLocked', 'latestApprovalRequest',
            'defaultPayToName', 'defaultPayToAddress', 'defaultPayToEmail'
        ));
    }

    public function update(Request $request, $id)
    {
        $penjualan = PenjualanTokabe::where('is_telkomsel', true)->findOrFail($id);

        $listPage = (int) $request->input('list_page', 0);
        $listPageParams = $listPage > 1 ? ['list_page' => $listPage] : [];

        if ($penjualan->status === 'Batal') {
            Alert::error('Tidak Dapat Diedit', 'Invoice Telkomsel yang sudah dibatalkan tidak dapat diedit kembali.');

            return redirect()->route('list_invoice_tokabe', $listPageParams);
        }

        if (Auth::check() && Auth::user()->role === 'Admin' && $penjualan->approval !== 'Unlock') {
            Alert::error('Akses Ditolak', 'Invoice Telkomsel berstatus Terkunci. Silakan ajukan permintaan Unlock/Edit melalui WhatsApp terlebih dahulu.');

            return redirect()->route('list_invoice_tokabe', $listPageParams);
        }

        $request->validate([
            'pelanggan' => 'required|string|max:255',
            'no_po' => 'required|string|max:100',
            'no_bast' => 'required|string|max:100',
            'npwp' => 'required|string|max:50',
            'no_faktur_pajak' => 'nullable|string|max:100',
            'reference_buyer' => 'nullable|string|max:191',
            'bill_to_address' => 'nullable|string|max:1000',
            'pay_to_name' => 'nullable|string|max:255',
            'pay_to_address' => 'nullable|string|max:1000',
            'pay_to_email' => 'nullable|string|max:191',
            'tlp' => 'nullable|string|max:50',
            'adm' => 'required|integer|exists:users,id',
            'tgl_jual' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_jual',
            'jns_pem' => 'required|in:PO,Transfer DP,Transfer Lunas,Cash Belum Lunas',
            'no_rek' => 'nullable|string|max:100',
            'ppn' => 'nullable|numeric|min:0|max:100',
            'kode_ppn' => 'nullable|in:01,02,03,04',
            'pph' => 'nullable|numeric|min:0|max:100',
            'deskripsi_item' => 'required|array|min:1',
            'deskripsi_item.*' => 'required|string',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:1',
            'hrg' => 'nullable|array',
            'hrg.*' => 'nullable',
            'amount' => 'required|array|min:1',
            'amount.*' => 'required',
            'satuan' => 'nullable|array',
            'satuan.*' => 'nullable|integer|min:1',
        ], [
            'satuan.*.integer' => 'Unit harus berupa angka bulat (tanpa huruf atau simbol).',
            'satuan.*.min' => 'Unit minimal bernilai 1.',
        ]);

        DB::beginTransaction();
        try {
            $descriptions = $request->input('deskripsi_item', []);
            $qtys = $request->input('qty', []);
            $prices = $request->input('hrg', []);
            $amounts = $request->input('amount', []);
            $units = $request->input('satuan', []);
            $itemIds = $request->input('item_id', []);

            $grossAmount = 0;
            $lines = [];
            foreach ($descriptions as $i => $desc) {
                $qty = max(1, (float) ($qtys[$i] ?? 1));
                $unitClean = preg_replace('/[^0-9]/', '', (string) ($units[$i] ?? ''));
                $unitNum = $unitClean !== '' ? (int) $unitClean : 0;
                $unitStr = $unitNum > 0 ? (string) $unitNum : '';
                $price = (float) preg_replace('/[^0-9]/', '', (string) ($prices[$i] ?? 0));
                $manualAmount = (float) preg_replace('/[^0-9]/', '', (string) ($amounts[$i] ?? 0));

                if ($manualAmount > 0) {
                    $lineTotal = $manualAmount;
                } elseif ($price > 0) {
                    $multiplier = $unitNum > 0 ? $unitNum : $qty;
                    $lineTotal = round($price * $multiplier);
                } else {
                    $lineTotal = 0;
                }

                $grossAmount += $lineTotal;
                $lines[] = [
                    'item_id' => ! empty($itemIds[$i]) ? (int) $itemIds[$i] : null,
                    'deskripsi_item' => trim($desc),
                    'satuan' => $unitStr,
                    'qty' => $qty,
                    'harga' => $price,
                    'jumlah_harga' => $lineTotal,
                ];
            }

            $ppnPct = (float) ($request->input('ppn', 11) ?: 0);
            $kodePpn = $ppnPct > 0 ? ($request->input('kode_ppn') ?: '03') : null;
            $pphPct = (float) ($request->input('pph', 0) ?: 0);
            $vatAmount = round(($ppnPct / 100) * $grossAmount);
            $pphAmount = round(($pphPct / 100) * $grossAmount);
            $isWapu = $ppnPct > 0 && in_array($kodePpn, ['02', '03'], true);
            $netAmount = max(0, $grossAmount + ($isWapu ? 0 : $vatAmount) - $pphAmount);

            $jenisPembayaran = $request->jns_pem;
            $dp = (float) preg_replace('/[^0-9]/', '', (string) $request->input('dp', 0));
            $isLunas = in_array($jenisPembayaran, ['Transfer Lunas', 'Cash Lunas']);
            if (!$isLunas && $dp > $netAmount) {
                DB::rollBack();
                Alert::error('DP Melebihi Tagihan', 'Nominal DP tidak boleh melebihi total tagihan (Rp ' . number_format($netAmount, 0, ',', '.') . ').');

                return redirect()->back()->withInput();
            }
            $status = $isLunas ? 'Lunas' : 'Belum Lunas';
            $sisaPembayaran = $isLunas ? 0 : max(0, $netAmount - $dp);

            $jam = $request->input('jam') ?: Carbon::parse($penjualan->tgl_penjualan)->format('H:i');
            $fakturInput = trim((string) $request->input('no_faktur_pajak', ''));

            $updatePayload = [
                'tgl_penjualan' => $request->tgl_jual.' '.$jam.':00',
                'tgl_selesai' => $request->tgl_selesai,
                'customer' => trim($request->pelanggan),
                'no_telepon' => trim((string) ($request->tlp ?: $penjualan->no_telepon)),
                'npwp' => trim($request->npwp),
                'no_faktur_pajak' => $fakturInput !== '' ? $fakturInput : null,
                'faktur_pajak_status' => $fakturInput !== '' ? 'Lengkap' : 'Belum Diisi',
                'no_po' => trim($request->no_po),
                'no_bast' => trim($request->no_bast),
                'reference_buyer' => trim((string) $request->input('reference_buyer', '')),
                'bill_to_address' => trim((string) $request->input('bill_to_address', '')),
                'pay_to_name' => trim((string) ($request->input('pay_to_name') ?: self::DEFAULT_PAY_TO_NAME)),
                'pay_to_address' => trim((string) ($request->input('pay_to_address') ?: self::DEFAULT_PAY_TO_ADDRESS)),
                'pay_to_email' => trim((string) ($request->input('pay_to_email') ?? '')),
                'admin' => $request->adm,
                'order_by' => $request->input('order') ?: $penjualan->order_by,
                'nama_sales' => $request->input('sales') ?: '-',
                'jumlah_item' => count($lines),
                'dp' => $dp > 0 ? $dp : null,
                'ppn' => $ppnPct,
                'kode_ppn' => $kodePpn,
                'pph' => $pphPct,
                'jenis_pembayaran' => $jenisPembayaran,
                'no_rek' => trim((string) ($request->input('no_rek') ?: 'Bank Mandiri')),
                'total_harga' => $grossAmount,
                'total_pembayaran' => $netAmount,
                'sisa_pembayaran' => $sisaPembayaran,
                'status' => $status,
            ];

            // Saat No. Faktur Pajak diinput, invoice otomatis dikunci kembali agar tidak bisa diedit lagi oleh Admin
            if ($fakturInput !== '') {
                $updatePayload['approval'] = 'Lock';
                $updatePayload['approved_at'] = null;
            }

            $penjualan->update($updatePayload);

            PenjualanJasaTokabe::where('penjualan_id', $penjualan->id)->delete();
            foreach ($lines as $line) {
                PenjualanJasaTokabe::create([
                    'penjualan_id' => $penjualan->id,
                    'item_id' => $line['item_id'],
                    'deskripsi_item' => $line['deskripsi_item'],
                    'satuan' => $line['satuan'],
                    'qty' => $line['qty'],
                    'harga' => $line['harga'],
                    'jumlah_harga' => $line['jumlah_harga'],
                ]);
            }

            DB::commit();
            if ($fakturInput !== '') {
                Alert::success('Berhasil & Terkunci', "No. Faktur Pajak tersimpan. Invoice Telkomsel {$penjualan->nomor_invoice} otomatis dikunci kembali.");
            } else {
                Alert::success('Berhasil', "Invoice Telkomsel {$penjualan->nomor_invoice} berhasil diperbarui.");
            }

            return redirect()->route('list_invoice_tokabe', $listPageParams);
        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::error('Gagal Memperbarui', $e->getMessage());

            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        $penjualan = PenjualanTokabe::where('is_telkomsel', true)->findOrFail($id);
        $nomor = $penjualan->nomor_invoice;
        $penjualan->delete();
        Alert::success('Dihapus', "Invoice Telkomsel {$nomor} berhasil dihapus.");

        return redirect()->route('list_invoice_tokabe');
    }

    public function cetak(Request $request, $id)
    {
        $type = strtolower($request->query('type', 'asli'));
        if (! in_array($type, ['asli', 'copy', 'none'])) {
            $type = 'asli';
        }
        $data = $this->buildPrintData($id, false, $type);

        return view('pages.invoices.telkomsel.cetakTelkomsel', $data);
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

        $type = strtolower($request->query('type', 'asli'));
        if (! in_array($type, ['asli', 'copy', 'none'])) {
            $type = 'asli';
        }

        $data = $this->buildPrintData($id, true, $type);
        $data['paper'] = $paper;
        $data['orientation'] = $orientation;

        $pdf = Pdf::loadView('pages.invoices.telkomsel.pdfTelkomsel', $data)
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

        $safeNo = preg_replace('/[^A-Za-z0-9\-_]/', '_', $data['penjualan']->nomor_invoice ?? 'Telkomsel_'.$id);
        $typeSuffix = $type === 'copy' ? '_COPY' : '';
        $filename = "Invoice_Telkomsel_{$safeNo}{$typeSuffix}_".strtoupper($paper).'_'.ucfirst($orientation).'.pdf';

        return $pdf->download($filename);
    }

    private function buildPrintData($id, bool $embedLogoBase64 = false, string $type = 'asli'): array
    {
        $penjualan = PenjualanTokabe::findOrFail($id);
        $items = PenjualanJasaTokabe::where('penjualan_id', $id)->get();
        $adminUser = User::find($penjualan->admin) ?? (Auth::user() ?? User::first());

        Carbon::setLocale('id');
        $invCarbon = Carbon::parse($penjualan->tgl_penjualan);
        $delivCarbon = $penjualan->tgl_selesai ? Carbon::parse($penjualan->tgl_selesai) : $invCarbon->copy();
        $invoiceDate = $invCarbon->isoFormat('DD MMMM YYYY');
        $deliveryDate = $delivCarbon->isoFormat('DD MMMM YYYY');
        $invoiceDateSlash = $invCarbon->format('d/m/Y');
        $deliveryDateShort = $delivCarbon->format('d/m/y');

        $rek = $this->resolveRekeningParts($penjualan->no_rek);

        $grossAmount = (float) $penjualan->total_harga;
        $ppnPct = (float) ($penjualan->ppn ?? 0);
        if ($ppnPct > 0) {
            $vatAmount = round(($ppnPct / 100) * $grossAmount);
        } elseif ($penjualan->total_pembayaran > $grossAmount) {
            $vatAmount = (float) ($penjualan->total_pembayaran - $grossAmount);
        } else {
            $vatAmount = 0;
        }
        $pphPct = (float) ($penjualan->pph ?? 0);
        $pphAmount = $pphPct > 0 ? round(($pphPct / 100) * $grossAmount) : 0;
        $isWapu = $penjualan->is_wapu;
        $netAmount = (float) $penjualan->total_pembayaran;

        $logoBase64 = null;
        if ($embedLogoBase64) {
            $logoPath = public_path('images/LogoTKB.png');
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
                        $logoBase64 = 'data:image/png;base64,'.base64_encode($pngData);
                    }
                }
                if (! $logoBase64) {
                    $logoBase64 = 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath));
                }
            }
        }

        return [
            'penjualan' => $penjualan,
            'items' => $items,
            'adminName' => $adminUser ? $adminUser->nama : 'Oky Irawan',
            'invoiceDate' => $invoiceDate,
            'deliveryDate' => $deliveryDate,
            'invoiceDateSlash' => $invoiceDateSlash,
            'deliveryDateShort' => $deliveryDateShort,
            'rekBank' => $rek['bank'],
            'rekAn' => $rek['atas_nama'],
            'rekNo' => $rek['nomor'],
            'payToName' => trim((string) ($penjualan->pay_to_name ?: self::DEFAULT_PAY_TO_NAME)),
            'payToAddress' => trim((string) ($penjualan->pay_to_address ?: self::DEFAULT_PAY_TO_ADDRESS)),
            'payToEmail' => $penjualan->pay_to_email !== null ? trim((string) $penjualan->pay_to_email) : self::DEFAULT_PAY_TO_EMAIL,
            'grossAmount' => $grossAmount,
            'ppnPct' => $ppnPct,
            'vatAmount' => $vatAmount,
            'pphPct' => $pphPct,
            'pphAmount' => $pphAmount,
            'isWapu' => $isWapu,
            'kodePpn' => $penjualan->kode_ppn,
            'netAmount' => $netAmount,
            'logoBase64' => $logoBase64,
            'type' => $type,
        ];
    }

    private function resolveRekeningParts($no_rek): array
    {
        $rek = null;
        if (! empty($no_rek)) {
            if (is_numeric($no_rek)) {
                $rek = Rekening::find($no_rek);
            } else {
                $rek = Rekening::where('nama_bank', $no_rek)
                    ->orWhere('atas_nama', 'LIKE', "%{$no_rek}%")
                    ->first();
            }
        }
        if (! $rek) {
            $rek = Rekening::where('status', 'Aktif')->first();
        }

        if ($rek) {
            return [
                'bank' => $rek->nama_bank,
                'atas_nama' => $rek->atas_nama,
                'nomor' => $rek->nomor_rekening,
            ];
        }

        return [
            'bank' => 'Bank Mandiri',
            'atas_nama' => 'PT. Total Karya Berkah',
            'nomor' => '1050009589999',
        ];
    }
}
