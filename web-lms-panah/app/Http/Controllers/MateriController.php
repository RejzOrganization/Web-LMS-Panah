<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer',
            'level_target' => 'required|in:SD,SMP,SMK',
        ]);

        Materi::create([
            'user_id' => Auth::id(), // ID Guru yang login
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'minggu_ke' => $request->minggu_ke,
            'level_target' => $request->level_target,
            'video_url' => $request->video_url,
        ]);

        return back()->with('success', 'Materi berhasil ditambahkan!');
    }
}