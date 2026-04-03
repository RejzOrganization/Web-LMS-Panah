<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:pelatih,atlet',
            'level' => 'required|in:Pemula,Menengah,Mahir',
            'document' => 'required|mimes:pdf|max:10048', // Max 2MB
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $fileName = time() . "_" . $request->name . ".pdf";
            $file->move(public_path('uploads/documents'), $fileName);
            $documentPath = 'uploads/documents/' . $fileName;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'level' => $request->level,
            'document_path' => $documentPath,
            'is_approved' => false, // Default false
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Mohon tunggu persetujuan Super Admin.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // CEK APPROVAL
            if (!Auth::user()->is_approved && Auth::user()->role !== 'super_admin') {
                Auth::logout();
                return back()->with('error', 'Akun Anda belum disetujui oleh Super Admin.');
            }

            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}