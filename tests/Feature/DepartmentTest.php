<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }

    /**
     * Test that the department index page displays correctly.
     */
    public function test_can_view_department_index(): void
    {
        $response = $this->get(route('departments.index'));

        $response->assertStatus(200);
        $response->assertViewIs('departments.index');
        $response->assertViewHas('departments');
    }

    /**
     * Test that departments can be searched.
     */
    public function test_can_search_departments(): void
    {
        Department::factory()->create(['name' => 'Engineering', 'code' => 'ENG']);
        Department::factory()->create(['name' => 'Marketing', 'code' => 'MKT']);

        $response = $this->get(route('departments.index', ['search' => 'Engineering']));

        $response->assertStatus(200);
        $response->assertViewHas('departments', function ($departments) {
            return $departments->total() === 1;
        });
    }

    /**
     * Test that the create department form displays correctly.
     */
    public function test_can_view_create_department_form(): void
    {
        $response = $this->get(route('departments.create'));

        $response->assertStatus(200);
        $response->assertViewIs('departments.create');
    }

    /**
     * Test that a new department can be created.
     */
    public function test_can_create_department(): void
    {
        $departmentData = [
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'Handles employee relations and benefits',
            'location' => 'Building A, Floor 2',
            'is_active' => true,
        ];

        $response = $this->post(route('departments.store'), $departmentData);

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'name' => 'Human Resources',
            'code' => 'HR',
        ]);
    }

    /**
     * Test validation rules for department creation.
     */
    public function test_department_creation_validates_required_fields(): void
    {
        $response = $this->post(route('departments.store'), []);

        $response->assertSessionHasErrors([
            'name',
            'code',
        ]);
    }

    /**
     * Test that department code must be unique.
     */
    public function test_department_code_must_be_unique(): void
    {
        Department::factory()->create(['code' => 'ENG']);

        $response = $this->post(route('departments.store'), [
            'name' => 'Another Engineering',
            'code' => 'ENG', // Duplicate
            'description' => 'Test department',
            'is_active' => true,
        ]);

        $response->assertSessionHasErrors('code');
    }

    /**
     * Test that a department can be viewed.
     */
    public function test_can_view_department(): void
    {
        $department = Department::factory()->create();

        $response = $this->get(route('departments.show', $department));

        $response->assertStatus(200);
        $response->assertViewIs('departments.show');
        $response->assertViewHas('department', $department);
    }

    /**
     * Test that the edit department form displays correctly.
     */
    public function test_can_view_edit_department_form(): void
    {
        $department = Department::factory()->create();

        $response = $this->get(route('departments.edit', $department));

        $response->assertStatus(200);
        $response->assertViewIs('departments.edit');
        $response->assertViewHas('department', $department);
    }

    /**
     * Test that a department can be updated.
     */
    public function test_can_update_department(): void
    {
        $department = Department::factory()->create([
            'name' => 'Old Name',
            'code' => 'OLD',
        ]);

        $updateData = [
            'name' => 'New Name',
            'code' => 'NEW',
            'description' => $department->description,
            'location' => $department->location,
            'is_active' => true,
        ];

        $response = $this->put(route('departments.update', $department), $updateData);

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'New Name',
            'code' => 'NEW',
        ]);
    }

    /**
     * Test that a department without employees can be deleted.
     */
    public function test_can_delete_department_without_employees(): void
    {
        $department = Department::factory()->create();

        $response = $this->delete(route('departments.destroy', $department));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('success');

        // Department should be soft deleted, not permanently deleted
        $this->assertSoftDeleted('departments', ['id' => $department->id]);
    }

    /**
     * Test that a department with employees cannot be deleted.
     */
    public function test_cannot_delete_department_with_employees(): void
    {
        $department = Department::factory()->create();
        Employee::factory()->create(['department_id' => $department->id]);

        $response = $this->delete(route('departments.destroy', $department));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    /**
     * Test that a soft deleted department can be restored.
     */
    public function test_can_restore_department(): void
    {
        $department = Department::factory()->create();
        $this->delete(route('departments.destroy', $department));

        $response = $this->post(route('departments.restore', $department->id));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test that a department can be permanently deleted.
     */
    public function test_can_force_delete_department(): void
    {
        $department = Department::factory()->create();
        $this->delete(route('departments.destroy', $department));

        $response = $this->post(route('departments.force-delete', $department->id));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    /**
     * Test that department employee count is displayed.
     */
    public function test_department_shows_employee_count(): void
    {
        $department = Department::factory()->create();
        Employee::factory()->count(3)->create(['department_id' => $department->id]);

        $response = $this->get(route('departments.index'));

        $response->assertStatus(200);
        $response->assertSee('3');
    }
}
