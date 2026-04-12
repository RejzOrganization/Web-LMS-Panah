<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Atlet (Murid)
        if ($user->role == 'atlet') {

            // Materi per minggu
            $materis = Materi::where('level_target', $user->level)
                             ->orderBy('minggu_ke', 'asc')
                             ->get()
                             ->groupBy('minggu_ke');

            // Quiz per munggu untuk timeline
            $quiz = Quiz::where('is_active', true)
                        ->whereNotNull('minggu')
                        ->get()
                        ->groupBy(function ($item) {
                            return $item->minggu;
                        });

            // Tugas per minggu
            $tugas = Tugas::latest()
                        ->get()
                        ->groupBy('minggu');

            // Tugas yang sudah dikerjakan user
            $pengumpulan = PengumpulanTugas::where('user_id', $user->id)
                            ->pluck('tugas_id')
                            ->toArray();

            $allMinggu = collect()
                ->merge($materis->keys())
                ->merge($quiz->keys())
                ->merge($tugas->keys())
                ->filter()
                ->unique()
                ->sort()
                ->values();

            return view('dashboard.atlet.atlet', compact(
                'materis',
                'quiz',
                'tugas',
                'pengumpulan',
                'allMinggu'
            ));
        }

        // 2. Super Admin
        if ($user->role == 'super_admin') {
            $pendingUsers = User::where('is_approved', false)->where('role', '!=', 'super_admin')->get();
            $allAtlet = User::where('role', 'atlet')->where('is_approved', true)->get();
            $allPelatih = User::where('role', 'pelatih')->where('is_approved', true)->get();
            
            $allAdmin = User::where('role', 'admin')->get();

            return view('dashboard.superAdmin.superAdmin', compact('pendingUsers', 'allAtlet', 'allPelatih', 'allAdmin'));
        }

        // 3. Admin
        if ($user->role == 'admin') {
            return view('dashboard.admin.admin');
        }

        // 4. Pelatih
        if ($user->role == 'pelatih') {
            $materiSaya = Materi::where('user_id', $user->id)->get();
            $totalTugas = Tugas::where('user_id', $user->id)->count();
            $totalQuiz = Quiz::where('created_by', $user->id)->count();
            $tugasTerbaru = Tugas::where('user_id', $user->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();

            $quizTerbaru = Quiz::where('created_by', $user->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();

            return view('dashboard.pelatih.pelatih', compact(
                'materiSaya',
                'totalTugas',
                'totalQuiz',
                'tugasTerbaru',
                'quizTerbaru'
            ));
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'Role akun tidak dikenali.');
    }
}