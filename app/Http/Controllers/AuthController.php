<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginAdmin() 
    { 
        return view('auth.login-admin'); 
    }

    public function showLoginSiswa() 
    { 
        return view('auth.login-siswa'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required', 
            'password' => 'required',
            'role_select' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->role !== $request->role_select) {
                return back()->with('error', 'Anda tidak memiliki akses sebagai ' . strtoupper($request->role_select) . '. Silakan gunakan halaman login yang sesuai.');
            }

            session(['user_id' => $user->id, 'role' => $user->role]);
            return redirect($user->role === 'admin' ? '/admin/dashboard' : '/student/dashboard');
        }

        return back()->with('error', 'Username atau password salah');
    }

    public function showRegister() 
    { 
        return view('auth.register'); 
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users|min:4',
            'password' => 'required|min:4|confirmed',
            'role_select' => 'required|in:admin,siswa'
        ]);

        // ✅ TANPA KODE KEAMANAN - Langsung aktif untuk semua
        $status_anggota = true; 

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role_select,
            'status_anggota' => $status_anggota
        ]);

        $role = $request->role_select === 'admin' ? 'Admin' : 'Siswa';
        
        // Redirect sesuai role yang dipilih
        $redirectUrl = $request->role_select === 'admin' ? '/login/admin' : '/login/siswa';
        
        return redirect($redirectUrl)->with('success', "Registrasi {$role} berhasil! Silahkan login.");
    }

    public function logout() 
    {
        session()->flush();
        return redirect('/');
    }
}