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
            'judul' => 'required',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer',
            'level_target' => 'required|in:Pemula,Menengah,Mahir',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // Max 2MB
        ]);

        $data = [
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'minggu_ke' => $request->minggu_ke,
            'level_target' => $request->level_target,
            'video_url' => $request->video_url,
        ];

        // Proses Upload Gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/materi'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        Materi::create($data);

        return back()->with('success', 'Materi Berhasil Dibuat!');
    }

    public function show($id)
    {
        // Ambil data materi berdasarkan ID, atau munculkan 404 jika tidak ada
        $materi = Materi::with('pelatih')->findOrFail($id);

        return view('dashboard/pelatih.materi_detail', compact('materi'));
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        // Hapus file gambar jika ada di folder public
        if ($materi->gambar) {
            $path = public_path('uploads/materi/' . $materi->gambar);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus!');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('dashboard/pelatih.edit_materi', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer',
            'level_target' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'minggu_ke' => $request->minggu_ke,
            'level_target' => $request->level_target,
            'video_url' => $request->video_url,
        ];

        if ($request->hasFile('gambar')) {
            // Hapus foto lama jika ada lampiran baru
            if ($materi->gambar) {
                @unlink(public_path('uploads/materi/' . $materi->gambar));
            }
            
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/materi'), $nama_file);
            $data['gambar'] = $nama_file;
        }

        $materi->update($data);

        return redirect()->route('pelatih.dashboard')->with('success', 'Materi berhasil diperbarui!');
    }
}