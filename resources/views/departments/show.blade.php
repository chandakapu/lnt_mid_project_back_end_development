@extends('layouts.enterprise')

@section('title', $department->name)
@section('breadcrumb', 'Departments / ' . $department->name)

@section('content')
<div class="animate-in space-y-6">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-primary-100 rounded-xl flex items-center justify-center">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $department->name }}</h1>
                <p class="text-gray-500">{{ $department->code }} {{ $department->location ? '• ' . $department->location : '' }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <x-ui.button variant="secondary" href="{{ route('departments.index') }}">
                Back to List
            </x-ui.button>
            <x-ui.button variant="primary" href="{{ route('departments.edit', $department) }}" icon="
                <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                    <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z/>
                </svg>
            ">
                Edit Department
            </x-ui.button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Department Information --}}
            <x-ui.card title="Department Information">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-caption">Name</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $department->name }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Code</p>
                        <x-ui.badge variant="neutral" class="mt-1">{{ $department->code }}</x-ui.badge>
                    </div>
                    <div>
                        <p class="text-caption">Location</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $department->location ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Status</p>
                        <div class="mt-1">
                            @if($department->is_active)
                                <x-ui.badge variant="success">Active</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Inactive</x-ui.badge>
                            @endif
                        </div>
                    </div>
                </div>

                @if($department->description)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <p class="text-caption mb-2">Description</p>
                        <p class="text-body whitespace-pre-wrap">{{ $department->description }}</p>
                    </div>
                @endif
            </x-ui.card>

            {{-- Employees Table --}}
            <x-ui.card title="Team Members" subtitle="{{ $department->employees->count() }} employees">
                @if($department->employees->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($department->employees as $employee)
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <x-ui.avatar size="sm" :name="$employee->full_name" />
                                                <a href="{{ route('employees.show', $employee) }}" 
                                                   class="font-medium text-primary-600 hover:text-primary-700">
                                                    {{ $employee->full_name }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-gray-600">{{ $employee->position ?? '—' }}</td>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state py-8">
                        <p class="empty-state-description">No employees in this department yet</p>
                        <x-ui.button variant="primary" size="sm" href="{{ route('employees.create') }}">
                            Add Employee
                        </x-ui.button>
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            
            {{-- Quick Stats --}}
            <x-ui.card title="Quick Stats">
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Total Employees</span>
                        <span class="text-lg font-bold text-gray-900">{{ $department->employees->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Active</span>
                        <span class="text-lg font-bold text-success-600">
                            {{ $department->employees->where('status', 'active')->count() }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">On Leave</span>
                        <span class="text-lg font-bold text-warning-600">
                            {{ $department->employees->where('status', 'on_leave')->count() }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Inactive</span>
                        <span class="text-lg font-bold text-gray-600">
                            {{ $department->employees->where('status', 'inactive')->count() }}
                        </span>
                    </div>
                </div>
            </x-ui.card>

            {{-- Record Info --}}
            <x-ui.card title="Record Info">
                <div class="space-y-4">
                    <div>
                        <p class="text-caption">Created</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $department->created_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-caption">Last Updated</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $department->updated_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                </div>
            </x-ui.card>

            {{-- Actions --}}
            <x-ui.card title="Actions">
                <div class="space-y-3">
                    <x-ui.button variant="primary" class="w-full justify-center" href="{{ route('departments.edit', $department) }}" icon="
                        <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                            <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z/>
                        </svg>
                    ">
                        Edit Department
                    </x-ui.button>
                    <x-ui.button variant="danger" class="w-full justify-center" onclick="showDeleteModal('{{ $department->id }}', '{{ route('departments.destroy', $department) }}')" icon="
                        <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                            <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16/>
                        </svg>
                    ">
                        Delete Department
                    </x-ui.button>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<x-ui.confirmation-modal
    id="delete-modal"
    title="Delete Department"
    message="Are you sure you want to delete this department? This action cannot be undone."
    confirm-text="Delete"
    cancel-text="Cancel"
    confirm-button-class="btn-danger"
    icon="warning"
/>

@push('scripts')
<script>
function showDeleteModal(departmentId, actionUrl) {
    showModal('delete-modal');
    document.getElementById('delete-modal-confirm').onclick = function() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = actionUrl;
        form.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(form);
        form.submit();
    };
}
</script>
@endpush
@endsection
