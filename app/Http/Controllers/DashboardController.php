<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        // Cache dashboard stats for 5 minutes
        $cacheDuration = now()->addMinutes(5);

        $stats = Cache::remember('dashboard_stats', $cacheDuration, function () {
            $totalEmployees = Employee::count();
            $activeEmployees = Employee::where('status', 'active')->count();
            $totalDepartments = Department::count();
            $activeDepartments = Department::where('is_active', true)->count();

            $recentEmployees = Employee::with('department')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $departmentStats = Department::withCount('employees')
                ->orderByDesc('employees_count')
                ->limit(5)
                ->get();

            $statusBreakdown = [
                'active' => Employee::where('status', 'active')->count(),
                'inactive' => Employee::where('status', 'inactive')->count(),
                'terminated' => Employee::where('status', 'terminated')->count(),
                'on_leave' => Employee::where('status', 'on_leave')->count(),
            ];

            return compact(
                'totalEmployees',
                'activeEmployees',
                'totalDepartments',
                'activeDepartments',
                'recentEmployees',
                'departmentStats',
                'statusBreakdown'
            );
        });

        return view('dashboard-enterprise', $stats);
    }
}
