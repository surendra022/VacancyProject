<?php

namespace App\Models\Recruitment;

use Illuminate\Database\Eloquent\Model;

class AddJobs extends Model
{
    protected $table = 'ci_rec_jobs';
    protected $primaryKey = 'job_id';
    public $timestamps = false;

    protected $appends = ['job_type_names','group_names','class_names','service_names'];
    


    protected $fillable = [
        'company_id',
        'job_title',
        'designation_id',
        'job_type',
        'job_vacancy',
        'gender',
        'minimum_experience',
        'group_id',
        'sub_group',
        'service_id',
        'amount',
        'class_level',
        'last_date_payment',
        'last_date_payment_bs',
        'date_of_closing',
        'date_of_closing_bs',
        'short_description',
        'long_description',
        'status',
        'training',
        'min_age',
        'max_age'
    ];
    public function designation(){
        return $this->belongsTo(Designations::class,'designation_id','designation_id');
    }


    public function getJobTypeNamesAttribute(){
        $job_types = explode(",",$this->job_type);
        $job_types_names = array();
        foreach($job_types as $job_type){
        $job_types_names[] = Jobtype::where("job_type_id",$job_type)->first()?->job_type;
        }
        return $job_types_names;
    }
    public function getGroupNamesAttribute(){
        $group_id = explode(",",$this->group_id);
        $group_name = array();
        foreach($group_id as $group_id){
        $group_name[] = Jobgroups::where("job_group_id",$group_id)->first()?->group_name;
        }
        return $group_name;
    }

    public function getClassNamesAttribute(){
        $class_id = explode(",",$this->class_level);
        $class_name = array();
        foreach($class_id as $class_level){
        $class_name[] = Jobclasses::where("job_class_id",$class_level)->first()?->class_name;
        }
        return $class_name;
    }

    public function getServiceNamesAttribute(){
        $service_id = explode(",",$this->service_id);
        $service_name = array();
        foreach($service_id as $service_id){
        $service_name[] = Jobservice::where("job_service_id",$service_id)->first()?->service_name;
        }
        return $service_name;
    }




    
}
