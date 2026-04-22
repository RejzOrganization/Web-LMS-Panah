<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use App\Models\User;

class ProfileController extends Controller
{
    public function index($id = null)
    {
        $user = $id ? User::findOrFail($id) : Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user_id ? User::findOrFail($request->user_id) : Auth::user();

        // 1. Validasi Dasar
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Data Umum
        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 3. Folder Upload
        $destinationPath = public_path('uploads/documents');
        if (!File::isDirectory($destinationPath)) File::makeDirectory($destinationPath, 0755, true);

        // Upload Helper
        $uploadFile = function($field) use ($request, $user, $destinationPath) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . $field . '_' . str_replace(' ', '_', $user->name) . '.' . $file->getClientOriginalExtension();
                if (copy($file->getRealPath(), $destinationPath . '/' . $fileName)) {
                    return 'uploads/documents/' . $fileName;
                }
            }
            return null;
        };

        // 4. Update Field & File Berdasarkan Role
        if ($user->role == 'atlet') {
            $user->tinggi_badan = $request->tinggi_badan;
            $user->berat_badan = $request->berat_badan;
            
            // Upload File Atlet
            if ($path = $uploadFile('file_foto_3x4_atlet')) $user->file_foto_3x4_atlet = $path;
            if ($path = $uploadFile('file_kk_atlet')) $user->file_kk_atlet = $path;
            if ($path = $uploadFile('file_kartu_pelajar')) $user->file_kartu_pelajar = $path;
            if ($path = $uploadFile('file_sertifikat_kejuaraan')) $user->file_sertifikat_kejuaraan = $path;
            if ($path = $uploadFile('file_foto_kejuaraan')) $user->file_foto_kejuaraan = $path;

        } else {
            $user->phone = $request->phone;

            // Upload File Pelatih
            if ($path = $uploadFile('file_foto_3x4_pelatih')) $user->file_foto_3x4_pelatih = $path;
            if ($path = $uploadFile('file_kk_pelatih')) $user->file_kk_pelatih = $path;
            if ($path = $uploadFile('file_ktp')) $user->file_ktp = $path;
            if ($path = $uploadFile('file_sertifikat_pelatih')) $user->file_sertifikat_pelatih = $path;
            if ($path = $uploadFile('file_daftar_prestasi')) $user->file_daftar_prestasi = $path;
        }

        // 5. Update Avatar (Common)
        if ($request->hasFile('avatar')) {
            $avatarPath = public_path('uploads/avatars');
            if (!File::isDirectory($avatarPath)) File::makeDirectory($avatarPath, 0755, true);
            
            $file = $request->file('avatar');
            $fileName = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            if (copy($file->getRealPath(), $avatarPath . '/' . $fileName)) {
                $user->avatar = $fileName;
            }
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}