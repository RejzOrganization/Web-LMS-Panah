<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BeritaController extends Controller
{
    /**
     * Tampilan untuk Publik (Beranda)
     */
    public function welcome()
    {
        // Ambil 9 berita terbaru untuk di halaman welcome
        $beritas = Berita::with('user')->latest()->take(9)->get();
        return view('welcome', compact('beritas'));
    }

    /**
     * Tampilan untuk Publik (Semua Berita)
     */
    public function allBerita()
    {
        // Ambil semua berita dengan pagination 12 data per halaman
        $allBeritas = Berita::with('user')->latest()->paginate(12);
        return view('berita.index', compact('allBeritas'));
    }

    /**
     * Tampilan untuk Admin (List Tabel Berita)
     */
    public function index()
    {
        // Biasanya ini dipakai untuk halaman admin/berita (tabel manajemen)
        $beritas = Berita::with('user')->latest()->get();
        return view('dashboard.admin.berita', compact('beritas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'link' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'isi.required' => 'Isi berita tidak boleh kosong.',
            'link.url' => 'Format tautan tidak valid (gunakan http:// atau https://).',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        try {
            $data = [
                'user_id' => Auth::id(),
                'judul' => $request->judul,
                'isi' => $request->isi,
                'link' => $request->link,
            ];

            if ($request->hasFile('gambar')) {
                $path = public_path('uploads/berita');
                if (!File::isDirectory($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }
                $file = $request->file('gambar');
                $nama_file = time() . "_" . $file->getClientOriginalName();
                $file->move($path, $nama_file);
                $data['gambar'] = $nama_file;
            }

            Berita::create($data);
            return back()->with('success', 'Berita berhasil dipublikasikan!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan berita.']);
        }
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'link' => 'nullable|url',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'isi.required' => 'Konten berita wajib diisi.',
            'link.url' => 'Format tautan tidak valid.',
            'gambar.max' => 'Gambar maksimal 2MB.',
        ]);

        try {
            $data = [
                'judul' => $request->judul,
                'isi' => $request->isi,
                'link' => $request->link,
            ];

            if ($request->hasFile('gambar')) {
                if ($berita->gambar && file_exists(public_path('uploads/berita/' . $berita->gambar))) {
                    @unlink(public_path('uploads/berita/' . $berita->gambar));
                }
                $file = $request->file('gambar');
                $nama_file = time() . "_" . $file->getClientOriginalName();
                $file->move(public_path('uploads/berita'), $nama_file);
                $data['gambar'] = $nama_file;
            }

            $berita->update($data);
            return back()->with('success', 'Berita berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal memperbarui berita.']);
        }
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->gambar && file_exists(public_path('uploads/berita/' . $berita->gambar))) {
            @unlink(public_path('uploads/berita/' . $berita->gambar));
        }
        $berita->delete();
        return back()->with('success', 'Berita berhasil dihapus!');
    }
}