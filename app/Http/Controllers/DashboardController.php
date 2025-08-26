<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $alternatifCount = Alternatif::count();
        $kriteriaCount = Kriteria::count();

        $dominantType = \App\Models\Kriteria::select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')
            ->orderByDesc('total')
            ->first();


        return view('dashboard', compact('alternatifCount', 'kriteriaCount', 'dominantType'));
    }
}
