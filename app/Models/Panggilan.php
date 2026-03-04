<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Panggilan extends Model
{
    use HasFactory, Auditable;
    protected $table = 'panggilan';
    protected $fillable = [
        'no_laporan',
        'nomor_telepon',
        'jumlah_panggilan',
        'nama_pelapor',
        'waktu_laporan',
        'kategori',
        'diterima',
        'status',
        'petugas',
        'dokumentasi',
        'keterangan'
    ];


}
