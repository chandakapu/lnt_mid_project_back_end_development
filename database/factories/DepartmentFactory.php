<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departmentNames = [
            'Engineering', 'Human Resources', 'Finance', 'Marketing', 'Sales',
            'Operations', 'Customer Support', 'Research & Development', 'Legal', 'Administration',
            'Information Technology', 'Quality Assurance', 'Business Development', 'Public Relations',
        ];

        $name = fake()->unique()->randomElement($departmentNames);
        $code = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 3)).fake()->unique()->numberBetween(100, 999);

        return [
            'name' => $name,
            'code' => $code,
            'description' => fake()->optional(0.7)->sentence(10),
            'location' => fake()->optional(0.7)->city().' Office',
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the department is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the department is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
