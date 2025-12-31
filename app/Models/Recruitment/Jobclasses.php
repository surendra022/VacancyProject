<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class Jobclasses extends Model
{
    protected $table = 'job_classes';
    protected $primaryKey = 'job_class_id'; 
    public $incrementing = true;              
    protected $keyType = 'int';  
    public $timestamps = false;

    protected $fillable=[
    'class_name',
    'min_apply_age',
    'max_apply_age',
    'status'
    ];
}
