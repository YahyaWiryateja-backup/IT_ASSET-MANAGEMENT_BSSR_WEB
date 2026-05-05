<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyCheck extends Model
{
    use HasFactory;
    public $table = "dailycheck";

    public $timestamps = false;

    protected $fillable = [
        'server',
        'kebersihan',
        'update_network_layout',
        'update_wiring_diagram',
        'update_rack_server_layout',
        'update_peripheral_layout',
        'keterangan',
        'tanggal',
    ];
    
}
