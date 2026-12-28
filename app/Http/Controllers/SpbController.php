<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangSpb;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use App\Models\PenjualanTokabe;

use App\Models\Spb;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class SpbController extends Controller
{
    public function indexSPB()
    {
        $spb = Spb::orderByDesc('created_at')->get();
        // $spb = Spb::with('perusahaan_spb')
        // ->where('nama_spb', $id)
        // ->orderByDesc('created_at')
        // ->get();
        $jumlahspb = Spb::count();

        $jumlahSelesai = Spb::where('status', 'Sudah diantar')->count();
        $jumlahBelumSelesai = Spb::where('status', 'Belum diantar')->count();


        Carbon::setLocale('id');

        $formatTanggal = $spb->map(function ($item) {
            return $item->created_at->isoFormat('DD MMMM YYYY');
        });

        return view('pages.SPB.daftar-spb', compact('spb', 'jumlahspb', 'jumlahSelesai', 'jumlahBelumSelesai', 'formatTanggal'));
    }
    public function tambahSPB()
    {
        $namaPerusahaan = collect([(object)['id' => 2, 'nama_perusahaan' => 'Total Karya Berkah']]);
        $customer = PenjualanTokabe::pluck('customer');
        $perusahaan = PenjualanTokabe::pluck('perusahaan');
        $barang = KategoriBarang::all();
        return view('pages.SPB.tambah-spb', compact('customer', 'perusahaan', 'barang','namaPerusahaan'));
    }

    private function resolveKategoriBarang($value)
    {
        if (empty($value)) {
            return null;
        }

        $raw = trim((string) $value);
        if (stripos($raw, 'custom:') === 0) {
            $customName = trim(substr($raw, 7));
            if ($customName !== '') {
                return KategoriBarang::firstOrCreate(['nama_kategori' => $customName]);
            }
        }

        if (is_numeric($raw)) {
            $found = KategoriBarang::find((int) $raw);
            if ($found) {
                return $found;
            }
        }

        return KategoriBarang::firstOrCreate(['nama_kategori' => $raw]);
    }

    public function storeSPB(Request $request)
    {
        $request->validate([
            'namaSpb' => 'required',
            'customer' => 'required',
            'perusahaan' => 'required',
            'no_telp' => 'required',
            'nama_penandatangan' => 'nullable|string',
            'catatan_penerimaan' => 'nullable|string|max:1000',
            'nama_penerima' => 'nullable|string|max:255',
            'label_penerima' => 'nullable|string|max:255',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required',
            'deskripsi_item' => 'required|array',
            'deskripsi_item.*' => 'required',
            'satuan' => 'required|array',
            'satuan.*' => 'required',
            'qty' => 'required|array',
            'qty.*' => 'required',
        ]);

        $item = (!empty($request->barang_id)) ? count($request->barang_id) : 0;
        $spbData = [
            'nama_spb' => $request->namaSpb,
            'customer' => $request->customer,
            'perusahaan' => $request->perusahaan,
            'nomor_telepon' => $request->no_telp,
            'nama_penandatangan' => $request->nama_penandatangan,
            'jumlah_item' => $item,
            'status' => 'Belum diantar',
        ];
        if (Schema::hasColumn('spb', 'catatan_penerimaan')) {
            $spbData['catatan_penerimaan'] = $request->filled('catatan_penerimaan') ? trim($request->catatan_penerimaan) : null;
        }
        if (Schema::hasColumn('spb', 'nama_penerima')) {
            $spbData['nama_penerima'] = $request->filled('nama_penerima') ? trim($request->nama_penerima) : null;
        }
        if (Schema::hasColumn('spb', 'label_penerima')) {
            $spbData['label_penerima'] = $request->filled('label_penerima') ? trim($request->label_penerima) : null;
        }
        $spb = Spb::create($spbData);

        if (empty($request->barang_id)) {
            Alert::error('error', 'SPB gagal ditambahkan');
            return redirect('tambah-spb');
        }

        foreach ($request->barang_id as $key => $value) {
            $kategori_brg = $this->resolveKategoriBarang($value);
            if (!$kategori_brg) {
                continue;
            }
            $keterangan = (!empty($request->keterangan[$key])) ? $request->keterangan[$key] : '-------------------';

            $brg_spb = [
                'barang_id' => $kategori_brg->id,
                'spb' => $spb->id,
                'deskripsi' => $request->deskripsi_item[$key] ?? '',
                'satuan' => $request->satuan[$key] ?? 'Pcs',
                'qty' => $request->qty[$key] ?? 1,
                'keterangan' => $keterangan,
            ];
            BarangSpb::create($brg_spb);
        }

        Alert::success('Berhasil', 'SPB berhasil ditambahkan');
        return redirect('daftar-spb')->with('success', 'SPB Berhasil Ditambahkan');
    }


    public function cetakSPB($id)
    {
        $spb = Spb::findOrFail($id);
        $brg_spb = BarangSpb::where('spb', $id)->get();
        $tanggal = $spb->created_at;
        $barangs = [];
        Carbon::setLocale('id');
        // $deskripsi = [];
        // $satuan = [];
        // $qty = [];
        // $keterangan = [];

        $tanggalString = Carbon::parse($tanggal)->toDateString();

        // Format tanggal yang diinginkan dengan bulan dalam bahasa Indonesia
        $formatTanggal = Carbon::parse($tanggalString)->isoFormat('DD MMMM YYYY');

        foreach ($brg_spb as $barang) {
            $kategoriBrg = KategoriBarang::where('id', $barang->barang_id)->get();
            if ($kategoriBrg->isEmpty()) {
                $kategoriBrg = collect([(object)['id' => $barang->barang_id, 'nama_kategori' => (string) $barang->barang_id]]);
            }
            $barangs[] = $kategoriBrg;
        }
        return view('pages.SPB.cetak', compact('spb', 'brg_spb', 'barangs', 'formatTanggal'));
    }

    public function editSPB($id)
    {
        $namaPerusahaan = collect([(object)['id' => 2, 'nama_perusahaan' => 'Total Karya Berkah']]);
        $spb = Spb::findOrFail($id);
        $customer = PenjualanTokabe::pluck('customer');
        $perusahaan = PenjualanTokabe::pluck('perusahaan');
        $kategori_brg = KategoriBarang::all();
        $brg_spb = BarangSpb::where('spb', $id)->get();
        $barangs = [];

        foreach ($brg_spb as $barang) {
            $kategoriItem = KategoriBarang::where('id', $barang->barang_id)->get();
            if ($kategoriItem->isEmpty()) {
                $kategoriItem = collect([(object)['id' => $barang->barang_id, 'nama_kategori' => (string) $barang->barang_id]]);
            }
            $barangs[] = $kategoriItem;
        }
        // dd($brg_spb);
        return view('pages.SPB.edit-spb', compact('spb', 'customer', 'perusahaan', 'barangs', 'kategori_brg', 'brg_spb','namaPerusahaan'));
    }

    public function updateSPB(Request $request, $id)
    {
        $request->validate([
            'namaSpb' => 'required',
            'customer' => 'required',
            'perusahaan' => 'required',
            'no_telp' => 'required',
            'nama_penandatangan' => 'nullable|string',
            'catatan_penerimaan' => 'nullable|string|max:1000',
            'nama_penerima' => 'nullable|string|max:255',
            'label_penerima' => 'nullable|string|max:255',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required',
            'deskripsi_item' => 'required|array',
            'deskripsi_item.*' => 'required',
            'satuan' => 'required|array',
            'satuan.*' => 'required',
            'qty' => 'required|array',
            'qty.*' => 'required',
        ]);

        if (empty($request->barang_id)) {
            Alert::error('error', 'SPB gagal diupdate');
            return redirect('edit-spb');
        }

        $spb = Spb::findOrFail($id);
        $item = count($request->barang_id);

        $spb->nama_spb = $request->namaSpb;
        $spb->customer = $request->customer;
        $spb->perusahaan = $request->perusahaan;
        $spb->nomor_telepon = $request->no_telp;
        $spb->nama_penandatangan = $request->nama_penandatangan;
        if (Schema::hasColumn('spb', 'catatan_penerimaan')) {
            $spb->catatan_penerimaan = $request->filled('catatan_penerimaan') ? trim($request->catatan_penerimaan) : null;
        }
        if (Schema::hasColumn('spb', 'nama_penerima')) {
            $spb->nama_penerima = $request->filled('nama_penerima') ? trim($request->nama_penerima) : null;
        }
        if (Schema::hasColumn('spb', 'label_penerima')) {
            $spb->label_penerima = $request->filled('label_penerima') ? trim($request->label_penerima) : null;
        }
        $spb->jumlah_item = $item;
        $spb->save();
        BarangSpb::where('spb', $id)->delete();

        foreach ($request->barang_id as $key => $value) {
            $kategori_brg = $this->resolveKategoriBarang($value);
            if (!$kategori_brg) {
                continue;
            }
            $barangs = new BarangSpb();
            $keterangan = (!empty($request->keterangan[$key])) ? $request->keterangan[$key] : '-------------------';


            $barangs->barang_id = $kategori_brg->id;
            $barangs->spb = $spb->id;
            $barangs->deskripsi = $request->deskripsi_item[$key] ?? '';
            $barangs->satuan = $request->satuan[$key] ?? 'Pcs';
            $barangs->qty = $request->qty[$key] ?? 1;
            $barangs->keterangan = $keterangan;
            $barangs->save();
        }

        Alert::success('Berhasil', 'SPB berhasil diperbaharui');
        return redirect('daftar-spb');
    }

    public function destroySPB($id)
    {
        if (!Auth::check() || !Auth::user()->isOwner()) {
            Alert::error('Akses Ditolak', 'Hanya Pemilik (Owner) yang dapat menghapus SPB.');
            return redirect('daftar-spb');
        }

        $spb = Spb::findOrFail($id);
        $spb->delete();
        BarangSpb::where('spb', $id)->delete();

        Alert::success('Berhasil', 'Data berhasil dihapus');
        return redirect('daftar-spb');
    }

    public function ubahStatus($id)
    {
        $spb = Spb::find($id);

        if (!$spb) {
            Alert::error('Gagal, SPB tidak ditemukan');
            return redirect()->back();
        } else {

            $spb->status = 'Sudah diantar';
            $spb->save();
            Alert::success('Berhasil, Barang sudah diantar');
            return redirect()->back();
        }
    }

    public function updateCustomText(Request $request, $id)
    {
        $request->validate([
            'catatan_penerimaan' => 'nullable|string|max:1000',
            'nama_penerima' => 'nullable|string|max:255',
            'label_penerima' => 'nullable|string|max:255',
        ]);

        $spb = Spb::findOrFail($id);

        if (Schema::hasColumn('spb', 'catatan_penerimaan')) {
            $spb->catatan_penerimaan = $request->filled('catatan_penerimaan') ? trim($request->catatan_penerimaan) : null;
        }
        if (Schema::hasColumn('spb', 'nama_penerima')) {
            $spb->nama_penerima = $request->filled('nama_penerima') ? trim($request->nama_penerima) : null;
        }
        if (Schema::hasColumn('spb', 'label_penerima')) {
            $spb->label_penerima = $request->filled('label_penerima') ? trim($request->label_penerima) : null;
        }
        $spb->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Teks kustom SPB berhasil disimpan.',
        ]);
    }
}
