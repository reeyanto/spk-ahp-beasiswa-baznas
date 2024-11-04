<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use App\Models\AlternatifKriteria;

class HasilPerhitunganController extends Controller
{
    //
    public function index() {
        // Ambil semua kriteria
        $kriterias = Kriteria::with('subkriteria.prioritas')->get();

        // Ambil semua alternatif beserta relasinya ke alternatifKriteria dan subKriteria
        $alternatifs = Alternatif::with(['alternatifKriteria.subKriteria'])->get();

        // Array untuk menyimpan total nilai setiap alternatif
        $results = [];

        // Looping melalui setiap alternatif untuk menghitung nilai prioritas total
        foreach ($alternatifs as $alternatif) {
            $totalNilai = 0;

            // Looping setiap kriteria untuk menghitung nilai prioritas setiap kriteria
            foreach ($kriterias as $kriteria) {
                // Dapatkan nilai sub-kriteria yang dipilih oleh alternatif untuk kriteria ini
                $subKriteria = $alternatif->alternatifKriteria->firstWhere('kriteria_id', $kriteria->id);

                if ($subKriteria && $subKriteria->subKriteria) {
                    // Cari nilai prioritas dari sub-kriteria yang dipilih
                    $nilaiPrioritas = $subKriteria->subKriteria->prioritas->nilai ?? 0;

                    // Tambahkan ke total nilai alternatif
                    $totalNilai += $nilaiPrioritas;
                }
            }

            // Simpan hasilnya di array dengan format: ['alternatif' => 'nama_alternatif', 'nilai' => total_nilai]
            $results[] = [
                'alternatif' => $alternatif,
                'nilai' => $totalNilai
            ];
        }

        // Urutkan hasil dari nilai tertinggi ke terendah
        usort($results, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return view('admin.hasil-perhitungan.index', compact('results'));
    }
}
