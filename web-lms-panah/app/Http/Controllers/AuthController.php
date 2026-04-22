<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        // 1. Validasi
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:pelatih,atlet',
            'g-recaptcha-response' => 'recaptcha',
        ];

        // Validasi conditional sesuai kolom database lu
        if ($request->role == 'atlet') {
            $rules['file_foto_3x4_atlet'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
            $rules['file_kk_atlet'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
            $rules['nisn'] = 'required|unique:users,nisn';
            $rules['level'] = 'required|in:Pemula,Menengah,Mahir';
            $rules['tinggi_badan'] = 'required|numeric';
            $rules['berat_badan'] = 'required|numeric';
            $rules['file_kartu_pelajar'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
        } else {
            $rules['file_foto_3x4_pelatih'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
            $rules['file_kk_pelatih'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
            $rules['phone'] = 'required|numeric';
            $rules['file_ktp'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
            $rules['file_sertifikat_pelatih'] = 'required|mimes:pdf,png,jpg,jpeg|max:5120';
        }

        $request->validate($rules);

        // 2. Persiapan Data
        $data = $request->except(['password', 'password_confirmation', 'g-recaptcha-response']);
        $data['password'] = Hash::make($request->password);
        $data['is_approved'] = false;
        
        // Folder Upload
        $destinationPath = public_path('uploads/documents');
        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // 3. Proses Upload File
        // Daftar semua field yang mungkin diupload
        $allPossibleFiles = [
            'file_foto_3x4_atlet', 'file_kk_atlet', 'file_kartu_pelajar', 'file_sertifikat_kejuaraan', 'file_foto_kejuaraan',
            'file_foto_3x4_pelatih', 'file_kk_pelatih', 'file_ktp', 'file_sertifikat_pelatih', 'file_daftar_prestasi'
        ];

        foreach ($allPossibleFiles as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . $field . '_' . str_replace(' ', '_', $request->name) . '.' . $file->getClientOriginalExtension();
                $targetPath = $destinationPath . '/' . $fileName;

                if (copy($file->getRealPath(), $targetPath)) {
                    if (file_exists($targetPath) && filesize($targetPath) > 0) {
                        $data[$field] = 'uploads/documents/' . $fileName;
                    }
                }
            }
        }

        // 4. Create User
        User::create($data);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Superadmin akan meninjau data Anda.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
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