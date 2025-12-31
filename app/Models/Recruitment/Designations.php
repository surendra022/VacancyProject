<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class Designations extends Model
{
    protected $table = 'ci_designations';
    protected $primaryKey = 'designation_id';
    public $timestamps = false;
    
    protected $fillable = [
    'designation_id',
    'department_id',
    'section_id',
    'company_id',
    'designation_name',
    'description',
    'grading_id',
    'apply_age_limit',
    'status'



    
    ];
}
