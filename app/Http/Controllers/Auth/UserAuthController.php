<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORM LOGIN USER (ADMIN / PETUGAS)
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        return view('auth.loginuser');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN USER
    |--------------------------------------------------------------------------
    */
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // SESSION LOGIN
        session([
            'user_id' => $user->id,
            'username' => $user->username,
            'role' => $user->role
        ]);

        // REDIRECT BERDASARKAN ROLE
        if ($user->role == 'admin') {
            return redirect('/user/dashboard/admin');
        }

        return redirect('/user/dashboard/petugas');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT USER
    |--------------------------------------------------------------------------
    */
public function logout()
{
    session()->flush();

    return redirect()->route('home'); // balik ke landing page
}
}