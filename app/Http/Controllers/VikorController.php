<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VikorController extends Controller
{
    public function index()
    {
        $alternatifs = Alternatif::with('nilaiAlternatif')->get();
        $kriterias = Kriteria::all();

        if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
            return view('vikor.index', [
                'alternatifs' => collect(),
                'kriterias' => collect(),
                'f_star' => [],
                'f_minus' => [],
                'S' => [],
                'R' => [],
                'Q' => [],
                'ranking' => []
            ]);
        }

        $matrixNilai = [];
        foreach ($alternatifs as $alternatif) {
            foreach ($kriterias as $kriteria) {
                $nilaiRelasi = $alternatif->nilaiAlternatif->where('kriteria_id', $kriteria->id)->first();
                $matrixNilai[$alternatif->id][$kriteria->id] = $nilaiRelasi ? (float) $nilaiRelasi->nilai : 0.0;
            }
        }

        $f_star = [];
        $f_minus = [];

        foreach ($kriterias as $kriteria) {
            $nilaiKriteriaArray = array_column($matrixNilai, $kriteria->id);

            if (empty($nilaiKriteriaArray)) {
                $f_star[$kriteria->id] = 0.0;
                $f_minus[$kriteria->id] = 0.0;
                continue;
            }

            if ($kriteria->jenis === 'benefit') {
                $f_star[$kriteria->id] = max($nilaiKriteriaArray);
                $f_minus[$kriteria->id] = min($nilaiKriteriaArray);
            } else { // cost
                $f_star[$kriteria->id] = min($nilaiKriteriaArray); // f* untuk cost adalah MIN
                $f_minus[$kriteria->id] = max($nilaiKriteriaArray); // f- untuk cost adalah MAX
            }
        }

        $S = [];
        $R = [];

        foreach ($matrixNilai as $alternatifId => $nilaiKriteriaAlternatif) {
            $s_i = 0.0;
            $r_i = 0.0;

            foreach ($nilaiKriteriaAlternatif as $kriteriaId => $nilai) {
                $kriteria = $kriterias->where('id', $kriteriaId)->first();

                if (!$kriteria || !is_numeric($kriteria->bobot)) {
                    continue;
                }

                $bobot = (float) $kriteria->bobot;

                $f_star_k = $f_star[$kriteriaId] ?? 0.0;
                $f_minus_k = $f_minus[$kriteriaId] ?? 0.0;

                $normal = 0.0;
                $denominator = 0.0; // Inisialisasi

                if ($kriteria->jenis === 'benefit') {
                    $denominator = ($f_star_k - $f_minus_k);
                    if ($denominator != 0) {
                        $normal = ($f_star_k - $nilai) / $denominator;
                    }
                } else { // cost
                    $denominator = ($f_minus_k - $f_star_k); // Penyebut untuk cost: f- MINUS f*
                    if ($denominator != 0) {
                        $normal = ($nilai - $f_star_k) / $denominator; // Pembilang untuk cost: nilai MINUS f*
                    }
                }

                $weightedNormalizedValue = $bobot * $normal;
                $s_i += $weightedNormalizedValue;
                $r_i = max($r_i, $weightedNormalizedValue);
            }

            $S[$alternatifId] = $s_i;
            $R[$alternatifId] = $r_i;
        }

        $S_min = !empty($S) ? min($S) : 0.0;
        $S_max = !empty($S) ? max($S) : 0.0;
        $R_min = !empty($R) ? min($R) : 0.0;
        $R_max = !empty($R) ? max($R) : 0.0;

        $Q = [];
        $v = 0.5;

        foreach ($S as $alternatifId => $s_i) {
            $r_i = $R[$alternatifId];
            $q_i = 0.0;

            $denom_S = ($S_max - $S_min);
            $denom_R = ($R_max - $R_min);

            $term_S = ($denom_S != 0) ? (($s_i - $S_min) / $denom_S) : 0.0;
            $term_R = ($denom_R != 0) ? (($r_i - $R_min) / $denom_R) : 0.0;

            $q_i = $v * $term_S + (1 - $v) * $term_R;

            $Q[$alternatifId] = $q_i;
        }

        asort($Q);

        $ranking = [];
        $rank = 1;
        foreach ($Q as $alternatifId => $q_value) {
            $alternatif = $alternatifs->where('id', $alternatifId)->first();
            if ($alternatif) {
                $ranking[$alternatifId] = [
                    'alternatif' => $alternatif->nama,
                    'Q_value' => $q_value,
                    'rank' => $rank++,
                ];
            }
        }

        return view('vikor.index', compact(
            'alternatifs',
            'kriterias',
            'f_star',
            'f_minus',
            'S',
            'R',
            'Q',
            'ranking',
            'matrixNilai'
        ));
    }


    public function exportPDF()
    {
        // Ambil ulang data yang sama seperti index()
        $alternatifs = Alternatif::with('nilaiAlternatif')->get();
        $kriterias = Kriteria::all();

        // Panggil perhitungan dari index()
        $data = $this->index()->getData();

        $pdf = Pdf::loadView('vikor.pdf', [
            'ranking' => $data['ranking'],
            'Q' => $data['Q'],
            'S' => $data['S'],
            'R' => $data['R'],
            'alternatifs' => $data['alternatifs'],
            'kriterias' => $data['kriterias']
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Hasil_Perengkingan_VIKOR.pdf');
    }
}
