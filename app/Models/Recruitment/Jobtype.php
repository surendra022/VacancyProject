<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class Jobtype extends Model
{
    protected $table = 'job_type';
    protected $primaryKey = 'job_type_id';
    protected $fillable =[
    'job_type_id',
    'job_type',
    'isinternal',
    'isactive',
    'isprimary',
    'ispromotion',
    'created_at',
    'status'
    ];

}
