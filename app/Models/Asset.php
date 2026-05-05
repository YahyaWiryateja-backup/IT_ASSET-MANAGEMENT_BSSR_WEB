<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    public $table = "asset";

    public $timestamps = false;
    protected $fillable = [
        'no_asset',
        'kode_sn',
        'nama_barang',
        'jenis',
        'status',
        'user',
        'opu',
        'lokasi',
        'departemen',
        'keterangan',
        'tanggal',
        'created_by_user_id'
    ];
}
