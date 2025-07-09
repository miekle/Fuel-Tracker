<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Management Information Technology and Computer Services (MITCS)',
            'Human Resource Management Services Office (HRMSO)',
            'Public Information Office (PIO)',
            'City Tourism Office (CTO)',
        ];

        foreach ($departments as $name) {
            Department::create(['name' => $name]);
        }
    }
}