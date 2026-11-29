<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortofolioWeda extends Model
{
    protected $table = 'tb_biodata_weda';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'teknologi',
        'tautan',
        'tahun',
    ];
}