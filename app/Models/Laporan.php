<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Laporan extends Model
{
    use Auditable;
    protected $table = 'laporan';
    protected $fillable = [
        'nomor_laporan',
        'nama_pelapor',
        'no_hp',
        'waktu',
        'lokasi',
        'dokumentasi',
        'petugas',
        'status',
    ];


}
