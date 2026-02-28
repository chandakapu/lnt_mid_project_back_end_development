<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'code' => 'ENG',
                'description' => 'Responsible for software development, infrastructure, and technical operations.',
                'location' => 'Building A, Floor 3',
                'is_active' => true,
            ],
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Manages employee relations, recruitment, benefits, and organizational development.',
                'location' => 'Building B, Floor 1',
                'is_active' => true,
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Handles financial planning, accounting, budgeting, and financial reporting.',
                'location' => 'Building A, Floor 1',
                'is_active' => true,
            ],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
                'description' => 'Develops marketing strategies, brand management, and promotional campaigns.',
                'location' => 'Building C, Floor 2',
                'is_active' => true,
            ],
            [
                'name' => 'Sales',
                'code' => 'SLS',
                'description' => 'Drives revenue through customer acquisition and relationship management.',
                'location' => 'Building C, Floor 1',
                'is_active' => true,
            ],
            [
                'name' => 'Operations',
                'code' => 'OPS',
                'description' => 'Ensures efficient business operations and process optimization.',
                'location' => 'Building B, Floor 2',
                'is_active' => true,
            ],
            [
                'name' => 'Customer Support',
                'code' => 'SUP',
                'description' => 'Provides technical support and customer service excellence.',
                'location' => 'Building A, Floor 2',
                'is_active' => true,
            ],
            [
                'name' => 'Research & Development',
                'code' => 'RND',
                'description' => 'Innovates new products and explores emerging technologies.',
                'location' => 'Building D, Floor 1',
                'is_active' => true,
            ],
            [
                'name' => 'Legal',
                'code' => 'LGL',
                'description' => 'Provides legal counsel and ensures regulatory compliance.',
                'location' => 'Building B, Floor 3',
                'is_active' => true,
            ],
            [
                'name' => 'Administration',
                'code' => 'ADM',
                'description' => 'Manages administrative functions and facility operations.',
                'location' => 'Building A, Floor 1',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
