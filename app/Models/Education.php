<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'ci_erp_users_educations';
    protected $primaryKey = 'educations_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'board_name',
        'education_level',
        'education_faculty',
        'education_gpa',
        'education_grade',
        'education_major',
        'education_description',
        'education_type',
        'education_pass_date_ad',
        'education_pass_date_bs',
        'education_transcript',
        'education_character',
        'education_equivalent',
        'job_id',

    ];

    
    public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}
}
