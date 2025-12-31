<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'ci_erp_users'; // your table
    protected $primaryKey = 'user_id'; // your primary key
    protected $fillable = [
        'username',
        'user_type',
        'first_name',
        'middle_name',
        'last_name',
        'phone_no',
        'gender',
        'email',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    
}
