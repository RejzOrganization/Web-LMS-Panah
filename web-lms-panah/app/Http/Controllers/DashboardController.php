<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Atlet (Murid)
        if ($user->role == 'atlet') {
            $materis = Materi::where('level_target', $user->level)
                             ->orderBy('minggu_ke', 'asc')
                             ->get()
                             ->groupBy('minggu_ke');
            return view('dashboard.atlet.atlet', compact('materis'));
        }

        // 2. Super Admin
        if ($user->role == 'super_admin') {
            $pendingUsers = User::where('is_approved', false)->where('role', '!=', 'super_admin')->get();
            $allAtlet = User::where('role', 'atlet')->where('is_approved', true)->get();
            $allPelatih = User::where('role', 'pelatih')->where('is_approved', true)->get();
            
            // TAMBAHAN: Ambil data Admin agar tidak error Undefined Variable
            $allAdmin = User::where('role', 'admin')->get();

            return view('dashboard.superAdmin.superAdmin', compact('pendingUsers', 'allAtlet', 'allPelatih', 'allAdmin'));
        }

        // 3. Admin (Berita)
        if ($user->role == 'admin') {
            return view('dashboard.admin.admin');
        }

        // 4. Pelatih (Guru)
        if ($user->role == 'pelatih') {
            $materiSaya = Materi::where('user_id', $user->id)->get();
            return view('dashboard.pelatih.pelatih', compact('materiSaya'));
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'Role akun tidak dikenali.');
    }
}