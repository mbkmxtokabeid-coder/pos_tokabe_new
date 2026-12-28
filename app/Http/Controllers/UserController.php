<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PenjualanTokabe;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        $actor = Auth::user();
        $query = User::query()->orderByDesc('created_at');

        // Hanya Developer yang dapat melihat akun Developer di daftar user
        if (!$actor || !$actor->isDeveloper()) {
            $query->where('role', '!=', 'Developer');
        }

        $users = $query->get();

        return response()
            ->view('pages.user.daftar-user', compact('users'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function addUser()
    {
        $roles = User::assignableRoles(Auth::user());
        return view('pages.user.addUser', compact('roles'));
    }

    public function storeUser(Request $request)
    {
        $allowedRoles = User::assignableRoles(Auth::user());

        $request->validate([
            'namaKaryawan' => 'required|string|max:191',
            'email'        => 'required|email|max:191|unique:users,email',
            'password'     => 'required|string|min:6',
            're_password'  => 'required|same:password',
            'role'         => ['required', Rule::in($allowedRoles)],
            'no_telp'      => 'nullable|string|max:30',
        ], [
            're_password.same' => 'Konfirmasi password tidak cocok dengan password.',
            'email.unique'     => 'Email ini sudah terdaftar.',
            'no_telp.max'      => 'Nomor telepon maksimal 30 karakter.',
            'role.in'          => 'Anda tidak memiliki izin menetapkan role tersebut.',
        ]);

        User::create([
            'nama'              => $request->namaKaryawan,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'nomor_telepon'     => $request->no_telp ? substr(trim($request->no_telp), 0, 30) : null,
            'role'              => $request->role,
            'status'            => 'Aktif',
            'is_invoice_signer' => $request->boolean('is_invoice_signer'),
        ]);

        Alert::success('User Berhasil ditambahkan');
        return redirect()->route('user.index');
    }

    public function status($id)
    {
        $user = User::find($id);
        if (!$user) {
            Alert::error('User tidak ditemukan');
            return redirect()->back();
        }

        $actor = Auth::user();
        if ($user->isDeveloper() && (!$actor || !$actor->isDeveloper())) {
            Alert::error('Akses Ditolak', 'Akun Developer tidak dapat diubah oleh role lain.');
            return redirect()->route('user.index');
        }

        if ($actor && $actor->id === $user->id) {
            Alert::error('Aksi Ditolak', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
            return redirect()->route('user.index');
        }

        if ($user->status == 'Aktif') {
            $user->status = 'Non Aktif';
            $user->save();
            Alert::success('User Di Non-Aktifkan');
            return redirect()->route('user.index');
        } else {
            $user->status = 'Aktif';
            $user->save();
            Alert::success('User Di Aktifkan');
            return redirect()->route('user.index');
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $actor = Auth::user();

        if ($user->isDeveloper() && (!$actor || !$actor->isDeveloper())) {
            Alert::error('Akses Ditolak', 'Akun Developer dilindungi dan tidak dapat diedit.');
            return redirect()->route('user.index');
        }

        $roles = User::assignableRoles($actor);
        return view('pages.user.edit-user', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $actor = Auth::user();

        if ($user->isDeveloper() && (!$actor || !$actor->isDeveloper())) {
            Alert::error('Akses Ditolak', 'Akun Developer dilindungi dan tidak dapat diubah.');
            return redirect()->route('user.index');
        }

        $allowedRoles = User::assignableRoles($actor);

        $request->validate([
            'namaKaryawan' => 'required|string|max:191',
            'email'        => 'required|email|max:191|unique:users,email,' . $id,
            'role'         => ['required', Rule::in($allowedRoles)],
            'no_telp'      => 'nullable|string|max:30',
        ], [
            'email.unique' => 'Email ini sudah terdaftar pada pengguna lain.',
            'no_telp.max'  => 'Nomor telepon maksimal 30 karakter.',
            'role.in'      => 'Anda tidak memiliki izin menetapkan role tersebut.',
        ]);

        if ($request->filled('password') && $request->re_password != $request->password) {
            Alert::error('Password tidak sama');
            return redirect()->back();
        }

        $updateData = [
            'nama'              => $request->namaKaryawan,
            'email'             => $request->email,
            'nomor_telepon'     => $request->no_telp ? substr(trim($request->no_telp), 0, 30) : null,
            'role'              => $request->role,
            'status'            => $user->status ?: 'Aktif',
            'is_invoice_signer' => $request->boolean('is_invoice_signer'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        Alert::success('User Berhasil diubah');
        return redirect()->route('user.index');
    }

    public function toggleInvoiceSigner($id)
    {
        $user = User::find($id);
        if (!$user) {
            Alert::error('User tidak ditemukan');
            return redirect()->back();
        }

        $actor = Auth::user();
        if ($user->isDeveloper() && (!$actor || !$actor->isDeveloper())) {
            Alert::error('Akses Ditolak', 'Akun Developer tidak dapat diubah oleh role lain.');
            return redirect()->route('user.index');
        }

        $user->is_invoice_signer = !$user->is_invoice_signer;
        $user->save();

        if ($user->is_invoice_signer) {
            Alert::success('Akses Diaktifkan', "{$user->nama} sekarang tampil di pilihan Admin / TTD Invoice.");
        } else {
            Alert::success('Akses Dinonaktifkan', "{$user->nama} disembunyikan dari pilihan Admin / TTD Invoice.");
        }

        return redirect()->route('user.index');
    }

    public function profiles()
    {
        return view('pages.user.profile');
    }

    public function updateProfile(Request $request, $id)
    {
        $authUser = Auth::user();
        $user = User::findOrFail($id);

        if ($user->isDeveloper() && (!$authUser || !$authUser->isDeveloper())) {
            Alert::error('Akses Ditolak', 'Akun Developer dilindungi dan tidak dapat diubah.');
            return redirect('/profile');
        }

        if (!$authUser || ($authUser->id != $id && !$authUser->isOwner())) {
            Alert::error('Akses Ditolak', 'Anda tidak memiliki hak untuk mengubah profil ini.');
            return redirect('/profile');
        }

        $request->validate([
            'namaKaryawan' => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . $id,
            'no_telp'      => 'nullable|string|max:30',
            'password'     => 'nullable|string|min:6',
        ]);

        $data = [
            'nama'          => $request->namaKaryawan,
            'email'         => $request->email,
            'nomor_telepon' => $request->no_telp ?? $user->nomor_telepon ?? '',
            'status'        => $user->status ?: 'Aktif',
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        Alert::success('Profile berhasil di update');
        return redirect('/profile');
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            Alert::error('User Tidak Ditemukan', 'Data karyawan tidak ditemukan atau sudah dihapus.');
            return redirect()->route('user.index');
        }

        if ($user->isDeveloper()) {
            Alert::error('Akses Ditolak', 'Akun Developer tidak dapat dihapus.');
            return redirect()->route('user.index');
        }

        if (Auth::id() == $user->id) {
            Alert::error('Tidak Dapat Menghapus', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
            return redirect()->route('user.index');
        }

        if (strcasecmp((string) $user->role, 'Pemilik') === 0) {
            $otherOwnerCount = User::where('role', 'Pemilik')->where('id', '!=', $user->id)->count();
            if ($otherOwnerCount === 0) {
                Alert::error('Tidak Dapat Menghapus', 'Minimal harus tersisa satu akun Pemilik pada sistem.');
                return redirect()->route('user.index');
            }
        }

        // Lindungi riwayat invoice karena relasi penjualan_tokabe.admin menggunakan ON DELETE CASCADE
        $linkedInvoiceCount = PenjualanTokabe::where('admin', $user->id)->count();
        if ($linkedInvoiceCount > 0) {
            Alert::error(
                'Tidak Dapat Menghapus Karyawan',
                "{$user->nama} masih terhubung dengan {$linkedInvoiceCount} data invoice. Gunakan fitur Non-aktifkan agar riwayat invoice tetap aman."
            );
            return redirect()->route('user.index');
        }

        try {
            $nama = $user->nama;
            $user->delete();
            Alert::success('Karyawan Dihapus', "Akun karyawan {$nama} berhasil dihapus.");
        } catch (QueryException $e) {
            Alert::error('Gagal Menghapus', 'Karyawan masih terhubung dengan data transaksi lain. Silakan Non-aktifkan akun ini saja.');
        }

        return redirect()->route('user.index');
    }
}
