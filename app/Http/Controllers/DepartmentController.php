<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Department::withCount('employees')->withTrashed();

        // Search functionality
        if (request()->filled('search')) {
            $search = request()->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();

        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');

        Department::create($validated);

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department): View
    {
        $department->load(['employees' => function ($query) {
            $query->where('is_active', true)->orderBy('last_name', 'asc');
        }]);

        return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');

        $department->update($validated);

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department): RedirectResponse
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')
                ->with('error', 'Cannot delete department with existing employees.');
        }

        $department->delete();

        // Clear dashboard cache
        Cache::forget('dashboard_stats');

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    /**
     * Restore the specified soft-deleted department.
     */
    public function restore(int $id): RedirectResponse
    {
        $department = Department::withTrashed()->find($id);

        if ($department) {
            $department->restore();

            // Clear dashboard cache
            Cache::forget('dashboard_stats');

            return redirect()->route('departments.index')
                ->with('success', 'Department restored successfully.');
        }

        return redirect()->route('departments.index')
            ->with('error', 'Department not found.');
    }

    /**
     * Permanently delete the specified department.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $department = Department::withTrashed()->find($id);

        if ($department) {
            $department->forceDelete();

            // Clear dashboard cache
            Cache::forget('dashboard_stats');

            return redirect()->route('departments.index')
                ->with('success', 'Department permanently deleted.');
        }

        return redirect()->route('departments.index')
            ->with('error', 'Department not found.');
    }
}
