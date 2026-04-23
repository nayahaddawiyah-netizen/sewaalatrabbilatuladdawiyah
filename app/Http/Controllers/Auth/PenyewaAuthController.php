<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Penyewa;

class PenyewaAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM LOGIN PENYEWA
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('auth.loginpenyewa');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN PENYEWA
    |--------------------------------------------------------------------------
    */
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

        if (!Hash::check($request->password, $penyewa->password)) {
            return back()->with('error', 'Password salah');
        }

        // SIMPAN SESSION PENYEWA
        session([
            'penyewa_id' => $penyewa->id,
            'nama' => $penyewa->nama,
            'username' => $penyewa->username
        ]);

        return redirect()->route('zonaPenyewa.dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM REGISTER PENYEWA
    |--------------------------------------------------------------------------
    */
    public function register()
    {
        return view('auth.registerpenyewa');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER PENYEWA
    |--------------------------------------------------------------------------
    */
    public function storeRegister(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:penyewa,username',
            'no_hp' => 'nullable',
            'password' => 'required|min:6|confirmed'
        ]);

        Penyewa::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth.penyewa.login')
            ->with('success', 'Pendaftaran berhasil, silakan login');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT PENYEWA
    |--------------------------------------------------------------------------
    */

public function logout()
{
    session()->forget(['penyewa_id', 'nama', 'username']);
    session()->flush();

    return redirect()->route('home'); // ke landing page
}
}