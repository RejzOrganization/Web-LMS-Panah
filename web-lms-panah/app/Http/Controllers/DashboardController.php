<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Logika untuk Atlet (Murid)
        if ($user->role == 'atlet') {
            $materis = Materi::where('level_target', $user->level)
                             ->orderBy('minggu_ke', 'asc')
                             ->get()
                             ->groupBy('minggu_ke');

            return view('dashboard.murid', compact('materis'));
        }

        // 2. Logika untuk Pelatih (Guru)
        if ($user->role == 'pelatih') {
            $materiSaya = Materi::where('user_id', $user->id)->get();
            return view('dashboard.guru', compact('materiSaya'));
        }

        // 3. Logika untuk Super Admin
        if ($user->role == 'super_admin') {
            // Pastikan kamu sudah membuat file: resources/views/dashboard/admin.blade.php
            return view('dashboard.admin');
        }

        // 4. Pengaman: Jika role tidak dikenali atau None
        // Kita paksa logout agar tidak terjebak di loop error
        Auth::logout();
        return redirect()->route('login')->with('error', 'Role akun tidak dikenali.');
    }
}