<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Cierpusers extends Model
{
    protected $table = 'ci_erp_users';        
protected $primaryKey = 'user_id';  
protected $hidden = [
'password', 
'remember_token', 


];


    
    protected $fillable= [
   
    'user_role_id',
    'rank',
    'user_type',
    'company_id',
    'first_name',
    'middle_name', 
    'last_name',
    'first_name_np',
    'middle_name_np',
    'last_name_np',
    'father_first_name',
    'father_middle_name',
    'father_last_name',
    'mother_first_name',
    'mother_middle_name',
    'mother_last_name',
    'grandfather_first_name',
    'grandfather_middle_name',
    'grandfather_last_name',
    'spouse_first_name',
    'spouse_middle_name',
    'spouse_last_name',
    'email',
    'personal_email',
    'username',
    'password',
    'employee_signature',
    'company_name',
    'trading_name',
    'registration_no',
    'government_tax',
    'company_type_id',
    'profile_photo',
    'signature_img',
    'citizen_back_img',
    'equivalence_image',
    'handicaft_image',
    'others_image',
    'contact_number',
    'gender',
    'dob_bs',
    'dob_ad',
    'employee_number',
    'national_id',
    'citizenship_id',
    'citizenship_district',
    'citizenship_bs',
    'citizenship_ad',
    'address_1',
    'address_2',
    'city',
    'state',
    'state',
 'city_id',
'state_id',
'municipality',
'zipcode',
'country',
'state_t',
'city_t',
'state_id_t',
'city_id_t',
'municipality_t',
'address_1_t',
'address_2_t',
'ward_no',
'home_no',
'ward_no_t',
'home_no_t',
'phone_no',
'user_caste',
'user_religion',
'user_marital',
'user_employment',
'user_tongue',
'user_phycial',
'user_father_qualification',
'user_father_qualification_id',
'user_mother_qualification_id',
'user_father_lavel',
'user_father_occupation',
'user_mother_qualification',
'user_mother_lavel',
'user_mother_occupation',
'user_geoarea',
'last_login_date',
'last_logout_date',
'last_login_ip',
'is_logged_in',
'is_active',
'created_at',
'bank_name',
'account_number',
'docs1',
'docs2',
'docs3',
'docs4'

    ];
}
