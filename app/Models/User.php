<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','phone','address','role','user_add_id'
    ];

    protected $hidden = [
        'password','remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'role' => 'integer',
    ];

    public function getRoleNameAttribute()
    {
        return match ($this->role) {
            0 => 'User',
            1 => 'Admin',
            default => 'Unknown',
        };
    }

    public function added_by()
    {
        return $this->belongsTo(User::class,'user_add_id');
    }
}
