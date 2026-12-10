<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarningThreshold extends Model
{
    protected $fillable = ['name', 'min_points'];
}