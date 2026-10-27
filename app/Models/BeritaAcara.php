<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaAcara extends Model
{
    protected $fillable = [
        'nomor_dokumen',
        'tipe_pekerjaan',
        'hari',
        'tanggal',
        'bulan',
        'tahun',
        'pelanggan_instansi',
        'pelanggan_diwakili',
        'pelanggan_nama',
        'pelanggan_jabatan',
        'pelanggan_alamat',
        'iforte_nama',
        'iforte_jabatan',
        'keterangan',
        'ttd_pelanggan',
        'ttd_iforte',
    ];

    protected $casts = [
        'tipe_pekerjaan' => 'array',
    ];
}
