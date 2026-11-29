<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataAldi extends Model
{
    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'asal',
        'kampus',
        'prodi',
        'asal_sekolah'
    ];
}