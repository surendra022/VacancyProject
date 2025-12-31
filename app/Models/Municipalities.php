<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipalities extends Model
{
    protected $table = 'ci_municipalities';
    protected $primaryKey = 'municipality_id';
    protected $fillable =
    [
        'municipality_id',
        'municipality_name',
        'municipality_name_np',
        'district_id',
        'status'
    ];
}
