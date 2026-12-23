<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $primaryKey = 'id_hasil';
    protected $fillable = ['id_kandidat', 'skor_akhir', 'ranking'];

    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat', 'id_kandidat');
    }
}