<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;
use Illuminate\Http\Request;

class NilaiAlternatifController extends Controller
{
    public function index()
    {
        $nilai_alternatifs = NilaiAlternatif::with(['alternatif', 'kriteria'])->get();
        $alternatifs = Alternatif::with('nilaiAlternatif')->get(); // Ambil semua alternatif
        $kriterias = Kriteria::all(); // Ambil semua kriteria

        return view('nilai-alternatif.index', compact('nilai_alternatifs', 'alternatifs', 'kriterias'));
    }


    public function create()
    {
        $alternatifs = Alternatif::all();
        $kriterias = Kriteria::with('opsi')->get(); // <-- penting!
        return view('nilai-alternatif.create', compact('alternatifs', 'kriterias'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'alternatif_id' => 'required',
            'nilai' => 'required|array', // Nilai harus berbentuk array
            'nilai.*' => 'required|numeric' // Setiap nilai dalam array harus numerik
        ]);

        $alternatif_id = $request->input('alternatif_id');

        foreach ($request->input('nilai') as $kriteria_id => $nilai) {
            NilaiAlternatif::create([
                'alternatif_id' => $alternatif_id,
                'kriteria_id' => $kriteria_id,
                'nilai' => $nilai
            ]);
        }

        return redirect()->route('nilai-alternatif.index')->with('success', 'Nilai berhasil ditambahkan.');
    }


    public function edit($alternatif_id)
    {
        $alternatif = Alternatif::findOrFail($alternatif_id);
        $kriterias = Kriteria::with('opsi')->get(); // <-- penting!
        $nilai_alternatifs = NilaiAlternatif::where('alternatif_id', $alternatif_id)->get();

        return view('nilai-alternatif.edit', compact('alternatif', 'kriterias', 'nilai_alternatifs'));
    }



    public function update(Request $request, $alternatif_id)
    {
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric'
        ]);

        foreach ($request->input('nilai') as $kriteria_id => $nilai) {
            NilaiAlternatif::updateOrCreate(
                ['alternatif_id' => $alternatif_id, 'kriteria_id' => $kriteria_id],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('nilai-alternatif.index')->with('success', 'Nilai berhasil diperbarui.');
    }


    public function destroy(NilaiAlternatif $nilai_alternatif)
    {
        $nilai_alternatif->delete();
        return redirect()->route('nilai-alternatif.index')->with('success', 'Nilai berhasil dihapus.');
    }

    public function massDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (count($ids) > 0) {
            NilaiAlternatif::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Data berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Tidak ada data yang dipilih.');
    }
}
