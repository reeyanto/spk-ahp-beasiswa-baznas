<?php

namespace App\Models;

use App\Models\Kriteria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SubKriteria extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria';
    protected $fillable = ['id', 'kriteria_id', 'nama', 'keterangan'];

    public function kriteria() {
        return $this->belongsTo(Kriteria::class);
    }

    public function prioritas()
    {
        return $this->hasOne(Prioritas::class, 'sub_kriteria_id');
    }
}
