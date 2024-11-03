<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerbandinganSubKriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PerbandinganSubKriteria;
use App\Models\SubKriteria;

class PerbandinganSubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // kriteria digunakan untuk menampilkan daftar sub kriteria dari dropdown 'onchange'
        $kriterias = Kriteria::all();
        return view('admin.perbandingan-sub-kriteria.index', compact(
            'kriterias'
        ));
    }

    // private function generateMatrixData($sub_kriteria, $perbandingan_sub_kriteria)
    // {
    //     $matrix = [];
    //     $totals = [];

    //     foreach ($sub_kriteria as $sk1) {
    //         foreach ($sub_kriteria as $sk2) {
    //             $nilai = $perbandingan_sub_kriteria->first(function ($item) use ($sk1, $sk2) {
    //                 return $item->kriteria_id1 == $sk1->id && $item->kriteria_id2 == $sk2->id;
    //             });

    //             $matrix[$sk1->nama][$sk2->nama] = $nilai->nilai ?? 0;

    //             if (is_numeric($matrix[$sk1->nama][$sk2->nama])) {
    //                 if (!isset($totals[$sk2->nama])) {
    //                     $totals[$sk2->nama] = 0;
    //                 }
    //                 $totals[$sk2->nama] += $matrix[$sk1->nama][$sk2->nama];
    //             }
    //         }
    //     }

    //     return ['matrix' => $matrix, 'totals' => $totals];
    // }


    public function store(PerbandinganSubKriteriaRequest $request) 
    {
        $kriteria_id = $request->input('kriteria_id');
        $id1s        = $request->input('id1');
        $id2s        = $request->input('id2');
        $nilais      = $request->input('nilai');

        foreach($nilais as $index => $nilai) {
            // input sub kriteria A dengan sub kriteria A (dengan dirinya sendiri)
            PerbandinganSubKriteria::updateOrCreate([
                'kriteria_id'       => $kriteria_id,
                'sub_kriteria_id1'  => $id1s[$index],
                'sub_kriteria_id2'  => $id1s[$index],
            ], ['nilai' => 1]);

            // input sub kriteria A dengan sub kriteria B
            PerbandinganSubKriteria::updateOrCreate([
                'kriteria_id'       => $kriteria_id,
                'sub_kriteria_id1'  => $id1s[$index],
                'sub_kriteria_id2'  => $id2s[$index],
            ], ['nilai' => (double) $nilai]);

            // input sub kriteria B dengan sub kriteria A (Kebalikannya)
            $kebalikan = ['0.500' => '2', '0.333' => '3', '0.250' => '4', '0.200' => '5', '0.166' => '6', '0.142' => '7', '0.125' => '8', '0.111' => '9'];
            PerbandinganSubKriteria::updateOrCreate([
                'kriteria_id'       => $kriteria_id,
                'sub_kriteria_id1'  => $id2s[$index],
                'sub_kriteria_id2'  => $id1s[$index],
            ], ['nilai' => array_key_exists($nilai, $kebalikan) ? (double) $kebalikan[$nilai] : 1 / (double) $nilai]);
        }

        // input sub kriteria B dengan sub kriteria B (dengan dirinya sendiri)
        $sub_kriteria = SubKriteria::where('kriteria_id', $kriteria_id)->latest()->first();
        PerbandinganSubKriteria::updateOrCreate([
            'kriteria_id'       => $kriteria_id,
            'sub_kriteria_id1'  => $sub_kriteria->id,
            'sub_kriteria_id2'  => $sub_kriteria->id,
        ], ['nilai' => 1]);

        return redirect()->route('perbandingan-sub-kriteria.index')->with('success', 'Data berhasil disimpan.');
    }


    public function getPerbandinganSubKriteriaHTML($id)
    {
        $data['perbandingan'] = DB::select("
            SELECT a.id AS id1, a.nama AS nama1, b.id AS id2, b.nama AS nama2, psk.nilai
            FROM sub_kriteria AS a
            JOIN sub_kriteria AS b
            ON a.id < b.id
            LEFT JOIN perbandingan_sub_kriteria AS psk
            ON a.id = psk.sub_kriteria_id1 AND b.id = psk.sub_kriteria_id2
            WHERE a.kriteria_id = '$id' AND b.kriteria_id = '$id'
            ORDER BY id1
        ");

        // Mengembalikan view yang dirender dalam bentuk JSON
        return response()->json(['html' => view('admin.perbandingan-sub-kriteria.perbandingan_sub_kriteria', compact('data'))->render()]);
    }



    public function getMatriksPerbandinganSubKriteriaHTML($id)
    {
        // dapatkan perbandingan sub kriteria berdasarkan kriteria_id
        // Mengambil data sub_kriteria berdasarkan kriteria_id
        $sub_kriteria = SubKriteria::where('kriteria_id', $id)->get();

        // Mengambil data perbandingan_sub_kriteria berdasarkan kriteria_id
        $perbandingan_sub_kriteria = PerbandinganSubKriteria::where('kriteria_id', $id)->get()
            ->keyBy(function($item) {
                return $item->sub_kriteria_id1 . '-' . $item->sub_kriteria_id2;
            });

        // Membentuk array matriks dengan nama sub_kriteria sebagai header baris dan kolom
        $matrix = [];
        foreach ($sub_kriteria as $row) {
            $matrix[$row->nama] = []; // Nama sebagai baris
            foreach ($sub_kriteria as $col) {
                // Mencari nilai berdasarkan kombinasi id sub_kriteria
                $key = $row->id . '-' . $col->id;
                $matrix[$row->nama][$col->nama] = $perbandingan_sub_kriteria[$key]->nilai ?? 0;
            }
        }

        // Menghitung jumlah per kolom
        $column_sums = [];
        foreach ($sub_kriteria as $col) {
            $sum = 0;
            foreach ($sub_kriteria as $row) {
                $sum += $matrix[$row->nama][$col->nama];
            }
            $column_sums[$col->nama] = $sum;
        }

        $html = view('admin.perbandingan-sub-kriteria.matriks_perbandingan_subkriteria', compact('sub_kriteria', 'matrix', 'column_sums'))->render();
        return response()->json(['html' => $html]);
    }


    public function getMatriksNilaiSubKriteriaHTML($id)
    {
        // dapatkan perbandingan sub kriteria berdasarkan kriteria_id
        // untuk judul tabel
        // Mengambil data sub_kriteria berdasarkan kriteria_id
        $sub_kriteria = SubKriteria::where('kriteria_id', $id)->get();

        // Mengambil data perbandingan_sub_kriteria berdasarkan kriteria_id
        $perbandingan_sub_kriteria = PerbandinganSubKriteria::where('kriteria_id', $id)->get()
            ->keyBy(function($item) {
                return $item->sub_kriteria_id1 . '-' . $item->sub_kriteria_id2;
            });
            

        // Membentuk array matriks dengan nama sub_kriteria sebagai header baris dan kolom
        $matrix = [];
        foreach ($sub_kriteria as $row) {
            $matrix[$row->nama] = []; // Nama sebagai baris
            foreach ($sub_kriteria as $col) {
                // Mencari nilai berdasarkan kombinasi id sub_kriteria
                $key = $row->id . '-' . $col->id;
                $matrix[$row->nama][$col->nama] = $perbandingan_sub_kriteria[$key]->nilai ?? '-';
            }
        }

        // Menghitung jumlah per kolom
        $column_sums = [];
        foreach ($sub_kriteria as $col) {
            $sum = 0;
            foreach ($sub_kriteria as $row) {
                $sum += $matrix[$row->nama][$col->nama];
            }
            $column_sums[$col->nama] = $sum;
        }

        // Membentuk matriks normalisasi
        $normalized_matrix = [];
        $row_sums = [];
        $priorities = [];
        foreach ($sub_kriteria as $row) {
            $normalized_matrix[$row->nama] = [];
            $row_sum = 0;

            foreach ($sub_kriteria as $col) {
                $normalized_value = $matrix[$row->nama][$col->nama] / ($column_sums[$col->nama] ?: 1);
                $normalized_matrix[$row->nama][$col->nama] = number_format($normalized_value, 3);
                $row_sum += $normalized_value;
            }

            $row_sums[$row->nama] = number_format($row_sum, 3);
            $priorities[$row->nama] = number_format($row_sum / count($sub_kriteria), 3);
        }

        // Menghitung nilai maksimal dari kolom prioritas
        $max_priority = max($priorities);

        // Menghitung Prioritas Sub Kriteria
        $priority_sub_criteria = [];
        foreach ($priorities as $name => $priority) {
            $priority_sub_criteria[$name] = number_format($priority / $max_priority, 3);
        }

        $html = view('admin.perbandingan-sub-kriteria.matriks_nilai_subkriteria', compact(
            'matrix', 'sub_kriteria', 'column_sums', 'normalized_matrix', 
            'row_sums', 'priorities', 'priority_sub_criteria')
        )->render();
        
        return response()->json(['html' => $html]);
    }




    public function getMatriksPenjumlahanSetiapBarisHTML($id)
    {
        $penjumlahanBaris = $this->calculateRowSum($id); // Misalnya, ini method untuk penjumlahan setiap baris
        $html = view('admin.subkriteria.matriks_penjumlahan_baris', compact('penjumlahanBaris'))->render();
        return response()->json(['html' => $html]);
    }

    public function getRasioKonsistensiHTML($id)
    {
        $rasioKonsistensi = $this->calculateConsistencyRatio($id); // Misalnya, ini method untuk rasio konsistensi
        $html = view('admin.subkriteria.rasio_konsistensi', compact('rasioKonsistensi'))->render();
        return response()->json(['html' => $html]);
    }

}
