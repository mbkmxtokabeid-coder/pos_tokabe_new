<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BebanBelanjaController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\HomeTKBController;
use App\Http\Controllers\InvoiceTelkomselController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KategoriBebanController;
use App\Http\Controllers\KategoriInvoiceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanCustomController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanTokabeController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\SpbController;
use App\Http\Controllers\SphController;
use App\Http\Controllers\SpjController;
use App\Http\Controllers\SplController;
use App\Http\Controllers\SptMasaController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::redirect('/', '/welcomeTKB');

Route::group(['middleware' => ['auth']], function () {
    // KELUAR MODE IMPERSONATE (di luar middleware developer & status agar tetap dapat keluar dari akun Non Aktif/role lain)
    Route::post('/developer/impersonate/leave', [DeveloperController::class, 'leaveImpersonate'])
        ->name('developer.impersonate.leave');

    Route::group(['middleware' => ['status']], function () {

        // ====================================================================
        // ROUTE KHUSUS DEVELOPER (SUPERADMIN TEKNIS)
        // ====================================================================
        Route::group(['middleware' => ['developer'], 'prefix' => 'developer', 'as' => 'developer.'], function () {
            Route::get('/', [DeveloperController::class, 'index'])->name('index');
            Route::post('/artisan', [DeveloperController::class, 'runArtisan'])->name('artisan');
            Route::post('/maintenance/toggle', [DeveloperController::class, 'toggleMaintenance'])->name('maintenance.toggle');
            Route::get('/logs', [DeveloperController::class, 'logs'])->name('logs');
            Route::get('/logs/download', [DeveloperController::class, 'downloadLog'])->name('logs.download');
            Route::post('/logs/clear', [DeveloperController::class, 'clearLog'])->name('logs.clear');
            Route::delete('/logs/delete', [DeveloperController::class, 'deleteLog'])->name('logs.delete');
            Route::get('/database', [DeveloperController::class, 'database'])->name('database');
            Route::get('/routes', [DeveloperController::class, 'routes'])->name('routes');
            Route::post('/impersonate/{id}', [DeveloperController::class, 'startImpersonate'])->name('impersonate.start');
        });

        // ====================================================================
        // ROUTE KHUSUS PEMILIK
        // ====================================================================
        Route::group(['middleware' => ['pemilik']], function () {
            Route::get('/add-user', [UserController::class, 'addUser'])->name('user.add');
            Route::post('/post-user', [UserController::class, 'storeUser'])->name('user.store');
            Route::get('/daftar-user', [UserController::class, 'index'])->name('user.index');
            Route::get('/status-user/{id}', [UserController::class, 'status'])->name('user.status');
            Route::post('/toggle-invoice-signer/{id}', [UserController::class, 'toggleInvoiceSigner'])->name('user.toggle_invoice_signer');
            Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('user.edit');
            Route::put('/update-user/{id}', [UserController::class, 'update'])->name('user.update');
            Route::delete('/delete-user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

            // ROUTE BUDGET
            Route::get('/tambah-budget', [BudgetController::class, 'tambah'])->name('budget.add');
            Route::get('/daftar-budget', [BudgetController::class, 'index'])->name('budget.list');
            Route::post('/store-budget', [BudgetController::class, 'store'])->name('budget.store');
            Route::get('/edit-budget/{id}', [BudgetController::class, 'edit'])->name('budget.edit');
            Route::put('/update-budget/{id}', [BudgetController::class, 'update'])->name('budget.update');
            Route::delete('/delete-budget/{id}', [BudgetController::class, 'delete'])->name('budget.delete');

            // ROUTE REKENING BANK (KHUSUS PEMILIK)
            Route::get('/daftar-rekening', [RekeningController::class, 'index'])->name('rekening.index');
            Route::get('/tambah-rekening', [RekeningController::class, 'create'])->name('rekening.create');
            Route::post('/store-rekening', [RekeningController::class, 'store'])->name('rekening.store');
            Route::get('/edit-rekening/{id}', [RekeningController::class, 'edit'])->name('rekening.edit');
            Route::put('/update-rekening/{id}', [RekeningController::class, 'update'])->name('rekening.update');
            Route::delete('/delete-rekening/{id}', [RekeningController::class, 'destroy'])->name('rekening.destroy');
            Route::get('/status-rekening/{id}', [RekeningController::class, 'toggleStatus'])->name('rekening.status');

        });

        // ====================================================================
        // ROUTE ADMIN
        // ====================================================================
        Route::group(['middleware' => ['admin']], function () {
            Route::get('/items', [ItemController::class, 'index'])->name('item.index');
            Route::post('/items', [ItemController::class, 'store'])->name('item.store');
            Route::put('/items/{item}', [ItemController::class, 'update'])->name('item.update');
            Route::delete('/items/{item}', [ItemController::class, 'destroy'])->middleware('role:Pemilik')->name('item.destroy');

            // TOKABE
            Route::get('/list-invoice/tokabe', [PenjualanTokabeController::class, 'listInvoiceTokabe'])->name('list_invoice_tokabe');
            Route::get('/list-invoice/tokabe/datatable', [PenjualanTokabeController::class, 'datatableTokabe'])->name('invoice.tokabe.datatable');
            Route::get('/list-invoice/tokabe/cards-data', [PenjualanTokabeController::class, 'getCardsData'])->name('invoice.tokabe.cards_data');
            Route::get('/list-invoice/custom', [PenjualanTokabeController::class, 'listInvoiceTokabeCustom'])->name('list_invoice_tokabe_custom');
            Route::get('/list-invoice/custom/datatable', [PenjualanTokabeController::class, 'datatableTokabeCustom'])->name('invoice.tokabe.custom.datatable');
            Route::get('/list-invoice/custom/cards-data', [PenjualanTokabeController::class, 'getCustomCardsData'])->name('invoice.tokabe.custom.cards_data');
            Route::get('/addInvoiceTokabe', [PenjualanTokabeController::class, 'addInvoice'])->name('add.inv.tkb');
            Route::post('/addInvoiceTokabe', [PenjualanTokabeController::class, 'storeInvoiceTokabe'])->name('storeInvoice.Tokabe');
            Route::get('/addInvoiceTokabeCustom', [PenjualanTokabeController::class, 'addInvoiceCustom'])->name('add.inv.tkb.custom');
            Route::post('/addInvoiceTokabeCustom', [PenjualanTokabeController::class, 'storeInvoiceTokabe'])->name('storeInvoice.Tokabe.custom');
            Route::delete('/deleteInvoiceTokabe/{id}', [PenjualanTokabeController::class, 'delete'])->middleware('role:Pemilik')->name('delete.invoiceTokabe');
            Route::get('editInvoiceTokabe/{id}/edit', [PenjualanTokabeController::class, 'editInvoice'])->name('edit.inv.tkb');
            Route::put('update-InvoiceTokabe/{id}', [PenjualanTokabeController::class, 'updateInvoice'])->name('update-invoiceTokabe');
            Route::post('/ubah-status/{status}/{id}', [PenjualanTokabeController::class, 'ubahStatus'])->middleware('role:Pemilik')->name('ubahStatus.tkb');
            Route::get('/cetakTKB/{id}', [PenjualanTokabeController::class, 'cetakInvoiceTKB'])->name('cetak.inv.tkb');
            Route::get('/cetakTKB-bulk', [PenjualanTokabeController::class, 'cetakBulkInvoiceTKB'])->name('cetak.inv.tkb.bulk');

            // ROUTE KHUSUS INVOICE TELKOMSEL
            Route::get('/list-invoice/telkomsel', [InvoiceTelkomselController::class, 'index'])->name('list_invoice_telkomsel');
            Route::get('/addInvoiceTelkomsel', [InvoiceTelkomselController::class, 'create'])->name('add.inv.telkomsel');
            Route::post('/addInvoiceTelkomsel', [InvoiceTelkomselController::class, 'store'])->name('store.inv.telkomsel');
            Route::get('/editInvoiceTelkomsel/{id}/edit', [InvoiceTelkomselController::class, 'edit'])->name('edit.inv.telkomsel');
            Route::put('/updateInvoiceTelkomsel/{id}', [InvoiceTelkomselController::class, 'update'])->name('update.inv.telkomsel');
            Route::delete('/deleteInvoiceTelkomsel/{id}', [InvoiceTelkomselController::class, 'destroy'])->middleware('role:Pemilik')->name('delete.inv.telkomsel');
            Route::get('/cetakTelkomsel/{id}', [InvoiceTelkomselController::class, 'cetak'])->name('cetak.inv.telkomsel');
            Route::get('/downloadTelkomsel/{id}/pdf', [InvoiceTelkomselController::class, 'downloadPdf'])->name('download.inv.telkomsel.pdf');
            Route::get('/get-invoice-number', [PenjualanTokabeController::class, 'getUpdatedInvoiceNumber']);
            Route::get('/invoice/get-invoice-number', [PenjualanTokabeController::class, 'getUpdatedInvoiceNumber']);
            Route::post('/tokabe/request-edit-faktur/{id}', [PenjualanTokabeController::class, 'requestEditFaktur'])->name('tokabe.request.edit_faktur');

            // TOKABE APPROVAL & PELUNASAN (HANYA PEMILIK)
            Route::match(['get', 'post'], '/ubah-status-unlock-tokabe/{id}', [PenjualanTokabeController::class, 'unlock'])->middleware('role:Pemilik')->name('tokabe.unlock');
            Route::get('/ubah-status-lock-tokabe/{id}', [PenjualanTokabeController::class, 'lock'])->middleware('role:Pemilik')->name('tokabe.lock');
            Route::get('/tokabe-approval/{id}', [PenjualanTokabeController::class, 'approvalPage'])->middleware('role:Pemilik')->name('tokabe.approval.page');
            Route::get('/tokabe-pelunasan/{id}', [PenjualanTokabeController::class, 'pelunasanPage'])->middleware('role:Pemilik')->name('tokabe.pelunasan.page');
            Route::get('/tokabe-batal/{id}', [PenjualanTokabeController::class, 'batalPage'])->middleware('role:Pemilik')->name('tokabe.batal.page');
            Route::get('/tokabe-delete/{id}', [PenjualanTokabeController::class, 'deletePage'])->middleware('role:Pemilik')->name('tokabe.delete.page');
            Route::post('/ubah-status-batal-tokabe/{id}', [PenjualanTokabeController::class, 'storeStatusBatal'])->middleware('role:Pemilik')->name('tokabe.status.batal');
            Route::post('/ubah-status-lunas-tokabe/{id}', [PenjualanTokabeController::class, 'statusLunas'])->middleware('role:Pemilik')->name('tokabe.status.lunas');

            // TOKABE BULK REQUEST & APPROVAL (1 LINK WHATSAPP, 1 PERINTAH)
            Route::post('/tokabe-bulk-request', [PenjualanTokabeController::class, 'submitBulkRequest'])->name('tokabe.bulk.request');
            Route::post('/tokabe-bulk-owner-action', [PenjualanTokabeController::class, 'executeBulkOwnerAction'])->middleware('role:Pemilik')->name('tokabe.bulk.owner.action');
            Route::get('/tokabe-bulk-approval/{token}', [PenjualanTokabeController::class, 'bulkApprovalPage'])->middleware('role:Pemilik')->name('tokabe.bulk.approval.page');
            Route::post('/tokabe-bulk-approval/{token}/approve', [PenjualanTokabeController::class, 'approveBulkRequest'])->middleware('role:Pemilik')->name('tokabe.bulk.approval.approve');
            Route::post('/tokabe-bulk-approval/{token}/reject', [PenjualanTokabeController::class, 'rejectBulkRequest'])->middleware('role:Pemilik')->name('tokabe.bulk.approval.reject');

            Route::get('/getInvoices/{id}', [CustomerController::class, 'getInvoices']);

            // ROUTE SPB
            Route::get('/daftar-spb', [SpbController::class, 'indexSPB'])->name('daftar-spb');
            Route::get('/cetak-spb/{id}', [SpbController::class, 'cetakSPB']);
            Route::post('/cetak-spb/{id}/custom-text', [SpbController::class, 'updateCustomText'])->name('spb.update-custom-text');
            Route::get('/tambah-spb', [SpbController::class, 'tambahSPB']);
            Route::post('/store-spb', [SpbController::class, 'storeSPB']);
            Route::get('/edit-spb/{id}', [SpbController::class, 'editSPB']);
            Route::put('/update-spb/{id}', [SpbController::class, 'updateSPB']);
            Route::delete('/delete-spb/{id}', [SpbController::class, 'destroySPB'])->middleware('role:Pemilik');
            Route::get('/ubah-status/{id}', [SpbController::class, 'ubahStatus'])->name('spb.ubah-status');

            // ROUTE PEMBELIAN (terpisah dari SPB)
            Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
            Route::get('/pembelian/vendor/{id}/tambah', [PembelianController::class, 'create'])->name('pembelian.create');
            Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
            Route::get('/pembelian/{id}/edit', [PembelianController::class, 'edit'])->name('pembelian.edit');
            Route::put('/pembelian/{id}', [PembelianController::class, 'update'])->name('pembelian.update');
            Route::delete('/pembelian/{id}', [PembelianController::class, 'destroy'])->middleware('role:Pemilik')->name('pembelian.destroy');
            Route::match(['get', 'post'], '/pembelian/{id}/lunas', [PembelianController::class, 'lunas'])->middleware('role:Pemilik')->name('pembelian.lunas');
            // CICILAN PEMBELIAN
            Route::post('/pembelian/{id}/cicilan', [PembelianController::class, 'bayarCicilan'])->name('pembelian.cicilan.store');
            Route::post('/pembelian-cicilan/{id}/approve', [PembelianController::class, 'approveCicilan'])->middleware('role:Pemilik')->name('pembelian.cicilan.approve');
            Route::post('/pembelian-cicilan/{id}/reject', [PembelianController::class, 'rejectCicilan'])->middleware('role:Pemilik')->name('pembelian.cicilan.reject');
            Route::post('/pembelian-cicilan/{id}/cancel', [PembelianController::class, 'cancelCicilan'])->middleware('role:Pemilik')->name('pembelian.cicilan.cancel');
            // APPROVAL PEMBELIAN (LOCK / UNLOCK / DELETE - HANYA PEMILIK)
            Route::post('/ubah-status-unlock-pembelian/{id}', [PembelianController::class, 'unlock'])->middleware('role:Pemilik')->name('pembelian.unlock');
            Route::get('/ubah-status-lock-pembelian/{id}', [PembelianController::class, 'lock'])->middleware('role:Pemilik')->name('pembelian.lock');
            Route::get('/pembelian-approval/{id}', [PembelianController::class, 'approvalPage'])->middleware('role:Pemilik')->name('pembelian.approval.page');
            Route::get('/pembelian-pelunasan/{id}', [PembelianController::class, 'pelunasanPage'])->middleware('role:Pemilik')->name('pembelian.pelunasan.page');
            Route::get('/pembelian-delete/{id}', [PembelianController::class, 'deletePage'])->middleware('role:Pemilik')->name('pembelian.delete.page');
            Route::post('/pembelian/vendor', [PembelianController::class, 'storeVendor'])->name('pembelian.vendor.store');
            Route::put('/pembelian/vendor/{id}', [PembelianController::class, 'updateVendor'])->name('pembelian.vendor.update');
            Route::get('/pembelian/vendor/{id}', [PembelianController::class, 'showVendor'])->name('pembelian.vendor.show');
            Route::delete('/pembelian/vendor/{id}', [PembelianController::class, 'destroyVendor'])->middleware('role:Pemilik')->name('pembelian.vendor.destroy');
            Route::get('/laporan-pembelian', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian');
            Route::get('/laporan-pembelian/filter', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian.filter');

            // ROUTE BEBAN BELANJA (PENGELUARAN OPERASIONAL)
            Route::get('/beban-belanja', [BebanBelanjaController::class, 'index'])->name('beban-belanja.index');
            Route::post('/beban-belanja', [BebanBelanjaController::class, 'store'])->name('beban-belanja.store');
            Route::put('/beban-belanja/{id}', [BebanBelanjaController::class, 'update'])->name('beban-belanja.update');
            Route::delete('/beban-belanja/{id}', [BebanBelanjaController::class, 'destroy'])->middleware('role:Pemilik')->name('beban-belanja.destroy');
            Route::post('/beban-belanja/{id}/request-unlock', [BebanBelanjaController::class, 'requestUnlock'])->name('beban-belanja.request-unlock');
            Route::post('/beban-belanja/{id}/unlock', [BebanBelanjaController::class, 'unlock'])->middleware('role:Pemilik')->name('beban-belanja.unlock');
            Route::post('/beban-belanja/{id}/lock', [BebanBelanjaController::class, 'lock'])->middleware('role:Pemilik')->name('beban-belanja.lock');
            Route::get('/beban-belanja-export', [BebanBelanjaController::class, 'export'])->name('beban-belanja.export');
            Route::get('/beban-belanja-pdf', [BebanBelanjaController::class, 'exportPdf'])->name('beban-belanja.export-pdf');

            // ROUTE KATEGORI BEBAN
            Route::post('/kategori-beban', [KategoriBebanController::class, 'store'])->name('kategori-beban.store');
            Route::put('/kategori-beban/{id}', [KategoriBebanController::class, 'update'])->name('kategori-beban.update');
            Route::delete('/kategori-beban/{id}', [KategoriBebanController::class, 'destroy'])->middleware('role:Pemilik')->name('kategori-beban.destroy');

            // ROUTE SPT MASA
            Route::get('/spt-masa', [SptMasaController::class, 'index'])->name('spt-masa.index');
            Route::get('/spt-masa/tarik-data-transaksi', [SptMasaController::class, 'tarikDataTransaksiAjax'])->name('spt-masa.tarik-data');
            Route::get('/spt-masa/{id}/dokumen', [SptMasaController::class, 'dokumen'])->name('spt-masa.dokumen');
            Route::post('/spt-masa/{id}/bukti-potong', [SptMasaController::class, 'storeBuktiPotong'])->name('spt-masa.bpu.store');
            Route::post('/spt-masa/{id}/bukti-potong/sync', [SptMasaController::class, 'syncBuktiPotongTotal'])->name('spt-masa.bpu.sync');
            Route::get('/spt-masa/bukti-potong/{bpuId}/dokumen', [SptMasaController::class, 'dokumenBuktiPotong'])->name('spt-masa.bpu.dokumen');
            Route::delete('/spt-masa/bukti-potong/{bpuId}', [SptMasaController::class, 'destroyBuktiPotong'])->middleware('role:Pemilik')->name('spt-masa.bpu.destroy');
            Route::post('/spt-masa', [SptMasaController::class, 'store'])->name('spt-masa.store');
            Route::post('/spt-masa/bulk-update', [SptMasaController::class, 'bulkUpdate'])->name('spt-masa.bulk-update');
            Route::post('/spt-masa/bulk-delete', [SptMasaController::class, 'bulkDelete'])->middleware('role:Pemilik')->name('spt-masa.bulk-delete');
            Route::post('/spt-masa/bulk-unlock', [SptMasaController::class, 'bulkUnlock'])->middleware('role:Pemilik')->name('spt-masa.bulk-unlock');
            Route::put('/spt-masa/{id}', [SptMasaController::class, 'update'])->name('spt-masa.update');
            Route::post('/spt-masa/{id}/bayar', [SptMasaController::class, 'bayar'])->name('spt-masa.bayar');
            Route::delete('/spt-masa/{id}', [SptMasaController::class, 'destroy'])->middleware('role:Pemilik')->name('spt-masa.destroy');
            Route::post('/spt-masa/{id}/request-unlock', [SptMasaController::class, 'requestUnlock'])->name('spt-masa.request-unlock');
            Route::post('/spt-masa/{id}/unlock', [SptMasaController::class, 'unlock'])->middleware('role:Pemilik')->name('spt-masa.unlock');
            Route::post('/spt-masa/{id}/lock', [SptMasaController::class, 'lock'])->middleware('role:Pemilik')->name('spt-masa.lock');

            // REQUEST EDIT / HAPUS SPT MASA KE OWNER VIA WHATSAPP (SINGLE & MASSAL)
            Route::post('/spt-masa/request-edit-wa', [SptMasaController::class, 'requestEditWa'])->name('spt-masa.request-edit-wa');
            Route::post('/spt-masa/request-hapus-wa', [SptMasaController::class, 'requestHapusWa'])->name('spt-masa.request-hapus-wa');

            // APPROVAL & PENGHAPUSAN SPT MASA (HANYA PEMILIK)
            Route::get('/spt-masa-approval', [SptMasaController::class, 'approvalPage'])->middleware('role:Pemilik')->name('spt-masa.approval.page');
            Route::post('/spt-masa-approval/approve-edit', [SptMasaController::class, 'approveEditBatch'])->middleware('role:Pemilik')->name('spt-masa.approve-edit');
            Route::post('/spt-masa-approval/approve-hapus', [SptMasaController::class, 'approveHapusBatch'])->middleware('role:Pemilik')->name('spt-masa.approve-hapus');
            Route::post('/spt-masa-approval/reject', [SptMasaController::class, 'rejectBatch'])->middleware('role:Pemilik')->name('spt-masa.reject-request');

            // ROUTE HALAMAN NOTIFIKASI PAJAK
            Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

            // ROUTE KATEGORI INVOICE (MANAJEMEN HANYA PEMILIK)
            Route::get('/kategori-invoice', [KategoriInvoiceController::class, 'index'])->middleware('role:Pemilik')->name('kategori-invoice.index');
            Route::post('/kategori-invoice', [KategoriInvoiceController::class, 'store'])->middleware('role:Pemilik')->name('kategori-invoice.store');
            Route::put('/kategori-invoice/{id}', [KategoriInvoiceController::class, 'update'])->middleware('role:Pemilik')->name('kategori-invoice.update');
            Route::post('/kategori-invoice/{id}/toggle-status', [KategoriInvoiceController::class, 'toggleStatus'])->middleware('role:Pemilik')->name('kategori-invoice.toggle-status');
            Route::delete('/kategori-invoice/{id}', [KategoriInvoiceController::class, 'destroy'])->middleware('role:Pemilik')->name('kategori-invoice.destroy');
            Route::get('/kategori-invoice/generate-number', [KategoriInvoiceController::class, 'generateNumberAjax'])->name('kategori-invoice.generate-number');

            // ROUTE SPJ
            Route::get('/daftar-spj', [SpjController::class, 'index'])->name('spj.index');
            Route::get('/tambah-spj', [SpjController::class, 'create']);
            Route::get('/generate-spj-number', [SpjController::class, 'generateNumber']);
            Route::post('/store-spj', [SpjController::class, 'store']);
            Route::get('/cetak-spj/{id}', [SpjController::class, 'cetak']);
            Route::get('/lihat-spj/{id}', [SpjController::class, 'lihat']);
            Route::delete('/delete-spj/{id}', [SpjController::class, 'destroy'])->middleware('role:Pemilik');
            Route::put('/update-spj/{id}', [SpjController::class, 'update']);
            Route::get('/edit-spj/{id}', [SpjController::class, 'edit']);

            // ROUTE SPL (Surat Penawaran Lokasi)
            Route::get('/daftar-spl', [SplController::class, 'index'])->name('spl.index');
            Route::get('/tambah-spl', [SplController::class, 'create'])->name('spl.create');
            Route::get('/generate-spl-number', [SplController::class, 'generateNumberAjax'])->name('spl.generate-number');
            Route::post('/store-spl', [SplController::class, 'store'])->name('spl.store');
            Route::get('/edit-spl/{id}', [SplController::class, 'edit'])->name('spl.edit');
            Route::put('/update-spl/{id}', [SplController::class, 'update'])->name('spl.update');
            Route::post('/batal-spl/{id}', [SplController::class, 'cancel'])->name('spl.cancel');
            Route::get('/cetak-spl/{id}', [SplController::class, 'cetak'])->name('spl.cetak');
            Route::get('/download-spl-pdf/{id}', [SplController::class, 'downloadPdf'])->name('spl.pdf');
            Route::post('/spl-request/{id}', [SplController::class, 'submitRequest'])->name('spl.request');
            Route::get('/spl-approval/{id}', [SplController::class, 'approvalPage'])->middleware('role:Pemilik')->name('spl.approval.page');
            Route::post('/spl-approval/{id}/approve', [SplController::class, 'approveRequest'])->middleware('role:Pemilik')->name('spl.approval.approve');
            Route::post('/spl-approval/{id}/reject', [SplController::class, 'rejectRequest'])->middleware('role:Pemilik')->name('spl.approval.reject');
            Route::post('/spl-approval/{id}/lock', [SplController::class, 'lockSpl'])->middleware('role:Pemilik')->name('spl.approval.lock');

            // ROUTE SPH (SURAT PENAWARAN HARGA)
            Route::get('/daftar-sph', [SphController::class, 'index'])->name('sph.index');
            Route::get('/tambah-sph', [SphController::class, 'create'])->name('sph.create');
            Route::get('/generate-sph-number', [SphController::class, 'generateNumberAjax'])->name('sph.generate-number');
            Route::post('/store-sph', [SphController::class, 'store'])->name('sph.store');
            Route::get('/edit-sph/{id}', [SphController::class, 'edit'])->name('sph.edit');
            Route::put('/update-sph/{id}', [SphController::class, 'update'])->name('sph.update');
            Route::delete('/delete-sph/{id}', [SphController::class, 'destroy'])->middleware('role:Pemilik')->name('sph.destroy');
            Route::get('/cetak-sph/{id}', [SphController::class, 'cetak'])->name('sph.cetak');
            Route::post('/cetak-sph/{id}/custom-text', [SphController::class, 'updateCustomText'])->name('sph.update-custom-text');
            Route::get('/sph-image/{imageId}', [SphController::class, 'previewImage'])->name('sph.preview-image');

            // REQUEST EDIT / BATAL SPH KE OWNER VIA WHATSAPP
            Route::post('/sph/{id}/request-edit', [SphController::class, 'requestEdit'])->name('sph.request-edit');
            Route::post('/sph/{id}/request-batal', [SphController::class, 'requestBatal'])->name('sph.request-batal');

            // APPROVAL & PEMBATALAN SPH (HANYA PEMILIK)
            Route::get('/sph-approval/{id}', [SphController::class, 'approvalPage'])->middleware('role:Pemilik')->name('sph.approval.page');
            Route::post('/sph-approval/{id}/approve-edit', [SphController::class, 'approveEdit'])->middleware('role:Pemilik')->name('sph.approve-edit');
            Route::post('/sph-approval/{id}/approve-batal', [SphController::class, 'approveBatal'])->middleware('role:Pemilik')->name('sph.approve-batal');
            Route::post('/sph-approval/{id}/reject', [SphController::class, 'rejectRequest'])->middleware('role:Pemilik')->name('sph.reject-request');
            Route::post('/sph-approval/{id}/lock', [SphController::class, 'lockSph'])->middleware('role:Pemilik')->name('sph.lock');

            // ROUTE BARANG
            Route::get('listBarang', [BarangController::class, 'index'])->name('listBarang');
            Route::get('addBarang', [BarangController::class, 'create']);
            Route::post('barang', [BarangController::class, 'store'])->name('barang.store');
            Route::delete('deleteBarang/{id}', [BarangController::class, 'destroy'])->middleware('role:Pemilik')->name('barang.destroy');
            Route::delete('invoice/deleteBarang/{id}', [BarangController::class, 'destroy'])->middleware('role:Pemilik');
            Route::get('/edit-stok/{id}', [BarangController::class, 'edit']);
            Route::put('/update-stok/{id}', [BarangController::class, 'update']);

            // ROUTE DAFTAR CUSTOMER
            Route::get('/daftar-pelanggan', [CustomerController::class, 'index'])->name('daftar.pelanggan');
            Route::get('/daftar-customer', [CustomerController::class, 'index'])->name('daftar.customer');
            Route::get('/daftar-costumer', [CustomerController::class, 'index']);
            Route::get('/customer', [CustomerController::class, 'index']);
            Route::get('/costumer', [CustomerController::class, 'index']);
            Route::post('/pdf-pelanggan', [CustomerController::class, 'show'])->name('export.pelanggan');

            // ROUTE LAPORAN
            Route::get('/daftar-laporan', [LaporanController::class, 'index']);
            Route::post('/laporan-export', [LaporanController::class, 'exportByInvoice']);
            Route::post('/laporan-export-date', [LaporanController::class, 'exportByDate']);
            Route::post('/laporan-export-month', [LaporanController::class, 'exportByMonth']);
            Route::post('/laporan-export-year', [LaporanController::class, 'exportByYear']);
            Route::post('/laporan-penjualan-barang-export', [LaporanController::class, 'exportByBarang'])->name('export.barang');
            Route::post('/invoice-export', [LaporanController::class, 'exportInvoice'])->name('export.invoice');

            // ALIAS ROUTE LAPORAN DENGAN PREFIX /invoice
            Route::post('/invoice/laporan-export', [LaporanController::class, 'exportByInvoice']);
            Route::post('/invoice/laporan-export-date', [LaporanController::class, 'exportByDate']);
            Route::post('/invoice/laporan-export-month', [LaporanController::class, 'exportByMonth']);
            Route::post('/invoice/laporan-export-year', [LaporanController::class, 'exportByYear']);
            Route::get('/invoice/getInvoices/{id}', [CustomerController::class, 'getInvoices']);

            // ROUTE LAPORAN KHUSUS INVOICE CUSTOM
            Route::get('/daftar-laporan/custom', [LaporanCustomController::class, 'index'])->name('laporan.custom');
            Route::post('/laporan-custom/export-status', [LaporanCustomController::class, 'exportByInvoice'])->name('laporan.custom.export_status');
            Route::post('/laporan-custom/export-date', [LaporanCustomController::class, 'exportByDate'])->name('laporan.custom.export_date');
            Route::post('/laporan-custom/export-month', [LaporanCustomController::class, 'exportByMonth'])->name('laporan.custom.export_month');
            Route::post('/laporan-custom/export-year', [LaporanCustomController::class, 'exportByYear'])->name('laporan.custom.export_year');

            // ROUTE TOKABE DASHBOARD
            Route::get('/welcomeTKB', [HomeTKBController::class, 'index'])->name('dashboard.tkb');
            Route::get('/dashboard-tkb/barang-chart-data', [HomeTKBController::class, 'getBarangDataAjax'])->name('dashboard.barang.chart.data');
            Route::get('/dashboard-tkb/payment-chart-data', [HomeTKBController::class, 'getPaymentChartDataAjax'])->name('dashboard.payment.chart.data');

            // ROUTE LOG ACTIVITY (KHUSUS PEMILIK / OWNER)
            Route::get('/log-activity', [ActivityLogController::class, 'index'])->middleware('role:Pemilik')->name('activity-log.index');
            Route::post('/log-activity/clear', [ActivityLogController::class, 'clear'])->middleware('role:Pemilik')->name('activity-log.clear');

        });

        // ====================================================================
        // ROUTE UMUM (PROFILE & JSON)
        // ====================================================================
        Route::get('/profile', [UserController::class, 'profiles'])->name('auth.profile');
        Route::put('/profile/update/{id}', [UserController::class, 'updateProfile'])->name('user.profile.update');

        Route::get('invoice/get-barang-data/{kategoriId}', [BarangController::class, 'dataBarang']);
        Route::get('invoice/get-potensi-profit/{kategoriId}', [BarangController::class, 'potensiProfit']);

    });

    Route::post('/token-notif', TokenController::class)->name('token');
});

// ROUTE JSON
Route::get('/jenis-barang', function () {
    $jenis = Barang::all();

    return response()->json($jenis);
});
Route::get('/kategori-barang', function () {
    $jenis = KategoriBarang::all();

    return response()->json($jenis);
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// ROUTE PUBLIC DOWNLOAD (tanpa login)
Route::get('/view/download/invoiceTKB/{id}', [PenjualanTokabeController::class, 'viewDownloadInvoiceTKB'])->name('download.inv.tkb');
Route::get('/view/download/invoiceTKB/{id}/pdf', [PenjualanTokabeController::class, 'downloadPdfInvoiceTKB'])->name('download.inv.tkb.pdf');

// ROUTE PUBLIC DOWNLOAD TOKABE (BERLAKU 7 HARI)
Route::get('/invoice-tkb/public-download/{id}', [PenjualanTokabeController::class, 'publicDownloadTokabe'])
    ->name('invoice_tkb.public_download')
    ->middleware('signed');

// TEST ROUTE (KHUSUS DEVELOPER)
Route::get('/test', function () {
    return view('pages.laporan.pdf');
})->middleware(['auth', 'status', 'developer'])->name('developer.test');

// ROUTE CLEAR CACHE HOSTINGER (KHUSUS DEVELOPER)
Route::get('/clear-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');

    return response('<h3>Semua Cache Hostinger Berhasil Dibersihkan!</h3><p>Silakan kembali ke <a href="'.route('developer.index').'">Developer Panel</a>.</p>');
})->middleware(['auth', 'status', 'developer'])->name('developer.clear_cache');
