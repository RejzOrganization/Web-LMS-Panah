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
        // 1. Validasi Input dengan Pesan Bahasa Indonesia + Input PDF
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'minggu_ke' => 'required|integer|min:1',
            'level_target' => 'required|in:Pemula,Menengah,Mahir',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', 
            'pdf' => 'nullable|mimes:pdf|max:10240', // Tambahan PDF
        ], [
            'judul.required' => 'Judul materi tidak boleh kosong.',
            'judul.max' => 'Judul materi terlalu panjang (maksimal 255 karakter).',
            'deskripsi.required' => 'Isi materi/deskripsi wajib diisi.',
            'minggu_ke.required' => 'Informasi minggu ke berapa materi ini muncul wajib diisi.',
            'minggu_ke.integer' => 'Input minggu harus berupa angka.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar yang didukung adalah JPG, PNG, dan JPEG.',
            'gambar.max' => 'Ukuran gambar terlalu besar (maksimal 2MB).',
            'pdf.mimes' => 'File pendukung harus berupa PDF.',
            'pdf.max' => 'Ukuran PDF maksimal 10MB.',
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

            // 2. Proses Upload Gambar (Simpan ke kolom thumbnail sesuai migrasimu)
            if ($request->hasFile('gambar')) {
                $path = public_path('uploads/materi');
                if (!File::isDirectory($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }

                $file = $request->file('gambar');
                $nama_file = time() . "_" . str_replace(' ', '_', $request->judul) . "." . $file->getClientOriginalExtension();
                $file->move($path, $nama_file);
                $data['thumbnail'] = $nama_file; // Diubah ke thumbnail sesuai migrasi
            }

            // 3. Proses Upload PDF
            if ($request->hasFile('pdf')) {
                $pathPdf = public_path('uploads/materi/pdf');
                if (!File::isDirectory($pathPdf)) {
                    File::makeDirectory($pathPdf, 0777, true, true);
                }

                $filePdf = $request->file('pdf');
                $nama_pdf = time() . "_pdf_" . str_replace(' ', '_', $request->judul) . ".pdf";
                $filePdf->move($pathPdf, $nama_pdf);
                $data['pdf_path'] = $nama_pdf;
            }

            // 4. Eksekusi Simpan
            Materi::create($data);

            return back()->with('success', 'Materi pembelajaran berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan materi: ' . $e->getMessage()]);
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
            'pdf' => 'nullable|mimes:pdf|max:10240',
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
                // Hapus file lama (kolom thumbnail)
                if ($materi->thumbnail && file_exists(public_path('uploads/materi/' . $materi->thumbnail))) {
                    @unlink(public_path('uploads/materi/' . $materi->thumbnail));
                }
                
                $file = $request->file('gambar');
                $nama_file = time() . "_" . str_replace(' ', '_', $request->judul) . "." . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/materi'), $nama_file);
                $data['thumbnail'] = $nama_file;
            }

            if ($request->hasFile('pdf')) {
                if ($materi->pdf_path && file_exists(public_path('uploads/materi/pdf/' . $materi->pdf_path))) {
                    @unlink(public_path('uploads/materi/pdf/' . $materi->pdf_path));
                }
                
                $filePdf = $request->file('pdf');
                $nama_pdf = time() . "_pdf_" . str_replace(' ', '_', $request->judul) . ".pdf";
                $filePdf->move(public_path('uploads/materi/pdf'), $nama_pdf);
                $data['pdf_path'] = $nama_pdf;
            }

            $materi->update($data);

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
            if ($materi->thumbnail && file_exists(public_path('uploads/materi/' . $materi->thumbnail))) {
                unlink(public_path('uploads/materi/' . $materi->thumbnail));
            }
            if ($materi->pdf_path && file_exists(public_path('uploads/materi/pdf/' . $materi->pdf_path))) {
                unlink(public_path('uploads/materi/pdf/' . $materi->pdf_path));
            }

            $materi->delete();
            return back()->with('success', 'Materi telah dihapus secara permanen.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus materi.');
        }
    }
}