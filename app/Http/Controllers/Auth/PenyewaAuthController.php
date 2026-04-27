<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Penyewa;

class PenyewaAuthController extends Controller
{
    // =====================
    // VIEW LOGIN
    // =====================
    public function login()
    {
        return view('auth.loginpenyewa');
    }

    // =====================
    // PROSES LOGIN
    // =====================
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $penyewa = Penyewa::where('username', $request->username)->first();

        if (!$penyewa) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        // ❗ CEK STATUS
        if ($penyewa->status == 'pending') {
            return back()->with('error', 'Akun masih menunggu persetujuan admin');
        }

        if ($penyewa->status == 'ditolak') {
            return back()->with('error', 'Akun Anda ditolak');
        }

        if (!Hash::check($request->password, $penyewa->password)) {
            return back()->with('error', 'Password salah');
        }

        session([
            'penyewa_id' => $penyewa->id,
            'nama' => $penyewa->nama,
            'username' => $penyewa->username
        ]);

        return redirect('/zona-penyewa/dashboard');
    }

    // =====================
    // VIEW REGISTER
    // =====================
    public function register()
    {
        return view('auth.registerpenyewa');
    }

    // =====================
    // PROSES REGISTER
    // =====================
    public function storeRegister(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:penyewa',
            'no_hp' => 'nullable',
            'password' => 'required|min:6|confirmed'
        ]);

        Penyewa::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'status' => 'pending' // 🔥 INI PENTING
        ]);
        return redirect()->route('auth.penyewa.login')
            ->with('success', 'Registrasi berhasil! Menunggu persetujuan admin.');
    }

    // ===============        ======
    // LOGOUT
    // =====================
    public function logout()
    {
        session()->flush();
        return redirect('/loginpenyewa');
    }
}