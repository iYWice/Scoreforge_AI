<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['code' => 'CAS', 'name' => 'College of Arts and Sciences'],
            ['code' => 'CBA', 'name' => 'College of Business Administration'],
            ['code' => 'CCS', 'name' => 'College of Computer Studies'],
            ['code' => 'CEA', 'name' => 'College of Engineering and Architecture'],
            ['code' => 'CED', 'name' => 'College of Education'],
            ['code' => 'CHTM', 'name' => 'College of Hospitality and Tourism Management'],
            ['code' => 'CON', 'name' => 'College of Nursing'],
            ['code' => 'CCJE', 'name' => 'College of Criminal Justice Education'],
            ['code' => 'CAHS', 'name' => 'College of Allied Health Sciences'],
            ['code' => 'CMA', 'name' => 'College of Maritime Affairs'],
            ['code' => 'GS', 'name' => 'Graduate School'],
        ];

        foreach ($departments as $department) {
            DB::table('departments')->updateOrInsert(
                ['code' => $department['code']],
                [
                    'name' => $department['name'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
