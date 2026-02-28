<?php

namespace App\Http\Controllers;

use App\Events\EmployeeCreated;
use App\Events\EmployeeDeleted;
use App\Events\EmployeeUpdated;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Employee::with(['department', 'manager'])->withTrashed();

        // Search functionality
        if (request()->filled('search')) {
            $search = request()->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if (request()->filled('department')) {
            $query->where('department_id', request()->department);
        }

        // Filter by status
        if (request()->filled('status')) {
            $query->where('status', request()->status);
        }

        $employees = $query->orderBy('last_name', 'asc')->paginate(10)->withQueryString();
        $departments = Department::where('is_active', true)->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $departments = Department::where('is_active', true)->get();
        $managers = Employee::where('is_active', true)->get();

        return view('employees.create', compact('departments', 'managers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');

        $employee = Employee::create($validated);

        event(new EmployeeCreated($employee));

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee): View
    {
        $employee->load(['department', 'manager', 'subordinates']);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee): View
    {
        $departments = Department::where('is_active', true)->get();
        $managers = Employee::where('is_active', true)
            ->where('id', '!=', $employee->id)
            ->get();

        return view('employees.edit', compact('employee', 'departments', 'managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');

        $changes = array_diff_assoc($validated, $employee->toArray());

        $employee->update($validated);

        event(new EmployeeUpdated($employee, $changes));

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        event(new EmployeeDeleted($employee));

        $employee->delete();

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Restore the specified soft-deleted employee.
     */
    public function restore(int $id): RedirectResponse
    {
        $employee = Employee::withTrashed()->find($id);

        if ($employee) {
            $employee->restore();

            // Clear dashboard cache
            Cache::forget('dashboard_stats');

            return redirect()->route('employees.index')
                ->with('success', 'Employee restored successfully.');
        }

        return redirect()->route('employees.index')
            ->with('error', 'Employee not found.');
    }

    /**
     * Permanently delete the specified employee.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $employee = Employee::withTrashed()->find($id);

        if ($employee) {
            $employee->forceDelete();

            // Clear dashboard cache
            Cache::forget('dashboard_stats');

            return redirect()->route('employees.index')
                ->with('success', 'Employee permanently deleted.');
        }

        return redirect()->route('employees.index')
            ->with('error', 'Employee not found.');
    }

    /**
     * Export employees to CSV.
     */
    public function export(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $employees = Employee::with(['department', 'manager'])->get();

        $filename = 'employees_'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($employees) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($file, [
                'ID',
                'Employee ID',
                'First Name',
                'Last Name',
                'Email',
                'Age',
                'Phone',
                'Address',
                'Position',
                'Department',
                'Manager',
                'Status',
                'Hire Date',
                'Salary',
                'Created At',
            ]);

            // Data rows
            foreach ($employees as $employee) {
                fputcsv($file, [
                    $employee->id,
                    $employee->employee_id,
                    $employee->first_name,
                    $employee->last_name,
                    $employee->email,
                    $employee->age ?? '',
                    $employee->phone ?? '',
                    $employee->address ?? '',
                    $employee->position ?? '',
                    $employee->department?->name ?? '',
                    $employee->manager?->full_name ?? '',
                    $employee->status,
                    $employee->hire_date?->format('Y-m-d') ?? '',
                    $employee->salary ?? '',
                    $employee->created_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
