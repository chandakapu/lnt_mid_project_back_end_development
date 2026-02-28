<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create department managers first
        $departments = Department::all();
        $managers = [];

        foreach ($departments as $department) {
            $manager = Employee::create([
                'first_name' => fake()->randomElement(['Sarah', 'Michael', 'Jennifer', 'David', 'Emily', 'Robert']),
                'last_name' => fake()->randomElement(['Johnson', 'Williams', 'Brown', 'Davis', 'Wilson', 'Taylor']),
                'email' => 'manager.'.strtolower($department->code).'@example.com',
                'age' => fake()->numberBetween(30, 55),
                'address' => fake()->streetAddress(),
                'phone' => '08'.fake()->numerify('#########'),
                'employee_id' => 'EMP-'.str_pad((string) (1000 + $department->id), 4, '0', STR_PAD_LEFT),
                'hire_date' => fake()->dateTimeBetween('-5 years', '-2 years'),
                'position' => $department->code === 'ENG' ? 'Engineering Manager' : ($department->code === 'HR' ? 'HR Manager' : 'Department Manager'),
                'salary' => fake()->randomFloat(2, 90000, 150000),
                'department_id' => $department->id,
                'manager_id' => null,
                'status' => 'active',
                'notes' => "Manager of {$department->name} department.",
                'is_active' => true,
            ]);

            $managers[$department->id] = $manager->id;
        }

        // Create regular employees
        $employees = [];

        // Engineering team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'ENG'), $managers, 8);

        // HR team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'HR'), $managers, 3);

        // Finance team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'FIN'), $managers, 4);

        // Marketing team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'MKT'), $managers, 5);

        // Sales team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'SLS'), $managers, 6);

        // Operations team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'OPS'), $managers, 4);

        // Support team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'SUP'), $managers, 5);

        // R&D team
        $this->createEmployeesForDepartment($departments->firstWhere('code', 'RND'), $managers, 4);
    }

    /**
     * Create employees for a specific department.
     */
    private function createEmployeesForDepartment($department, $managers, $count): void
    {
        $positions = [
            'ENG' => ['Software Engineer', 'Senior Developer', 'Frontend Developer', 'Backend Developer', 'Full Stack Developer', 'DevOps Engineer', 'QA Engineer', 'Tech Lead'],
            'HR' => ['HR Specialist', 'Recruiter', 'HR Coordinator', 'Training Specialist'],
            'FIN' => ['Accountant', 'Financial Analyst', 'Senior Accountant', 'Finance Manager'],
            'MKT' => ['Marketing Specialist', 'Content Creator', 'SEO Specialist', 'Brand Manager', 'Digital Marketing Manager'],
            'SLS' => ['Sales Representative', 'Account Executive', 'Sales Manager', 'Business Development', 'Regional Sales Manager', 'Inside Sales Rep'],
            'OPS' => ['Operations Specialist', 'Process Analyst', 'Operations Manager', 'Logistics Coordinator'],
            'SUP' => ['Support Specialist', 'Technical Support', 'Customer Success Manager', 'Support Lead', 'Help Desk Technician'],
            'RND' => ['Research Scientist', 'Innovation Lead', 'Product Researcher', 'Data Scientist'],
        ];

        $positionList = $positions[$department->code] ?? ['Specialist', 'Analyst', 'Coordinator'];
        $managerId = $managers[$department->id] ?? null;
        $addresses = [
            'Jl. Sudirman No. 123, Jakarta',
            'Jl. Gatot Subroto 45, Bandung',
            'Jl. Ahmad Yani 78, Surabaya',
            'Jl. Diponegoro 12, Yogyakarta',
            'Jl. Imam Bonjol 99, Medan',
            'Jl. Hayam Wuruk 56, Jakarta',
            'Jl. Thamrin 88, Tangerang',
            'Jl. Rasuna Said 34, Bekasi',
        ];

        for ($i = 0; $i < $count; $i++) {
            Employee::create([
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => strtolower(fake()->firstName().'.'.fake()->lastName().'.'.$department->code.$i).'@example.com',
                'age' => fake()->numberBetween(21, 60),
                'address' => fake()->randomElement($addresses),
                'phone' => '08'.fake()->numerify('#########'),
                'employee_id' => 'EMP-'.str_pad((string) (2000 + $department->id * 100 + $i), 4, '0', STR_PAD_LEFT),
                'hire_date' => fake()->dateTimeBetween('-3 years', 'now'),
                'position' => fake()->randomElement($positionList),
                'salary' => fake()->randomFloat(2, 45000, 120000),
                'department_id' => $department->id,
                'manager_id' => $managerId,
                'status' => fake()->randomElement(['active', 'active', 'active', 'active', 'on_leave', 'inactive']),
                'notes' => fake()->optional(0.3)->sentence(10),
                'is_active' => true,
            ]);
        }
    }
}
