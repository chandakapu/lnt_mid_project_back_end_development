<?php

namespace Tests\Unit;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that full name attribute returns correct format.
     */
    public function test_full_name_attribute(): void
    {
        $employee = Employee::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $this->assertEquals('John Doe', $employee->full_name);
    }

    /**
     * Test that employee belongs to department.
     */
    public function test_employee_belongs_to_department(): void
    {
        $department = Department::factory()->create();
        $employee = Employee::factory()->create(['department_id' => $department->id]);

        $this->assertTrue($employee->department->is($department));
    }

    /**
     * Test that employee can have a manager.
     */
    public function test_employee_can_have_manager(): void
    {
        $manager = Employee::factory()->create(['manager_id' => null]);
        $employee = Employee::factory()->create(['manager_id' => $manager->id]);

        $this->assertTrue($employee->manager->is($manager));
    }

    /**
     * Test that employee can have subordinates.
     */
    public function test_employee_can_have_subordinates(): void
    {
        $manager = Employee::factory()->create(['manager_id' => null]);
        Employee::factory()->count(3)->create(['manager_id' => $manager->id]);

        $this->assertEquals(3, $manager->subordinates->count());
    }

    /**
     * Test active scope.
     */
    public function test_active_scope(): void
    {
        Employee::factory()->count(5)->create(['status' => 'active']);
        Employee::factory()->count(3)->create(['status' => 'inactive']);

        $activeEmployees = Employee::active()->get();

        $this->assertEquals(5, $activeEmployees->count());
        $this->assertTrue($activeEmployees->every(fn ($e) => $e->status === 'active'));
    }

    /**
     * Test inactive scope.
     */
    public function test_inactive_scope(): void
    {
        Employee::factory()->count(5)->create(['status' => 'active']);
        Employee::factory()->count(3)->create(['status' => 'inactive']);

        $inactiveEmployees = Employee::inactive()->get();

        $this->assertEquals(3, $inactiveEmployees->count());
        $this->assertTrue($inactiveEmployees->every(fn ($e) => $e->status === 'inactive'));
    }

    /**
     * Test search scope.
     */
    public function test_search_scope(): void
    {
        Employee::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Employee::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $results = Employee::search('John')->get();

        $this->assertGreaterThanOrEqual(1, $results->count());
        $this->assertTrue($results->contains(fn ($e) => $e->first_name === 'John'));
    }

    /**
     * Test by department scope.
     */
    public function test_by_department_scope(): void
    {
        $department1 = Department::factory()->create();
        $department2 = Department::factory()->create();

        Employee::factory()->count(3)->create(['department_id' => $department1->id]);
        Employee::factory()->count(2)->create(['department_id' => $department2->id]);

        $results = Employee::byDepartment($department1->id)->get();

        $this->assertEquals(3, $results->count());
    }

    /**
     * Test by status scope.
     */
    public function test_by_status_scope(): void
    {
        Employee::factory()->count(5)->create(['status' => 'active']);
        Employee::factory()->count(3)->create(['status' => 'on_leave']);

        $results = Employee::byStatus('on_leave')->get();

        $this->assertEquals(3, $results->count());
    }

    /**
     * Test recently hired scope.
     */
    public function test_recently_hired_scope(): void
    {
        Employee::factory()->create(['hire_date' => now()->subDays(5)]);
        Employee::factory()->create(['hire_date' => now()->subDays(45)]);

        $results = Employee::recentlyHired(30)->get();

        $this->assertEquals(1, $results->count());
    }

    /**
     * Test soft deletes.
     */
    public function test_employee_can_be_soft_deleted(): void
    {
        $employee = Employee::factory()->create();

        $employee->delete();

        $this->assertSoftDeleted('employees', ['id' => $employee->id]);
    }

    /**
     * Test that soft deleted employees can be restored.
     */
    public function test_soft_deleted_employee_can_be_restored(): void
    {
        $employee = Employee::factory()->create();
        $employee->delete();

        $employee->restore();

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test that hire_date is cast to date.
     */
    public function test_hire_date_is_cast_to_date(): void
    {
        $employee = Employee::factory()->create();

        $this->assertInstanceOf(\Carbon\Carbon::class, $employee->hire_date);
    }

    /**
     * Test that salary is cast to decimal.
     */
    public function test_salary_is_cast_to_decimal(): void
    {
        $employee = Employee::factory()->create(['salary' => 75000.50]);

        $this->assertEquals('75000.50', $employee->salary);
    }

    /**
     * Test that is_active is cast to boolean.
     */
    public function test_is_active_is_cast_to_boolean(): void
    {
        $employee = Employee::factory()->create(['is_active' => true]);

        $this->assertTrue($employee->is_active);
    }
}
