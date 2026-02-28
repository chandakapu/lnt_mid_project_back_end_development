<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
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
     * Test that the employee index page displays correctly.
     */
    public function test_can_view_employee_index(): void
    {
        $response = $this->get(route('employees.index'));

        $response->assertStatus(200);
        $response->assertViewIs('employees.index');
        $response->assertViewHas('employees');
        $response->assertViewHas('departments');
    }

    /**
     * Test that employees can be searched.
     */
    public function test_can_search_employees(): void
    {
        Employee::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Employee::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $response = $this->get(route('employees.index', ['search' => 'John']));

        $response->assertStatus(200);
        $response->assertViewHas('employees', function ($employees) {
            return $employees->total() === 1;
        });
    }

    /**
     * Test that employees can be filtered by department.
     */
    public function test_can_filter_employees_by_department(): void
    {
        $department1 = Department::factory()->create();
        $department2 = Department::factory()->create();

        Employee::factory()->create(['department_id' => $department1->id]);
        Employee::factory()->create(['department_id' => $department2->id]);

        $response = $this->get(route('employees.index', ['department' => $department1->id]));

        $response->assertStatus(200);
        $response->assertViewHas('employees', function ($employees) use ($department1) {
            return collect($employees->items())->every(fn ($e) => $e->department_id === $department1->id);
        });
    }

    /**
     * Test that employees can be filtered by status.
     */
    public function test_can_filter_employees_by_status(): void
    {
        Employee::factory()->create(['status' => 'active']);
        Employee::factory()->create(['status' => 'inactive']);
        Employee::factory()->create(['status' => 'on_leave']);

        $response = $this->get(route('employees.index', ['status' => 'active']));

        $response->assertStatus(200);
        $response->assertViewHas('employees', function ($employees) {
            return collect($employees->items())->every(fn ($e) => $e->status === 'active');
        });
    }

    /**
     * Test that the create employee form displays correctly.
     */
    public function test_can_view_create_employee_form(): void
    {
        Department::factory()->count(3)->create(['is_active' => true]);

        $response = $this->get(route('employees.create'));

        $response->assertStatus(200);
        $response->assertViewIs('employees.create');
        $response->assertViewHas('departments');
        $response->assertViewHas('managers');
    }

    /**
     * Test that a new employee can be created.
     */
    public function test_can_create_employee(): void
    {
        $department = Department::factory()->create(['is_active' => true]);

        $employeeData = [
            'first_name' => 'Johnny', // At least 5 characters
            'last_name' => 'Doejohn', // At least 5 characters
            'email' => 'john.doe@example.com',
            'age' => 30,
            'address' => '123 Main Street, City, State',
            'phone' => '08123456789',
            'employee_id' => 'EMP-001',
            'hire_date' => '2024-01-15',
            'position' => 'Software Engineer',
            'salary' => 75000,
            'department_id' => $department->id,
            'status' => 'active',
            'is_active' => true,
        ];

        $response = $this->post(route('employees.store'), $employeeData);

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'email' => 'john.doe@example.com',
            'employee_id' => 'EMP-001',
            'position' => 'Software Engineer',
        ]);
    }

    /**
     * Test validation rules for employee creation.
     */
    public function test_employee_creation_validates_required_fields(): void
    {
        $response = $this->post(route('employees.store'), []);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'email',
            'age',
            'address',
            'employee_id',
            'hire_date',
            'status',
        ]);
    }

    /**
     * Test validation rules for employee name length.
     */
    public function test_employee_name_has_min_max_length(): void
    {
        $department = Department::factory()->create(['is_active' => true]);

        // Test too short first name
        $response = $this->post(route('employees.store'), [
            'first_name' => 'Jo', // Less than 5 characters
            'last_name' => 'Doe',
            'email' => 'test@example.com',
            'age' => 30,
            'address' => '123 Main Street, City, State',
            'phone' => '08123456789',
            'employee_id' => 'EMP-001',
            'hire_date' => '2024-01-15',
            'department_id' => $department->id,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('first_name');
    }

    /**
     * Test validation rules for phone number format.
     */
    public function test_phone_number_must_start_with_08(): void
    {
        $department = Department::factory()->create(['is_active' => true]);

        // Test invalid phone number
        $response = $this->post(route('employees.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'address' => '123 Main Street, City, State',
            'phone' => '0912345678', // Doesn't start with 08
            'employee_id' => 'EMP-001',
            'hire_date' => '2024-01-15',
            'department_id' => $department->id,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    /**
     * Test that employee can be viewed.
     */
    public function test_can_view_employee(): void
    {
        $employee = Employee::factory()->create();

        $response = $this->get(route('employees.show', $employee));

        $response->assertStatus(200);
        $response->assertViewIs('employees.show');
        $response->assertViewHas('employee', $employee);
    }

    /**
     * Test that the edit employee form displays correctly.
     */
    public function test_can_view_edit_employee_form(): void
    {
        $employee = Employee::factory()->create();
        Department::factory()->count(3)->create(['is_active' => true]);

        $response = $this->get(route('employees.edit', $employee));

        $response->assertStatus(200);
        $response->assertViewIs('employees.edit');
        $response->assertViewHas('employee', $employee);
        $response->assertViewHas('departments');
    }

    /**
     * Test that an employee can be updated.
     */
    public function test_can_update_employee(): void
    {
        $employee = Employee::factory()->create([
            'position' => 'Junior Developer',
            'salary' => 50000,
            'age' => 30,
            'address' => '123 Main Street, City, State',
        ]);

        $updateData = [
            'first_name' => $employee->first_name,
            'last_name' => $employee->last_name,
            'email' => $employee->email,
            'age' => 31,
            'address' => '456 Oak Avenue, New City, State',
            'phone' => '08123456789',
            'employee_id' => $employee->employee_id,
            'hire_date' => $employee->hire_date->format('Y-m-d'),
            'position' => 'Senior Developer',
            'salary' => 85000,
            'department_id' => $employee->department_id,
            'status' => $employee->status,
            'is_active' => true,
        ];

        $response = $this->put(route('employees.update', $employee), $updateData);

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'position' => 'Senior Developer',
            'salary' => 85000,
        ]);
    }

    /**
     * Test that an employee can be soft deleted.
     */
    public function test_can_soft_delete_employee(): void
    {
        $employee = Employee::factory()->create();

        $response = $this->delete(route('employees.destroy', $employee));

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('employees', ['id' => $employee->id]);
    }

    /**
     * Test that soft deleted employees can be viewed.
     */
    public function test_can_view_soft_deleted_employees(): void
    {
        $employee = Employee::factory()->create();
        $this->delete(route('employees.destroy', $employee));

        $response = $this->get(route('employees.index'));

        $response->assertStatus(200);
        $response->assertSee($employee->full_name);
    }

    /**
     * Test that a soft deleted employee can be restored.
     */
    public function test_can_restore_employee(): void
    {
        $employee = Employee::factory()->create();
        $this->delete(route('employees.destroy', $employee));

        $response = $this->post(route('employees.restore', $employee->id));

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test that employees can be exported to CSV.
     */
    public function test_can_export_employees_to_csv(): void
    {
        Employee::factory()->count(5)->create();

        $response = $this->get(route('employees.export'));

        $response->assertStatus(200);
        $response->assertDownload();
    }

    /**
     * Test that duplicate employee IDs cannot be created.
     */
    public function test_employee_id_must_be_unique(): void
    {
        $department = Department::factory()->create(['is_active' => true]);
        Employee::factory()->create(['employee_id' => 'EMP-001']);

        $response = $this->post(route('employees.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'age' => 28,
            'address' => '456 Oak Avenue, City, State',
            'phone' => '08987654321',
            'employee_id' => 'EMP-001', // Duplicate
            'hire_date' => '2024-01-15',
            'department_id' => $department->id,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('employee_id');
    }

    /**
     * Test that duplicate emails cannot be created.
     */
    public function test_email_must_be_unique(): void
    {
        $department = Department::factory()->create(['is_active' => true]);
        Employee::factory()->create(['email' => 'unique@example.com']);

        $response = $this->post(route('employees.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'unique@example.com', // Duplicate
            'age' => 28,
            'address' => '456 Oak Avenue, City, State',
            'phone' => '08987654321',
            'employee_id' => 'EMP-002',
            'hire_date' => '2024-01-15',
            'department_id' => $department->id,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test that age must be greater than 20.
     */
    public function test_age_must_be_greater_than_20(): void
    {
        $department = Department::factory()->create(['is_active' => true]);

        $response = $this->post(route('employees.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'age' => 20, // Not greater than 20
            'address' => '123 Main Street, City, State',
            'phone' => '08123456789',
            'employee_id' => 'EMP-001',
            'hire_date' => '2024-01-15',
            'department_id' => $department->id,
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors('age');
    }
}
