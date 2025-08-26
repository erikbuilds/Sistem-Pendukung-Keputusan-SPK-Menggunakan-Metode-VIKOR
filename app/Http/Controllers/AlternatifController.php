<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;



class AlternatifController extends Controller
{

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('file');
        $data = Excel::toArray([], $file)[0];

        if (count($data) < 2) {
            return back()->withErrors(['file' => 'File harus memiliki header dan minimal 1 baris data.']);
        }

        $headers = $data[0];
        unset($data[0]);

        foreach ($data as $row) {
            $structured = [];
            foreach ($headers as $i => $header) {
                if (isset($row[$i])) {
                    $structured[$header] = $row[$i];
                }
            }
            Alternatif::create([
                'nama' => $structured[$headers[0]] ?? 'Tanpa Nama',
                'data' => json_encode($structured)
            ]);
        }

        return redirect()->back()->with('success', 'File berhasil diunggah dan data disimpan.');
    }

    public function index(Request $request)
    {
        $query = Alternatif::query();

        // Search
        if ($search = $request->input('search')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        // Sorting
        $sort = in_array($request->input('sort'), ['nama']) ? $request->input('sort') : 'nama';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $alternatifs = $query->orderBy($sort, $direction)->paginate(10)->withQueryString();

        return view('alternatif.index', compact('alternatifs', 'sort', 'direction', 'search'));
    }

    public function destroySelected(Request $request)
    {
        $ids = explode(",", $request->ids);
        Alternatif::whereIn('id', $ids)->delete();

        return redirect()->route('alternatif.index')->with('success', 'Alternatif yang dipilih berhasil dihapus!');
    }

    public function destroyAll()
    {
        DB::table('nilai_alternatifs')->delete();
        DB::table('alternatifs')->delete();

        return redirect()->back()->with('success', 'Semua data alternatif berhasil dihapus.');
    }
    public function create()
    {
        return view('alternatif.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        Alternatif::create($request->all());
        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function edit(Alternatif $alternatif)
    {
        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $request->validate(['nama' => 'required']);
        $alternatif->update($request->all());
        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();

        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil dihapus.');
    }
}
