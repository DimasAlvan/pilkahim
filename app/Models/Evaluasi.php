<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';
    protected $primaryKey = 'id_evaluasi';
    protected $fillable = ['id_kandidat', 'id_kriteria', 'id_penilai', 'nilai_raw'];
}