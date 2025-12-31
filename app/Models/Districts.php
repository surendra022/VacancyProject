<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Districts extends Model
{
protected $table = 'ci_districts';
protected $primaryKey = 'district_id';
protected $fillable =
[
'district_id',
'district_name',
'district_name_np',
'province_id',
'status'

] ;
} 
