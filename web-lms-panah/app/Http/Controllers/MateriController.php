<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class MateriController extends Controller
{
    /**
     * Menyimpan materi baru yang dibuat pelatih.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input dengan Pesan Bahasa Indonesia
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer|min:1',
            'level_target' => 'required|in:Pemula,Menengah,Mahir',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', 
        ], [
            'judul.required' => 'Judul materi tidak boleh kosong.',
            'judul.max' => 'Judul materi terlalu panjang (maksimal 255 karakter).',
            'deskripsi.required' => 'Isi materi/deskripsi wajib diisi.',
            'minggu_ke.required' => 'Informasi minggu ke berapa materi ini muncul wajib diisi.',
            'minggu_ke.integer' => 'Input minggu harus berupa angka.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar yang didukung adalah JPG, PNG, dan JPEG.',
            'gambar.max' => 'Ukuran gambar terlalu besar (maksimal 2MB).',
        ]);

        try {
            $data = [
                'user_id' => Auth::id(),
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'minggu_ke' => $request->minggu_ke,
                'level_target' => $request->level_target,
                'video_url' => $request->video_url,
            ];

            // 2. Proses Upload Gambar
            if ($request->hasFile('gambar')) {
                $path = public_path('uploads/materi');
                
                // Buat folder otomatis jika belum ada
                if (!File::isDirectory($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }

                $file = $request->file('gambar');
                $nama_file = time() . "_" . str_replace(' ', '_', $request->judul) . "." . $file->getClientOriginalExtension();
                $file->move($path, $nama_file);
                $data['gambar'] = $nama_file;
            }

            // 3. Eksekusi Simpan
            Materi::create($data);

            return back()->with('success', 'Materi pembelajaran berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Jika gagal karena masalah database atau sistem lainnya
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan materi. Terjadi gangguan pada sistem.']);
        }
    }

    /**
     * Menampilkan detail materi (untuk Pelatih & Atlet).
     */
    public function show($id)
    {
        $materi = Materi::with('pelatih')->findOrFail($id);
        return view('dashboard.pelatih.materi_detail', compact('materi'));
    }

    /**
     * Menampilkan halaman edit materi.
     */
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('dashboard.pelatih.edit_materi', compact('materi'));
    }

    /**
     * Memperbarui data materi.
     */
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer',
            'level_target' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ], [
            'judul.required' => 'Judul tidak boleh kosong.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'gambar.max' => 'Ukuran file gambar maksimal 2MB.',
        ]);

        try {
            $data = [
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'minggu_ke' => $request->minggu_ke,
                'level_target' => $request->level_target,
                'video_url' => $request->video_url,
            ];

            if ($request->hasFile('gambar')) {
                // Hapus file lama jika ada penggantian gambar
                if ($materi->gambar && file_exists(public_path('uploads/materi/' . $materi->gambar))) {
                    @unlink(public_path('uploads/materi/' . $materi->gambar));
                }
                
                $file = $request->file('gambar');
                $nama_file = time() . "_" . str_replace(' ', '_', $request->judul) . "." . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/materi'), $nama_file);
                $data['gambar'] = $nama_file;
            }

            $materi->update($data);

            // Redirect ke dashboard utama (otomatis sesuai role)
            return redirect()->route('dashboard')->with('success', 'Materi berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui materi.']);
        }
    }

    /**
     * Menghapus materi secara permanen.
     */
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        try {
            // Hapus file fisik jika ada
            if ($materi->gambar && file_exists(public_path('uploads/materi/' . $materi->gambar))) {
                unlink(public_path('uploads/materi/' . $materi->gambar));
            }

            $materi->delete();
            return back()->with('success', 'Materi telah dihapus secara permanen.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus materi.');
        }
    }
}