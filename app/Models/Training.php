<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    
    protected $table = 'ci_erp_users_training';
    protected $primaryKey = 'training_id';
    
    protected $fillable = [
    'user_id',
    'training_institute',
    'training_name',
    'training_gpa',
    'training_grade',
    'trainig_document',
    'training_from_ad',
    'training_from_bs',
    'training_to_ad',
    'training_to_bs',
    'created_at'
    
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
