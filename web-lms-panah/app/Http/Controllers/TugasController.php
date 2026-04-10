<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    // =========================
    // 👨‍🏫 PELATIH - LIHAT TUGAS
    // =========================
    public function index()
    {
        $tugas = Tugas::where('user_id', Auth::id())->latest()->get();
        return view('pelatih.tugas', compact('tugas'));
    }

    // =========================
    // 👨‍🏫 BUAT TUGAS
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'deadline' => 'required|date'
        ]);

        $fileName = null;

        // upload file (opsional)
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tugas'), $fileName);
        }

        Tugas::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'file' => $fileName
        ]);

        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    // =========================
    // 🧍 ATLET - LIHAT TUGAS
    // =========================
    public function atlet()
    {
        $tugas = Tugas::with(['pengumpulan' => function($q) {
            $q->where('user_id', Auth::id());
        }])->latest()->get();

        return view('atlet.tugas', compact('tugas'));
    }

    // =========================
    // 🧍 ATLET - KUMPULKAN
    // =========================
    public function kumpul(Request $request)
    {
        // 🔥 VALIDASI DASAR
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'jawaban_text' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,png|max:2048',
            'link' => 'nullable|url'
        ]);

        // 🔥 VALIDASI KHUSUS: MINIMAL 1 HARUS DIISI
        if (!$request->jawaban_text && !$request->file && !$request->link) {
            return back()->with('error', 'Minimal isi salah satu: jawaban, file, atau link!');
        }

        // 🔥 CEK SUDAH PERNAH KUMPUL
        $cek = PengumpulanTugas::where('tugas_id', $request->tugas_id)
                ->where('user_id', Auth::id())
                ->first();

        if ($cek) {
            return back()->with('error', 'Tugas sudah dikumpulkan!');
        }

        $fileName = null;

        // upload file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/jawaban'), $fileName);
        }

        PengumpulanTugas::create([
            'tugas_id' => $request->tugas_id,
            'user_id' => Auth::id(),
            'jawaban_text' => $request->jawaban_text,
            'file' => $fileName,
            'link' => $request->link
        ]);

        return redirect()->route('tugas.atlet')->with('success', 'Berhasil dikumpulkan!');
    }

    // =========================
    // 👨‍🏫 NILAI + KOMENTAR
    // =========================
    public function nilai(Request $request, $id)
    {
        $data = PengumpulanTugas::findOrFail($id);

        $request->validate([
            'nilai' => 'nullable|integer',
            'komentar' => 'nullable|string'
        ]);

        $data->update([
            'nilai' => $request->nilai,
            'komentar' => $request->komentar
        ]);

        return back()->with('success', 'Nilai & komentar berhasil disimpan!');
    }
    public function detail($id)
    {
        $tugas = Tugas::with('pengumpulan')->findOrFail($id);

        // cek apakah atlet sudah pernah mengumpulkan
        $jawaban = PengumpulanTugas::where('tugas_id', $id)
                ->where('user_id', Auth::id())
                ->first();

        return view('atlet.detail_tugas', compact('tugas', 'jawaban'));
    }
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);

        // pastikan hanya pemilik yang bisa edit
        if ($tugas->user_id != Auth::id()) {
            abort(403);
        }

        return view('pelatih.edit_tugas', compact('tugas'));
    }
    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'deadline' => 'required|date'
        ]);

        $fileName = $tugas->file;

        // jika upload file baru
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/tugas'), $fileName);
        }

        $tugas->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'file' => $fileName
        ]);

        return redirect()->route('tugas.pelatih')->with('success', 'Tugas berhasil diupdate!');
    }
    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        if ($tugas->user_id != Auth::id()) {
            abort(403);
        }

        $tugas->delete();

        return back()->with('success', 'Tugas berhasil dihapus!');
    }
}