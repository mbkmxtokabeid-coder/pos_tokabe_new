<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\RedirectController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
  public function index()
  {
    $users = User::where('role', '!=', 'Developer')->orderByDesc('created_at')->get();
    return view('pages.user.daftar-user', compact('users'));
  }


  function addUser()
  {
    return view('pages.user.addUser');
  }


  function storeUser(Request $request)
  {
    $request->validate([
      'namaKaryawan' => 'required|string|max:191',
      'email'        => 'required|email|max:191|unique:users,email',
      'password'     => 'required|string|min:6',
      're_password'  => 'required|same:password',
      'role'         => 'required|in:Pemilik,Admin',
      'no_telp'      => 'nullable|string|max:30',
    ], [
      're_password.same' => 'Konfirmasi password tidak cocok dengan password.',
      'email.unique'     => 'Email ini sudah terdaftar.',
      'no_telp.max'      => 'Nomor telepon maksimal 30 karakter.',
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

  function status($id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->back();
    } else {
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
  }

  function edit($id)
  {
    $user = User::findOrFail($id);
    $roles = ['Pemilik', 'Admin'];
    return view('pages.user.edit-user', compact('user', 'roles'));
  }

  function update(Request $request, $id)
  {
    $request->validate([
      'namaKaryawan' => 'required|string|max:191',
      'email'        => 'required|email|max:191|unique:users,email,' . $id,
      'role'         => 'required|in:Pemilik,Admin',
      'no_telp'      => 'nullable|string|max:30',
    ], [
      'email.unique' => 'Email ini sudah terdaftar pada pengguna lain.',
      'no_telp.max'  => 'Nomor telepon maksimal 30 karakter.',
    ]);

    $user = User::findOrFail($id);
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
    return redirect('daftar-user');
  }

  public function toggleInvoiceSigner($id)
  {
    $user = User::find($id);
    if (!$user) {
      Alert::error('User tidak ditemukan');
      return redirect()->back();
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

  function profiles()
  {
    return view('pages.user.profile');
  }

  function updateProfile(Request $request, $id)
  {
    $authUser = Auth::user();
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

    $user = User::findOrFail($id);
    $data = [
      'nama'          => $request->namaKaryawan,
      'email'         => $request->email,
      'nomor_telepon' => $request->no_telp ?? $user->nomor_telepon ?? '',
      'status'        => 'Aktif',
    ];

    if ($request->filled('password')) {
      $data['password'] = Hash::make($request->password);
    }

    $user->update($data);
    Alert::success('Profile berhasil di update');
    return redirect('/profile');
  }
}
