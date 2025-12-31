<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'ci_erp_users_experience';
    protected $primaryKey = 'experience_id';
    protected $fillable = [
    
    'experience_id',
    'user_id',
    'experience_type',
    'experience_organization_name',
    'experience_organization_address',
    'experience_post',
    'experience_service',
    'exprience_group',
    'experience_sub_group',
    'experience_class',
    'experience_remarks',
    'experience_employment_status',
    'experience_employment_type',
    'experience_employment_duration_start_ad',
    'experience_employment_duration_start_bs',
    'experience_employment_duration_end_ad',
    'experience_employment_duration_end_bs',
    'experience_certificate',
    'job_id',
    'xp_department',
    'xp_section',
    'xin_promotion_date_ad',
    'xin_promotion_date_bs',
    'appoint_date_ad',
    'appoint_date_bs',
    'int_holiday',
    'appoint_type',
    'created_at',
    'updated_at'
    
    ];
    public function user ()
    {
        return $this->belongsTo (User::class, 'user_id', 'user_id') ;
    }
}
