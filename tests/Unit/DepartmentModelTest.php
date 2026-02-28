<?php

namespace Tests\Unit;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that department has employees relationship.
     */
    public function test_department_has_employees(): void
    {
        $department = Department::factory()->create();
        Employee::factory()->count(3)->create(['department_id' => $department->id]);

        $this->assertEquals(3, $department->employees->count());
    }

    /**
     * Test active scope.
     */
    public function test_active_scope(): void
    {
        Department::factory()->count(5)->active()->create();
        Department::factory()->count(3)->inactive()->create();

        $activeDepartments = Department::active()->get();

        $this->assertEquals(5, $activeDepartments->count());
        $this->assertTrue($activeDepartments->every(fn ($d) => $d->is_active === true));
    }

    /**
     * Test by location scope.
     */
    public function test_by_location_scope(): void
    {
        Department::factory()->create(['location' => 'New York']);
        Department::factory()->create(['location' => 'London']);
        Department::factory()->create(['location' => 'Paris']);

        $results = Department::byLocation('New')->get();

        $this->assertEquals(1, $results->count());
        $this->assertEquals('New York', $results->first()->location);
    }

    /**
     * Test search scope.
     */
    public function test_search_scope(): void
    {
        Department::factory()->create(['name' => 'Engineering', 'code' => 'ENG']);
        Department::factory()->create(['name' => 'Marketing', 'code' => 'MKT']);

        $results = Department::search('Engineering')->get();

        $this->assertEquals(1, $results->count());
        $this->assertEquals('Engineering', $results->first()->name);
    }

    /**
     * Test with employees scope.
     */
    public function test_with_employees_scope(): void
    {
        $department1 = Department::factory()->active()->create();
        $department2 = Department::factory()->active()->create();

        Employee::factory()->count(3)->create(['department_id' => $department1->id]);

        $results = Department::withEmployees()->get();

        $this->assertEquals(1, $results->count());
        $this->assertTrue($results->first()->is($department1));
    }

    /**
     * Test without employees scope.
     */
    public function test_without_employees_scope(): void
    {
        $department1 = Department::factory()->create();
        $department2 = Department::factory()->create();

        Employee::factory()->create(['department_id' => $department1->id]);

        $results = Department::withoutEmployees()->get();

        $this->assertEquals(1, $results->count());
        $this->assertTrue($results->first()->is($department2));
    }

    /**
     * Test active employees count attribute.
     */
    public function test_active_employees_count_attribute(): void
    {
        $department = Department::factory()->create();
        Employee::factory()->count(5)->create([
            'department_id' => $department->id,
            'status' => 'active',
        ]);
        Employee::factory()->count(2)->create([
            'department_id' => $department->id,
            'status' => 'inactive',
        ]);

        $this->assertEquals(5, $department->active_employees_count);
    }

    /**
     * Test soft deletes.
     */
    public function test_department_can_be_soft_deleted(): void
    {
        $department = Department::factory()->create();

        $department->delete();

        $this->assertSoftDeleted('departments', ['id' => $department->id]);
    }

    /**
     * Test that soft deleted departments can be restored.
     */
    public function test_soft_deleted_department_can_be_restored(): void
    {
        $department = Department::factory()->create();
        $department->delete();

        $department->restore();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test that is_active is cast to boolean.
     */
    public function test_is_active_is_cast_to_boolean(): void
    {
        $department = Department::factory()->create(['is_active' => false]);

        $this->assertFalse($department->is_active);
    }
}
