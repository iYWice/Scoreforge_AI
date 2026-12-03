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
            ['code' => 'BED', 'name' => 'Basic Education Department'],
            ['code' => 'SHS', 'name' => 'Senior High School (SHS)'],
            ['code' => 'CBA', 'name' => 'College of Business & Accountancy'],
            ['code' => 'CCS', 'name' => 'College of Computer Studies'],
            ['code' => 'CCJ', 'name' => 'College of Criminal Justice'],
            ['code' => 'CCA', 'name' => 'College of Customs Administration'],
            ['code' => 'COE', 'name' => 'College of Engineering'],
            ['code' => 'CHM', 'name' => 'College of Hospitality Management'],
            ['code' => 'CME', 'name' => 'College of Maritime Education'],
            ['code' => 'CON', 'name' => 'College of Nursing'],
            ['code' => 'CTE', 'name' => 'College of Teacher Education'],
        ];

        $approvedCodes = array_column($departments, 'code');

        DB::table('departments')
            ->whereNotIn('code', $approvedCodes)
            ->update(['is_active' => false, 'updated_at' => now()]);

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
