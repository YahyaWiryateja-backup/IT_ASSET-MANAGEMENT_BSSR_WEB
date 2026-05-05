<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    use HasFactory;

    public $table = "maintenancelog";
    protected $fillable = [
        'tanggal', 'user', 'departemen', 'computer_name', 'ip_address', 'start_time', 'end_time',
        'merk', 'model', 'sn', 'sn_status', 'processor', 'processor_ghz', 'processor_status',
        'memory', 'memory_size', 'memory_status', 'harddisk', 'harddisk_size', 'harddisk_status',
        'keyboard_merk', 'keyboard_sn', 'keyboard_status', 'mouse_merk', 'mouse_sn', 'mouse_status',
        'monitor_merk', 'monitor_model', 'monitor_sn', 'monitor_status', 'monitor_size', 
        'monitor_size_custom', 'product_key', 'coa_label', 'internet_access', 'boot', 'bootdisable',
        'diskclean', 'antivirus', 'drive', 'sticker', 'keterangan'
    ];
}
