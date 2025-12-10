<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::insert([
            [
                'full_name' => 'John Doe',
                'email' => 'john@example.com',
                'mobile' => '9876543210',
                'department' => 'HR',
                'designation' => 'Manager',
                'avatar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'full_name' => 'Sarah Ali',
                'email' => 'sarah@example.com',
                'mobile' => '9876543211',
                'department' => 'IT',
                'designation' => 'Developer',
                'avatar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
