<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Session; // Pastikan ini ada

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) {
        $admin = Admin::where('username', $request->username)
                      ->where('password', $request->password)
                      ->first();

        if ($admin) {
            Session::put('login_as', 'admin');
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // --- TAMBAHKAN FUNGSI INI ---
    public function logout() {
        Session::flush(); // Menghapus semua data login
        return redirect()->route('login'); // Balik ke halaman login
    }
}