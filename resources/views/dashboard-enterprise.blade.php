@extends('layouts.enterprise')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="animate-in space-y-8">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome back, Admin</h1>
            <p class="text-gray-500 mt-1">Here's what's happening with your workforce today.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('employees.export') }}" class="btn btn-secondary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </a>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Employee
            </a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Total Employees --}}
        <div class="stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="stat-card-label">Total Employees</p>
                    <p class="stat-card-value mt-2">{{ number_format($totalEmployees) }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="text-success-600 font-medium">+12%</span> from last month
                    </p>
                </div>
                <div class="stat-card-icon bg-primary-50">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Active Employees --}}
        <div class="stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="stat-card-label">Active Now</p>
                    <p class="stat-card-value mt-2">{{ number_format($activeEmployees) }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="text-success-600 font-medium">{{ round(($activeEmployees / max($totalEmployees, 1)) * 100) }}%</span> active rate
                    </p>
                </div>
                <div class="stat-card-icon bg-success-50">
                    <svg class="w-6 h-6 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Departments --}}
        <div class="stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="stat-card-label">Departments</p>
                    <p class="stat-card-value mt-2">{{ number_format($totalDepartments) }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="text-primary-600 font-medium">{{ $activeDepartments }}</span> active depts
                    </p>
                </div>
                <div class="stat-card-icon bg-purple-50">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- On Leave --}}
        <div class="stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="stat-card-label">On Leave</p>
                    <p class="stat-card-value mt-2">{{ number_format($statusBreakdown['on_leave'] ?? 0) }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="text-warning-600 font-medium">Expected back</span> soon
                    </p>
                </div>
                <div class="stat-card-icon bg-warning-50">
                    <svg class="w-6 h-6 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Employees Table --}}
        <div class="lg:col-span-2">
            <x-ui.card title="Recent Employees" subtitle="Latest team members added">
                <x-slot name="actions">
                    <a href="{{ route('employees.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700">
                        View All &rarr;
                    </a>
                </x-slot>

                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>ID</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEmployees as $employee)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <x-ui.avatar size="sm" :name="$employee->full_name" />
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $employee->full_name }}</p>
                                                <p class="text-xs text-gray-500">{{ $employee->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <x-ui.badge variant="neutral">{{ $employee->employee_id }}</x-ui.badge>
                                    </td>
                                    <td class="text-gray-600">
                                        {{ $employee->department?->name ?? '—' }}
                                    </td>
                                    <td>
                                        @if($employee->status === 'active')
                                            <x-ui.badge variant="success">Active</x-ui.badge>
                                        @elseif($employee->status === 'terminated')
                                            <x-ui.badge variant="danger">Terminated</x-ui.badge>
                                        @elseif($employee->status === 'on_leave')
                                            <x-ui.badge variant="warning">On Leave</x-ui.badge>
                                        @else
                                            <x-ui.badge variant="neutral">Inactive</x-ui.badge>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('employees.show', $employee) }}"
                                           class="text-sm font-medium text-gray-600 hover:text-primary-600">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state py-8">
                                            <p class="empty-state-description">No employees yet</p>
                                            <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
                                                Add Employee
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        {{-- Status Breakdown --}}
        <div>
            <x-ui.card title="Status Breakdown" subtitle="Employee distribution">
                <div class="space-y-5">
                    @php
                        $statusColors = [
                            'active' => 'bg-success-500',
                            'terminated' => 'bg-danger-500',
                            'on_leave' => 'bg-warning-500',
                            'inactive' => 'bg-gray-400',
                        ];
                        $statusLabels = [
                            'active' => 'Active',
                            'terminated' => 'Terminated',
                            'on_leave' => 'On Leave',
                            'inactive' => 'Inactive',
                        ];
                    @endphp

                    @foreach($statusBreakdown as $status => $count)
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">{{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $count }}</span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $statusColors[$status] ?? 'bg-gray-400' }} rounded-full transition-all duration-500"
                                     style="width: {{ $totalEmployees > 0 ? ($count / $totalEmployees) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Quick Stats --}}
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <p class="text-2xl font-bold text-gray-900">{{ $totalEmployees }}</p>
                            <p class="text-xs text-gray-500 mt-1">Total Headcount</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                            <p class="text-2xl font-bold text-gray-900">{{ $totalDepartments }}</p>
                            <p class="text-xs text-gray-500 mt-1">Departments</p>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    {{-- Top Departments --}}
    <x-ui.card title="Top Departments" subtitle="By employee count">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($departmentStats as $dept)
                <a href="{{ route('departments.show', $dept) }}"
                   class="group p-4 border border-gray-200 rounded-lg hover:border-primary-300 hover:bg-primary-50/50 transition-all">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 group-hover:text-primary-700">{{ $dept->name }}</p>
                                <p class="text-xs text-gray-500">{{ $dept->location ?? 'No location' }}</p>
                            </div>
                        </div>
                        <x-ui.badge variant="primary">{{ $dept->employees_count }}</x-ui.badge>
                    </div>
                </a>
            @empty
                <div class="col-span-full">
                    <div class="empty-state">
                        <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="empty-state-title">No departments yet</p>
                        <p class="empty-state-description">Create your first department to get started</p>
                        <a href="{{ route('departments.create') }}" class="btn btn-primary">
                            Create Department
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </x-ui.card>
</div>
@endsection
