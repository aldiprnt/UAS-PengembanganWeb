<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AntrianKlinik extends Model
{
    protected $table = 'tb_antrian_klinik';

    protected $fillable = [
        'nama_pasien', 'kontak', 'layanan', 'keluhan', 'urutan', 'tanggal', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public const LAYANAN = [
        'konsultasi' => 'Konsultasi Online',
        'store'      => 'Store',
    ];

    public const PREFIX = [
        'konsultasi' => 'K',
        'store'      => 'S',
    ];

    public function getNomorAttribute(): string
    {
        return self::PREFIX[$this->layanan] . '-' . str_pad((string) $this->urutan, 3, '0', STR_PAD_LEFT);
    }

    public function getLabelLayananAttribute(): string
    {
        return self::LAYANAN[$this->layanan] ?? $this->layanan;
    }

    public function scopeHariIni(Builder $query): Builder
    {
        return $query->where('tanggal', today()->toDateString());
    }
}