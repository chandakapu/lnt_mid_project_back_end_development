<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstNames = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin'];
        $positions = ['Software Engineer', 'Senior Developer', 'Team Lead', 'Project Manager', 'Product Manager', 'Designer', 'QA Engineer', 'DevOps Engineer', 'Data Analyst', 'Business Analyst', 'HR Manager', 'Accountant', 'Sales Representative', 'Marketing Specialist', 'Support Engineer'];

        $firstName = fake()->randomElement($firstNames);
        $lastName = fake()->randomElement($lastNames);

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => strtolower($firstName.'.'.$lastName.'.'.fake()->unique()->numberBetween(1, 999)).'@example.com',
            'phone' => fake()->optional(0.8)->phoneNumber(), // Format: 08xxxxxxxxx (9-12 digits starting with 08)
            'employee_id' => 'EMP-'.fake()->unique()->numberBetween(1000, 9999),
            'hire_date' => fake()->dateTimeBetween('-5 years', 'now'),
            'position' => fake()->randomElement($positions),
            'salary' => fake()->randomFloat(2, 40000, 150000),
            'department_id' => Department::inRandomOrder()->first()?->id,
            'manager_id' => null,
            'status' => fake()->randomElement(['active', 'active', 'active', 'active', 'inactive', 'on_leave']),
            'notes' => fake()->optional(0.5)->sentence(15),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the employee is a manager.
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => fake()->randomElement(['Manager', 'Senior Manager', 'Director', 'VP']),
            'salary' => fake()->randomFloat(2, 80000, 200000),
        ]);
    }

    /**
     * Indicate that the employee is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the employee is on leave.
     */
    public function onLeave(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'on_leave',
            'is_active' => true,
        ]);
    }

    /**
     * Configure the factory to generate valid phone numbers.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Employee $employee) {
            // Generate a valid phone number if not set
            if (! $employee->phone) {
                $employee->phone = '08'.fake()->numerify('#########');
            }
        });
    }
}
