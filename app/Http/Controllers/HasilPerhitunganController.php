<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use App\Models\AlternatifKriteria;
use App\Models\Periode;

class HasilPerhitunganController extends Controller
{
    //
    public function index() {
        $periode = Periode::all();

        return view('admin.hasil-perhitungan.index', compact('periode'));
    }


    public function hasil_perhitungan_per_periode(int $periode_id) {
        $kriterias = Kriteria::with('subkriteria.prioritas')->get();
        $alternatifs = Alternatif::with(['alternatifKriteria.subKriteria'])
            ->where('periode_id', $periode_id)
            ->get();
    
        $results = [];
        foreach ($alternatifs as $alternatif) {
            $totalNilai = 0;
            foreach ($kriterias as $kriteria) {
                $subKriteria = $alternatif->alternatifKriteria->firstWhere('kriteria_id', $kriteria->id);
                if ($subKriteria && $subKriteria->subKriteria) {
                    $nilaiPrioritas = $subKriteria->subKriteria->prioritas->nilai ?? 0;
                    $totalNilai += $nilaiPrioritas;
                }
            }
            $results[] = [
                'alternatif' => $alternatif,
                'nilai' => $totalNilai
            ];
        }
        usort($results, fn($a, $b) => $b['nilai'] <=> $a['nilai']);
    
        $html = view('admin.hasil-perhitungan.hasil-perhitungan', compact('results'))->render();
        return response()->json(['html' => $html]);
    }
    
}
