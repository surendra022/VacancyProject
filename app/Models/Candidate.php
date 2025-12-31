<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $table = 'ci_rec_candidates';
    protected $primaryKey = 'candidate_id';
    public $timestamps = false;
    protected $appends = ['job_type_names'];

    protected $fillable = [
        'company_id',
        'job_id',
        'designation_id', 
        'staff_id', 
        'job_type_id',
        'message',
        'job_resume',
        'application_status',
        'application_remarks',
        'amount',
        'response_data',
        'roll_no',
        'final_reject_message'
    ];



  
    protected $hidden = ['user_id'];     

    // Relation to user (optional)
    public function staff()
    {
        return $this->belongsTo(\App\Models\User::class, 'staff_id', 'user_id');
    }
    public function educations(){
        return $this->hasMany(\App\Models\Education::class, 'user_id', 'staff_id');

    }
    public function trainings(){
        return $this->hasMany(\App\Models\Training::class, 'user_id', 'staff_id'); 
    }
    public function councils(){
        return $this->hasMany(\App\Models\Council::class, 'user_id', 'staff_id'); 
    }
    public function experiences(){
        return $this->hasMany(\App\Models\Experience::class, 'user_id', 'staff_id'); 
    }



    public function getJobTypeNamesAttribute(){
        $job_types = explode(",",$this->job_type_id);
        $job_types_names = array();
        foreach($job_types as $job_type){
        $job_types_names[] = \App\Models\Recruitment\Jobtype::where("job_type_id",$job_type)->first()?->job_type;
        }
        return $job_types_names;
    }
    public function designation(){
        return $this->belongsTo(\App\Models\Recruitment\Designations::class,'designation_id','designation_id');
    }

    public function job(){
        return $this->belongsTo(\App\Models\Recruitment\AddJobs::class,'job_id','job_id');

    }
}
 