<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalPerformance extends Model
{
    use HasFactory;
    public $table = "local_performance";

    public $timestamps = false;
}
