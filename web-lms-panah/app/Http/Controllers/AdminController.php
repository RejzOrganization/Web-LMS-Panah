<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_approved' => true]);
        return back()->with('success', 'User ' . $user->name . ' telah disetujui.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        // Hapus file dokumen jika ada
        if ($user->document_path && file_exists(public_path($user->document_path))) {
            unlink(public_path($user->document_path));
        }
        $user->delete();
        return back()->with('error', 'Registrasi user ditolak dan data dihapus.');
    }

    public function destroyUser($id) {
        $user = User::findOrFail($id);
        if($user->role == 'super_admin') return back()->with('error', 'Tidak bisa menghapus sesama Super Admin!');
        
        // Hapus file berkas jika ada
        if($user->document_path) @unlink(public_path($user->document_path));
        if($user->avatar) @unlink(public_path('uploads/avatars/'.$user->avatar));
        
        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}