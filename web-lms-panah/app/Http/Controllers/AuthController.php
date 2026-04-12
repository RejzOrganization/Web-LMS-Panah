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
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:pelatih,atlet',
            'document' => 'required|mimes:pdf,png,jpg,jpeg|max:10240', // 10MB
            'g-recaptcha-response' => 'recaptcha',
        ];

        // Validasi tambahan berdasarkan role
        if ($request->role == 'atlet') {
            $rules['nisn'] = 'required|unique:users,nisn';
            $rules['level'] = 'required|in:Pemula,Menengah,Mahir';
        } else {
            $rules['phone'] = 'required|numeric';
        }

        $request->validate($rules, [
            'nisn.required' => 'NISN wajib diisi untuk pendaftaran Atlet.',
            'nisn.unique' => 'NISN sudah terdaftar.',
            'nisn.numeric' => 'NISN hanya boleh berisi angka.',
            'nisn.digits' => 'NISN harus tepat 10 digit angka.',
            'phone.required' => 'Nomor telepon wajib diisi untuk Pelatih.',
            'document.mimes' => 'Berkas harus dalam format PDF, PNG, atau JPEG.',
            'g-recaptcha-response.recaptcha' => 'Silakan centang kotak "I\'m not a robot" untuk melanjutkan.',
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . "_" . str_replace(' ', '_', $request->name) . ".pdf";
            $file->move(public_path('uploads/documents'), $fileName);
            $documentPath = 'uploads/documents/' . $fileName;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'level' => $request->role == 'atlet' ? $request->level : 'None',
            'nisn' => $request->nisn,
            'phone' => $request->phone,
            'document_path' => $documentPath,
            'is_approved' => false,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Superadmin akan meninjau data Anda.');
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