<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Pastikan email dan password terisi dengan benar!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Coba login sebagai admin (jika ada role = admin)
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'admin'
        ])) {
            toast('Selamat datang Admin!', 'success');
            return redirect()->route('admin.dashboard');
        }

        // Coba login sebagai user biasa
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            toast('Selamat datang!', 'success');
            return redirect()->route('user.dashboard');
        }

        // Jika login gagal
        Alert::error('Login Gagal!', 'Email atau password tidak valid!');
        return redirect()->back()->withInput();
    }

    /**
     * Logout Admin
     */
    public function admin_logout()
    {
        Auth::logout();
        toast('Berhasil logout!', 'success');
        return redirect('/');
    }

    /**
     * Logout User
     */
    public function user_logout()
    {
        Auth::logout();
        toast('Berhasil logout!', 'success');
        return redirect('/');
    }

    /**
     * Halaman Register
     */
    public function register()
    {
        return view('register');
    }

    /**
     * Proses Registrasi
     */
    public function post_register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8', // minimal 8, tidak harus tepat 8
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal!', 'Pastikan semua terisi dengan benar!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // Hash password
            'role'     => 'user', // Default role user
            'point'    => 10000, // Point awal
        ]);

        if ($user) {
            Alert::success('Berhasil!', 'Akun baru berhasil dibuat, silahkan login!');
            return redirect('/');
        } else {
            Alert::error('Gagal!', 'Akun gagal dibuat, silahkan coba lagi!');
            return redirect()->back();
        }
    }
}