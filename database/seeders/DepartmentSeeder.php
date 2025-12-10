<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            ['id' => 1, 'name' => 'Accounting'],
            ['id' => 2, 'name' => 'Business Development'],
            ['id' => 3, 'name' => 'Engineering'],
            ['id' => 4, 'name' => 'Human Resources'],
            ['id' => 5, 'name' => 'Legal'],
            ['id' => 6, 'name' => 'Marketing'],
            ['id' => 7, 'name' => 'Product Management'],
            ['id' => 8, 'name' => 'Sales'],
            ['id' => 9, 'name' => 'Training'],
        ];

        DB::table('departments')->insert($departments);
    }
}