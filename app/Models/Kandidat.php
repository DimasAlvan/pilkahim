<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    protected $table = 'kandidat';
    protected $primaryKey = 'id_kandidat';
    protected $fillable = ['nim', 'nama_kandidat', 'jurusan', 'visi_misi', 'foto'];
}