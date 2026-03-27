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

        // Logika untuk Murid
        if ($user->role == 'murid') {
            $materis = Materi::where('level_target', $user->level)
                             ->orderBy('minggu_ke', 'asc')
                             ->get()
                             ->groupBy('minggu_ke');

            return view('dashboard.murid', compact('materis'));
        }

        // Logika untuk Guru
        if ($user->role == 'guru') {
            $materiSaya = Materi::where('user_id', $user->id)->get();
            return view('dashboard.guru', compact('materiSaya'));
        }

        // Default untuk Admin
        return view('dashboard.admin');
    }
}