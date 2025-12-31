<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class Jobgroups extends Model
{
    protected $table = 'job_groups';
  
    protected $primaryKey = 'job_group_id';
    public $timestamps = false;
    protected $fillable = [
    'group_name',
    'status'
    
    ];
}
