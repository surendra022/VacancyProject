<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Council extends Model
{
    protected $table = 'ci_erp_users_council';
    protected $primaryKey = 'council_id';
   
    protected $fillable = [
    'council_id',
    'user_id' ,
    'council_institute' ,
    'council_type' ,
    'council_darta' ,
    'council_issue_ad' ,
    'council_issue_bs' ,
    'council_renew_ad' ,
    'council_renew_bs' ,
    'council_validity_ad' ,
    'council_validity_bs' ,
    'document_front' ,
    'document_back' ,
    'created_at' 
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'user_id');
    }
    
}
