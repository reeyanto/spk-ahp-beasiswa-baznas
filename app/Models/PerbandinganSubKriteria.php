<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerbandinganSubKriteria extends Model
{
    use HasFactory;

    protected $table = 'perbandingan_sub_kriteria';

    protected $fillable = [
        'kriteria_id',
        'sub_kriteria_id1',
        'sub_kriteria_id2',
        'nilai'
    ];
}
