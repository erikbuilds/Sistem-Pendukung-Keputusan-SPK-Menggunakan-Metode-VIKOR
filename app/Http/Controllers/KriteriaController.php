<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kriterias = Kriteria::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%");
        })
            ->orderBy('created_at', 'asc')  // urut dari yang paling lama
            ->paginate(10);

        return view('kriteria.index', compact('kriterias'));
    }



    public function create()
    {
        // Tampilkan form untuk menambah kriteria baru
        return view('kriteria.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
            'opsi_label' => 'required|array',
            'opsi_skor' => 'required|array',
            'opsi_label.*' => 'required|string',
            'opsi_skor.*' => 'required|integer',
        ]);

        // Simpan kriteria
        $kriteria = Kriteria::create($request->only('nama', 'jenis', 'bobot'));

        // Simpan opsi skor kriteria
        $opsiLabels = $request->input('opsi_label');
        $opsiSkor = $request->input('opsi_skor');

        foreach ($opsiLabels as $index => $label) {
            $skor = $opsiSkor[$index];
            $kriteria->opsi()->create([
                'label' => $label,
                'skor' => $skor,
            ]);
        }

        return redirect()->route('kriteria.index')->with('success', 'Kriteria dan opsi berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        $kriteria->load('opsi'); // untuk opsi nilai & skor
        return view('kriteria.edit', compact('kriteria'));
    }


    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
            'opsi_label' => 'nullable|array',
            'opsi_skor' => 'nullable|array',
            'opsi_id' => 'nullable|array',
        ]);

        $kriteria->update($request->only('nama', 'jenis', 'bobot'));

        // Opsi Nilai
        $existing_ids = $request->input('opsi_id', []);
        $labels = $request->input('opsi_label', []);
        $skors = $request->input('opsi_skor', []);

        $opsi_ids_terpakai = [];

        foreach ($labels as $i => $label) {
            $id = $existing_ids[$i] ?? null;
            $skor = $skors[$i];

            if ($id) {
                // Update opsi lama
                \App\Models\OpsiKriteria::where('id', $id)->update([
                    'label' => $label,
                    'skor' => $skor,
                ]);
                $opsi_ids_terpakai[] = $id;
            } else {
                // Tambah opsi baru
                $new = $kriteria->opsi()->create([
                    'label' => $label,
                    'skor' => $skor,
                ]);
                $opsi_ids_terpakai[] = $new->id;
            }
        }

        // Hapus opsi yang tidak dikirim (berarti dihapus oleh user di form)
        $kriteria->opsi()
            ->whereNotIn('id', $opsi_ids_terpakai)
            ->delete();

        return redirect()->route('kriteria.index')->with('success', 'Kriteria dan opsi berhasil diperbarui.');
    }


    public function destroy(Kriteria $kriteria)
    {
        // Hapus kriteria
        $kriteria->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }


    public function destroySelected(Request $request)
    {
        $ids = $request->input('selected', []);
        if (count($ids)) {
            Kriteria::whereIn('id', $ids)->delete();
            return redirect()->route('kriteria.index')->with('success', 'Beberapa kriteria berhasil dihapus.');
        }

        return redirect()->route('kriteria.index')->with('error', 'Tidak ada kriteria yang dipilih.');
    }
}
