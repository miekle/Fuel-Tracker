<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'role', 'assigned_department_id'
    ];

    protected $hidden = [
        'password'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'assigned_department_id');
    }
}