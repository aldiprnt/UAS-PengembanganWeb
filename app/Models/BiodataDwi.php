<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataDwi extends Model
{
    protected $fillable = [
        'nama_lengkap',
        'nim',
        'prodi',
        'kampus',
        'domisili'
    ];
}