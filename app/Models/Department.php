<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['department_code', 'name'];

    public static function generateDepartmentCode($name)
    {
        $baseCode = strtoupper(collect(explode(' ', $name))
            ->map(fn($word) => in_array(strtolower($word), ['of', 'the', 'and']) ? '' : substr($word, 0, 1))
            ->implode(''));

        $code = $baseCode;
        $i = 1;
        while (self::where('department_code', $code)->exists()) {
            $code = $baseCode . $i;
            $i++;
        }
        return $code;
    }

    public function users()
    {
        return $this->hasMany(User::class, 'assigned_department');
    }

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }
}
