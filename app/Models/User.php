<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'assigned_department_id'
    ];

    protected $hidden = [
        'password'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'assigned_department_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }

    public function isAccountant()
    {
        return $this->role === 'accountant';
    }

    public function isMotorpool()
    {
        return $this->role === 'motorpool';
    }
}
