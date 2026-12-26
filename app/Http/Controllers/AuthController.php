<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'nim' => 'required|string|max:30',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'username' => $request->username,
            'role' => 'mahasiswa',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('swal_success', 'Akun Anda telah berhasil dibuat');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mahasiswa,admin',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password, 'role' => $request->role])) {
            $request->session()->regenerate();
            return $request->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('catalog.index');
        }

        return back()->with('swal_error', 'Username, password, atau role tidak sesuai!')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }
}
