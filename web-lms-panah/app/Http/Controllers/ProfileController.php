<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function index($id = null) {
        if ($id && Auth::user()->role === 'super_admin') {
            $user = User::findOrFail($id);
            $editByAdmin = true;
        } else {
            $user = Auth::user();
            $editByAdmin = false;
        }
        return view('profile.index', compact('user', 'editByAdmin'));
    }

    public function update(Request $request) {
        $isSuperAdmin = Auth::user()->role === 'super_admin';
        $userId = ($request->has('user_id') && $isSuperAdmin) ? $request->user_id : Auth::id();
        $user = User::findOrFail($userId);

        // Validasi dasar
        $rules = [
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];

        // Super Admin boleh edit Email & NISN & Level, User biasa tidak boleh
        if ($isSuperAdmin) {
            $rules['email'] = 'required|email|unique:users,email,'.$user->id;
            if ($user->role == 'atlet') {
                $rules['nisn'] = 'required|unique:users,nisn,'.$user->id;
                $rules['level'] = 'required|in:Pemula,Menengah,Mahir';
            }
        }

        if ($user->role == 'atlet') {
            $rules['document'] = 'nullable|mimes:pdf|max:5120';
            $rules['file_cedera'] = 'nullable|mimes:pdf|max:5120';
            $rules['file_prestasi'] = 'nullable|mimes:pdf|max:5120';
        }

        $request->validate($rules);

        // Update data dasar
        $user->name = $request->name;
        
        if ($isSuperAdmin) {
            $user->email = $request->email;
            if ($user->role == 'atlet') {
                $user->nisn = $request->nisn;
                $user->level = $request->level;
            }
        }

        if($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Handle Avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar) @unlink(public_path('uploads/avatars/'.$user->avatar));
            $fileName = time().'_avatar_'.$user->id.'.'.$request->avatar->extension();
            $request->avatar->move(public_path('uploads/avatars'), $fileName);
            $user->avatar = $fileName;
        }

        // Handle Berkas PDF (Daftar, Cedera, Prestasi)
        $files = [
            'document' => 'document_path',
            'file_cedera' => 'file_cedera',
            'file_prestasi' => 'file_prestasi'
        ];

        foreach($files as $inputName => $dbColumn) {
            if ($request->hasFile($inputName)) {
                if ($user->$dbColumn) @unlink(public_path($user->$dbColumn));
                $fileName = time().'_'.$inputName.'_'.$user->id.'.pdf';
                $path = ($inputName == 'document') ? 'uploads/documents' : 'uploads/documents/atlet';
                $request->file($inputName)->move(public_path($path), $fileName);
                $user->$dbColumn = $path.'/'.$fileName;
            }
        }

        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}