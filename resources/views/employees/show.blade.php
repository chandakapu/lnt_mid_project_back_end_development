@extends('layouts.enterprise')

@section('title', $employee->full_name)
@section('breadcrumb', 'Employees / ' . $employee->full_name)

@section('content')
<div class="animate-in space-y-6">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <x-ui.avatar size="lg" :name="$employee->full_name" />
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $employee->full_name }}</h1>
                <p class="text-gray-500">{{ $employee->email }}</p>
                @if($employee->position)
                    <p class="text-sm text-gray-600 mt-1">{{ $employee->position }} {{ $employee->department?->name ? '• ' . $employee->department->name : '' }}</p>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-3">
            <x-ui.button variant="secondary" href="{{ route('employees.index') }}">
                Back to List
            </x-ui.button>
            <x-ui.button variant="primary" href="{{ route('employees.edit', $employee) }}" icon="
                <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                    <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z/>
                </svg>
            ">
                Edit Profile
            </x-ui.button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Personal Information --}}
            <x-ui.card title="Personal Information">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-caption">Full Name</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Email</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->email }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Age</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->age ?? '—' }} years</p>
                    </div>
                    <div>
                        <p class="text-caption">Phone</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->phone ?? '—' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-caption">Address</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->address ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Employee ID</p>
                        <x-ui.badge variant="neutral" class="mt-1">{{ $employee->employee_id }}</x-ui.badge>
                    </div>
                    <div>
                        <p class="text-caption">Record Status</p>
                        <div class="mt-1">
                            @if($employee->is_active)
                                <x-ui.badge variant="success">Active Record</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Inactive Record</x-ui.badge>
                            @endif
                        </div>
                    </div>
                </div>
            </x-ui.card>

            {{-- Employment Information --}}
            <x-ui.card title="Employment Information">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-caption">Position</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->position ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Department</p>
                        <p class="mt-1">
                            @if($employee->department)
                                <a href="{{ route('departments.show', $employee->department) }}" 
                                   class="font-medium text-primary-600 hover:text-primary-700">
                                    {{ $employee->department->name }}
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-caption">Manager</p>
                        <p class="mt-1">
                            @if($employee->manager)
                                <a href="{{ route('employees.show', $employee->manager) }}" 
                                   class="font-medium text-primary-600 hover:text-primary-700">
                                    {{ $employee->manager->full_name }}
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-caption">Hire Date</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $employee->hire_date->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-caption">Salary</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $employee->salary ? '$' . number_format($employee->salary, 2) : '—' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-caption">Employment Status</p>
                        <div class="mt-1">
                            @if($employee->status === 'active')
                                <x-ui.badge variant="success">Active</x-ui.badge>
                            @elseif($employee->status === 'terminated')
                                <x-ui.badge variant="danger">Terminated</x-ui.badge>
                            @elseif($employee->status === 'on_leave')
                                <x-ui.badge variant="warning">On Leave</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Inactive</x-ui.badge>
                            @endif
                        </div>
                    </div>
                </div>
            </x-ui.card>

            {{-- Notes --}}
            @if($employee->notes)
                <x-ui.card title="Notes">
                    <p class="text-body whitespace-pre-wrap">{{ $employee->notes }}</p>
                </x-ui.card>
            @endif

            {{-- Subordinates --}}
            @if($employee->subordinates->count() > 0)
                <x-ui.card title="Direct Reports" subtitle="{{ $employee->subordinates->count() }} team members">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($employee->subordinates as $subordinate)
                            <a href="{{ route('employees.show', $subordinate) }}" 
                               class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-primary-300 hover:bg-primary-50/50 transition-all">
                                <x-ui.avatar size="sm" :name="$subordinate->full_name" />
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-gray-900 truncate">{{ $subordinate->full_name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $subordinate->position ?? 'No position' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </x-ui.card>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            
            {{-- Quick Actions --}}
            <x-ui.card title="Actions">
                <div class="space-y-3">
                    <x-ui.button variant="primary" class="w-full justify-center" href="{{ route('employees.edit', $employee) }}" icon="
                        <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                            <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z/>
                        </svg>
                    ">
                        Edit Employee
                    </x-ui.button>
                    <x-ui.button variant="danger" class="w-full justify-center" onclick="showDeleteModal('{{ $employee->id }}', '{{ route('employees.destroy', $employee) }}')" icon="
                        <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                            <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16/>
                        </svg>
                    ">
                        Delete Employee
                    </x-ui.button>
                </div>
            </x-ui.card>

            {{-- Record Info --}}
            <x-ui.card title="Record Info">
                <div class="space-y-4">
                    <div>
                        <p class="text-caption">Created</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $employee->created_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-caption">Last Updated</p>
                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $employee->updated_at->format('M d, Y h:i A') }}
                        </p>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>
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
