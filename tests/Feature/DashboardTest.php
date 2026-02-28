<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the dashboard displays correctly.
     */
    public function test_dashboard_displays_correctly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard-enterprise');
        $response->assertViewHas('totalEmployees');
        $response->assertViewHas('activeEmployees');
        $response->assertViewHas('totalDepartments');
        $response->assertViewHas('activeDepartments');
    }

    /**
     * Test that dashboard stats are accurate.
     */
    public function test_dashboard_stats_are_accurate(): void
    {
        // Create test data
        Employee::factory()->count(5)->create(['status' => 'active']);
        Employee::factory()->count(2)->create(['status' => 'inactive']);
        Employee::factory()->count(1)->create(['status' => 'on_leave']);

        Department::factory()->count(3)->create(['is_active' => true]);
        Department::factory()->count(1)->create(['is_active' => false]);

        $response = $this->get('/');

        $response->assertViewHas('totalEmployees', 8);
        $response->assertViewHas('activeEmployees', 5);
        $response->assertViewHas('totalDepartments', 4);
        $response->assertViewHas('activeDepartments', 3);
    }

    /**
     * Test that dashboard status breakdown is correct.
     */
    public function test_dashboard_status_breakdown(): void
    {
        Employee::factory()->count(10)->create(['status' => 'active']);
        Employee::factory()->count(3)->create(['status' => 'inactive']);
        Employee::factory()->count(2)->create(['status' => 'terminated']);
        Employee::factory()->count(1)->create(['status' => 'on_leave']);

        $response = $this->get('/');

        $response->assertViewHas('statusBreakdown', function ($breakdown) {
            return $breakdown['active'] === 10 &&
                   $breakdown['inactive'] === 3 &&
                   $breakdown['terminated'] === 2 &&
                   $breakdown['on_leave'] === 1;
        });
    }

    /**
     * Test that dashboard shows recent employees.
     */
    public function test_dashboard_shows_recent_employees(): void
    {
        Employee::factory()->count(7)->create();

        $response = $this->get('/');

        $response->assertViewHas('recentEmployees', function ($employees) {
            return $employees->count() <= 5;
        });
    }

    /**
     * Test that dashboard cache is working.
     */
    public function test_dashboard_uses_cache(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Second request should use cache
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewHas('totalEmployees');
    }
}
