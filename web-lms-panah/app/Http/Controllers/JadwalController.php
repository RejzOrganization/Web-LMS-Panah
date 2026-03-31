<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::where('user_id', Auth::id())->get();
        return view('jadwal.pelatih.jadwal', compact('jadwals'));
    }

public function store(Request $request)
{
    $request->validate([
        'pertemuan_ke' => 'required|integer',
        'hari' => 'required',
        'tanggal' => 'required|date',
        'waktu_awal' => 'required',
        'waktu_akhir' => 'required|after:waktu_awal'
    ]);

    $bentrok = Jadwal::where('user_id', Auth::id())
        ->where('tanggal', $request->tanggal)
        ->where(function ($query) use ($request) {
            $query->whereBetween('waktu_awal', [$request->waktu_awal, $request->waktu_akhir])
                  ->orWhereBetween('waktu_akhir', [$request->waktu_awal, $request->waktu_akhir])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('waktu_awal', '<=', $request->waktu_awal)
                        ->where('waktu_akhir', '>=', $request->waktu_akhir);
                  });
        })
        ->exists();

    if ($bentrok) {
        return back()->with('error', 'Jadwal bentrok dengan jadwal lain!');
    }

    Jadwal::create([
        'user_id' => Auth::id(),
        'pertemuan_ke' => $request->pertemuan_ke,
        'hari' => $request->hari,
        'tanggal' => $request->tanggal,
        'waktu_awal' => $request->waktu_awal,
        'waktu_akhir' => $request->waktu_akhir,
    ]);

    return back()->with('success', 'Jadwal berhasil ditambahkan!');
}

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::where('user_id', Auth::id())
                        ->findOrFail($id);

        $request->validate([
            'pertemuan_ke' => 'required|integer',
            'hari' => 'required',
            'tanggal' => 'required|date',
            'waktu_awal' => 'required',
            'waktu_akhir' => 'required|after:waktu_awal'
        ]);

        $jadwal->update([
            'pertemuan_ke' => $request->pertemuan_ke,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'waktu_awal' => $request->waktu_awal,
            'waktu_akhir' => $request->waktu_akhir,
        ]);
        $bentrok = Jadwal::where('user_id', Auth::id())
                    ->where('tanggal', $request->tanggal)
                    ->where('id', '!=', $id)
                    ->where(function ($query) use ($request) {
                        $query->whereBetween('waktu_awal', [$request->waktu_awal, $request->waktu_akhir])
                            ->orWhereBetween('waktu_akhir', [$request->waktu_awal, $request->waktu_akhir])
                            ->orWhere(function ($q) use ($request) {
                                $q->where('waktu_awal', '<=', $request->waktu_awal)->where('waktu_akhir', '>=', $request->waktu_akhir);
                            });
                    })
                    ->exists();
                    if ($bentrok) {
                        return back()->with('error', 'Jadwal bentrok!');
                    }

            return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Jadwal::where('user_id', Auth::id())
              ->findOrFail($id)
              ->delete();

        return back()->with('success', 'Jadwal berhasil dihapus!');
    }
    public function atlet()
    {
        $jadwals = Jadwal::orderBy('tanggal')->orderBy('waktu_awal')->get();

        return view('jadwal.atlet.jadwal', compact('jadwals'));
    }
}