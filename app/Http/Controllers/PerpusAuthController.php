<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerpusAuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) return redirect('/perpus/dashboard');
        return view('perpus_register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:pustakawan,siswa',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        return redirect('/perpus/login')->with('success', 'Register berhasil! Silahkan login.');
    }

    public function showLogin()
    {
        if (Auth::check()) return redirect('/perpus/dashboard');
        return view('perpus_login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:pustakawan,siswa',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $roleAsli = Auth::user()->role;

            if ($roleAsli != $request->role) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Gagal! Akun ini terdaftar sebagai ' . $roleAsli . ', tidak bisa masuk sebagai ' . $request->role . '.'
                ]);
            }

            $request->session()->regenerate();
            return redirect()->intended('/perpus/dashboard');
        }

        return back()->withErrors(['email' => 'Email / Password salah!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/perpus/login');
    }

    public function dashboard()
    {
        return view('perpus_dashboard');
    }

    public function kelolaBuku()
    {
        $bukus = Buku::all();
        return view('perpus_kelola', compact('bukus'));
    }

    public function tambahBuku(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer',
        ]);
        Buku::create($request->only(['judul', 'penulis', 'kategori', 'stok']));
        return back()->with('success', 'Buku berhasil ditambah!');
    }

    public function hapusBuku($id)
    {
        Buku::find($id)?->delete();
        return back()->with('success', 'Buku berhasil dihapus!');
    }

    public function pinjamBuku()
    {
        $bukus = Buku::all();
        return view('perpus_pinjam', compact('bukus'));
    }
}