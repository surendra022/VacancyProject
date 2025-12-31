<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate_verification_forwarding extends Model
{
    protected $table ='ci_candidate_verification_forwarding';
    protected $primaryKey = '	candidate_forward_id';
    public $timestamps = false; 
    protected $fillable = [
    'candidate_id',
    'approved_by',
    'status',
    'verified_by',
    'feedback',
    'comment'
    ];
}
