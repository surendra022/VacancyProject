<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class Jobservice extends Model
{
    protected $table ='job_services';
    protected $primaryKey = 'job_service_id';
    public $timestamps = false;

    protected $fillable =[
    'service_name',
    'status'
    ];
    
}
