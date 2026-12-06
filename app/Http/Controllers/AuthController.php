<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function tampilRegister()
    {
        return view('Auth_register');
    }

    public function prosesRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|uniqe:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,mahasiswa'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => $request->password,
            'role'      => $request->role
        ]);

        return redirect('\login')->with('sukses', 'Registrasi berhasil! Silahkan login degan akun kamu.');
    }

    public function tampillogin()
    {
        return view('auth_login');
    }

    public function proseslogin(Request $request)
    {
        $kredensial = $request->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenate();
            return redirect('\dashboard');
        }

        return back()->withErrors([
            'email'  => 'Kombinasi Email dan Password tidak ditemukan!', 
        ])->onlyInput('email');
    }

    public  function dashboard()
    {
        return view('auth_dashboard');
    }

    public function logout(request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenareteToken();

        return redirect('/login')->with('sukses', 'kamu telah berhasil keluar (logout).');
    }
}
