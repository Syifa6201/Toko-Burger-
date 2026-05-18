<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =========================
    // HALAMAN LOGIN
    // =========================
    public function loginPage()
    {
        return view('login');
    }

    // =========================
    // HALAMAN REGISTER
    // =========================
    public function registerPage()
    {
        return view('register');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        // cek user & password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        // simpan session
        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role
        ]);

        // redirect berdasarkan role
        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/home');
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function register(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);

        // simpan user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            // default pelanggan
            'role' => 'pelanggan'
        ]);

        // login otomatis
        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role
        ]);

        return redirect('/login');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}