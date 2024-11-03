<?php

namespace Database\Seeders;

use App\Models\SubKriteria;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubkriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $waktu = Carbon::now();
        $subkriterias = [
            // IPK
            [
                'kriteria_id' => 1,
                'nama' => '4',
                'keterangan' => 'Sangat Baik',
                'created_at' => $waktu->copy()->addSeconds(1),
                'updated_at' => $waktu->copy()->addSeconds(1),
            ],
            [
                'kriteria_id' => 1,
                'nama' => '3.60 - 3.90',
                'keterangan' => 'Baik',
                'created_at' => $waktu->copy()->addSeconds(2),
                'updated_at' => $waktu->copy()->addSeconds(2),
            ],
            [
                'kriteria_id' => 1,
                'nama' => '3.00 - 3.50',
                'keterangan' => 'Cukup',
                'created_at' => $waktu->copy()->addSeconds(3),
                'updated_at' => $waktu->copy()->addSeconds(3),
            ],
            [
                'kriteria_id' => 1,
                'nama' => '< 2.90',
                'keterangan' => 'Kurang',
                'created_at' => $waktu->copy()->addSeconds(4),
                'updated_at' => $waktu->copy()->addSeconds(4),
            ],

            // Penghasilan Orang Tua
            [
                'kriteria_id' => 2,
                'nama' => '< 1.500.000',
                'keterangan' => 'Sangat Baik',
                'created_at' => $waktu->copy()->addSeconds(5),
                'updated_at' => $waktu->copy()->addSeconds(5),
            ],
            [
                'kriteria_id' => 2,
                'nama' => '1.500.000 - 2.000.000',
                'keterangan' => 'Baik',
                'created_at' => $waktu->copy()->addSeconds(6),
                'updated_at' => $waktu->copy()->addSeconds(6),
            ],
            [
                'kriteria_id' => 2,
                'nama' => '2.000.000 - 3.000.000',
                'keterangan' => 'Cukup',
                'created_at' => $waktu->copy()->addSeconds(7),
                'updated_at' => $waktu->copy()->addSeconds(7),
            ],
            [
                'kriteria_id' => 2,
                'nama' => '> 3.000.000',
                'keterangan' => 'Kurang',
                'created_at' => $waktu->copy()->addSeconds(8),
                'updated_at' => $waktu->copy()->addSeconds(8),
            ],


            // Tanggungan Orang Tua
            [
                'kriteria_id' => 3,
                'nama' => '> 4 Orang',
                'keterangan' => 'Sangat Baik',
                'created_at' => $waktu->copy()->addSeconds(9),
                'updated_at' => $waktu->copy()->addSeconds(9),
            ],
            [
                'kriteria_id' => 3,
                'nama' => '4 Orang',
                'keterangan' => 'Baik',
                'created_at' => $waktu->copy()->addSeconds(10),
                'updated_at' => $waktu->copy()->addSeconds(10),
            ],
            [
                'kriteria_id' => 3,
                'nama' => '3 Orang',
                'keterangan' => 'Cukup',
                'created_at' => $waktu->copy()->addSeconds(11),
                'updated_at' => $waktu->copy()->addSeconds(11),
            ],
            [
                'kriteria_id' => 3,
                'nama' => '<= 2 Orang',
                'keterangan' => 'Kurang',
                'created_at' => $waktu->copy()->addSeconds(12),
                'updated_at' => $waktu->copy()->addSeconds(12),
            ],


            // Semester
            [
                'kriteria_id' => 4,
                'nama' => 'Semester 3',
                'keterangan' => 'Sangat Baik',
                'created_at' => $waktu->copy()->addSeconds(13),
                'updated_at' => $waktu->copy()->addSeconds(13),
            ],
            [
                'kriteria_id' => 4,
                'nama' => 'Semester 4',
                'keterangan' => 'Baik',
                'created_at' => $waktu->copy()->addSeconds(14),
                'updated_at' => $waktu->copy()->addSeconds(14),
            ],
            [
                'kriteria_id' => 4,
                'nama' => 'Semester 5',
                'keterangan' => 'Cukup',
                'created_at' => $waktu->copy()->addSeconds(15),
                'updated_at' => $waktu->copy()->addSeconds(15),
            ],
            [
                'kriteria_id' => 4,
                'nama' => 'Semester 6',
                'keterangan' => 'Kurang',
                'created_at' => $waktu->copy()->addSeconds(16),
                'updated_at' => $waktu->copy()->addSeconds(16),
            ],
        ];

        foreach($subkriterias as $subkriteria) {
            SubKriteria::create($subkriteria);
        }
    }
}
