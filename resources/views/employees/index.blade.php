@extends('layouts.enterprise')

@section('title', 'Employees')
@section('breadcrumb', 'Employees')

@section('content')
<div class="animate-in space-y-6">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Employees</h1>
            <p class="text-gray-500 mt-1">Manage your team members and their information</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('employees.export') }}" class="btn btn-secondary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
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

    {{-- Filters Card --}}
    <x-ui.card>
        <form action="{{ route('employees.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="form-label">Search</label>
                <div class="relative">
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employees..." 
                           class="form-input pl-10">
                </div>
            </div>
            
            <div>
                <label class="form-label">Department</label>
                <select name="department" class="form-input form-select">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="terminated" {{ request('status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
                    <option value="on_leave" {{ request('status') === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary flex-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-ghost">Clear</a>
            </div>
        </form>
    </x-ui.card>

    {{-- Employees Table --}}
    <x-ui.card>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Hire Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar size="sm" :name="$employee->full_name" />
                                    <div>
                                        <a href="{{ route('employees.show', $employee) }}" 
                                           class="font-medium text-primary-600 hover:text-primary-700">
                                            {{ $employee->full_name }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $employee->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <x-ui.badge variant="neutral">{{ $employee->employee_id }}</x-ui.badge>
                            </td>
                            <td class="text-gray-600">
                                {{ $employee->position ?? '—' }}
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
                            <td class="text-gray-600">
                                {{ $employee->hire_date->format('M d, Y') }}
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('employees.show', $employee) }}" 
                                       class="text-sm font-medium text-gray-600 hover:text-primary-600">
                                        View
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" 
                                       class="text-sm font-medium text-gray-600 hover:text-success-600">
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="showDeleteModal('{{ $employee->id }}', '{{ route('employees.destroy', $employee) }}')"
                                            class="text-sm font-medium text-gray-600 hover:text-danger-600">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state py-12">
                                    <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <p class="empty-state-title">No employees found</p>
                                    <p class="empty-state-description">Get started by adding your first employee</p>
                                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                        Add Employee
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($employees->hasPages())
            <div class="card-footer">
                {{ $employees->links('components.ui.pagination') }}
            </div>
        @endif
    </x-ui.card>
</div>

{{-- Delete Confirmation Modal --}}
<x-ui.confirmation-modal
    id="delete-modal"
    title="Delete Employee"
    message="Are you sure you want to delete this employee? This action will soft delete the record and can be restored later."
    confirm-text="Delete"
    cancel-text="Cancel"
    confirm-button-class="btn-danger"
    icon="warning"
/>

@push('scripts')
<script>
let deleteFormAction = null;

function showDeleteModal(employeeId, actionUrl) {
    deleteFormAction = actionUrl;
    showModal('delete-modal');
}

document.getElementById('delete-modal-confirm')?.addEventListener('click', function() {
    if (deleteFormAction) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteFormAction;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
});
</script>
@endpush
@endsection
