<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $id = $request->input('id');

        // $query = Tugas::where('user_id', Auth::id());
        $query = Tugas::with('pelatih');

        // Filter by ID (prioritas utama)
        if ($id) {
            $query->where('id', $id);
        }

        // Filter search (kalau tidak pakai id)
        if ($search && !$id) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $tugas = $query->latest()->get();

        return view('pelatih.tugas', compact('tugas', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'deadline' => 'required|date',
            'minggu' => 'required|integer|min:1'
        ]);

        $fileName = null;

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
            'file' => $fileName,
            'minggu' => $request->minggu 
        ]);

        return back()->with('success', 'Tugas berhasil dibuat!');
    }
    public function atlet(Request $request)
    {
        $search = $request->input('search');
        $id = $request->input('id');
        $query = Tugas::with(['pengumpulan' => function($q) {
            $q->where('user_id', Auth::id());
         }]);
        if ($id) {
            $query->where('id', $id);
        }
        if ($search && !$id) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $tugas = $query->latest()->get();
        return view('atlet.tugas', compact('tugas', 'search'));
    }

    public function kumpul(Request $request)
    {
  
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'jawaban_text' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,png|max:2048',
            'link' => 'nullable|url'
        ]);

        if (!$request->jawaban_text && !$request->file && !$request->link) {
            return back()->with('error', 'Minimal isi salah satu: jawaban, file, atau link!');
        }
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

        $jawaban = PengumpulanTugas::where('tugas_id', $id)
                ->where('user_id', Auth::id())
                ->first();

        return view('atlet.detail_tugas', compact('tugas', 'jawaban'));
    }
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);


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
            'deadline' => 'required|date',
            'minggu' => 'required|integer|min:1'
        ]);

        $fileName = $tugas->file;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/tugas'), $fileName);
        }

        $tugas->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'file' => $fileName,
            'minggu' => $request->minggu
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