<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;

class VikorController extends Controller
{
  public function index()
  {
    // Ambil semua alternatif dan kriteria
    $alternatifs = Alternatif::with('nilaiAlternatif')->get();
    $kriterias = Kriteria::all();

    // Inisialisasi arrays untuk max dan min values
    $maxValues = [];
    $minValues = [];

    // Menghitung nilai max dan min untuk setiap kriteria
    foreach ($kriterias as $kriteria) {
      $maxValues[$kriteria->id] = $alternatifs->max(function ($alternatif) use ($kriteria) {
        return $alternatif->nilaiAlternatif->where('kriteria_id', $kriteria->id)->first()->nilai ?? 0;
      });

      $minValues[$kriteria->id] = $alternatifs->min(function ($alternatif) use ($kriteria) {
        return $alternatif->nilaiAlternatif->where('kriteria_id', $kriteria->id)->first()->nilai ?? 0;
      });
    }

    // Ambil nilai-nilai untuk setiap kriteria
    $matrix = [];
    foreach ($alternatifs as $alternatif) {
      foreach ($kriterias as $kriteria) {
        $nilai = $alternatif->nilaiAlternatif->where('kriteria_id', $kriteria->id)->first();
        $matrix[$alternatif->id][$kriteria->id] = $nilai ? $nilai->nilai : 0;
      }
    }

    // Hitung f* dan f-
    $f_star = [];
    $f_minus = [];

    foreach ($kriterias as $kriteria) {
      $nilai_k = array_column(array_map(function ($item) use ($kriteria) {
        return $item[$kriteria->id];
      }, $matrix), null);

      if ($kriteria->jenis === 'benefit') {
        $f_star[$kriteria->id] = max($nilai_k);
        $f_minus[$kriteria->id] = min($nilai_k);
      } else {
        $f_star[$kriteria->id] = min($nilai_k);
        $f_minus[$kriteria->id] = max($nilai_k);
      }
    }

    // Hitung S dan R
    $S = [];
    $R = [];
    foreach ($matrix as $id => $nilai_kriteria) {
      $s_i = 0;
      $r_i = 0;

      foreach ($nilai_kriteria as $kriteria_id => $nilai) {
        $kriteria = $kriterias->where('id', $kriteria_id)->first();
        $bobot = $kriteria->bobot;

        $f_star_k = $f_star[$kriteria_id];
        $f_minus_k = $f_minus[$kriteria_id];

        // Pastikan normalisasi tidak membagi nol
        if ($f_star_k == $f_minus_k) {
          $normal = 0; // Hindari pembagian nol
        } else {
          if ($kriteria->jenis === 'benefit') {
            $normal = ($f_star_k - $nilai) / ($f_star_k - $f_minus_k);
          } else {
            $normal = ($nilai - $f_star_k) / ($f_minus_k - $f_star_k);
          }
        }

        $weighted = $bobot * $normal;
        $s_i += $weighted;
        $r_i = max($r_i, $weighted); // R adalah nilai terbesar dari S
      }

      $S[$id] = $s_i;
      $R[$id] = $r_i;
    }

    // Hitung Q
    $S_min = min($S);
    $S_max = max($S);
    $R_min = min($R);
    $R_max = max($R);

    $Q = [];
    $v = 0.5;
    foreach ($S as $id => $s_i) {
      $r_i = $R[$id];
      $q_i = 0;

      // Pastikan S_min dan S_max tidak sama, dan R_min dan R_max juga tidak sama
      if ($S_max != $S_min && $R_max != $R_min) {
        $q_i = $v * (($s_i - $S_min) / ($S_max - $S_min)) + (1 - $v) * (($r_i - $R_min) / ($R_max - $R_min));
      }

      $Q[$id] = $q_i;
    }

    // Urutkan berdasarkan Q
    asort($Q);

    // Buat ranking
    $ranking = [];
    $rank = 1;
    foreach (array_keys($Q) as $id) {
      $ranking[$id] = $rank++;
    }

    // Kirim data ke view
    return view('vikor.index', compact('alternatifs', 'kriterias', 'maxValues', 'minValues', 'S', 'R', 'Q', 'ranking'));
  }
}
