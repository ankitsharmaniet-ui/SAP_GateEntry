<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrpoSeriesMaster extends Model
{
    protected $fillable = [
        'branch_id',
        'series',
        'status',
        'SeriesName',
    ];
}
