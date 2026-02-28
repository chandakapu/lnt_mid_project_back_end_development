@extends('layouts.enterprise')

@section('title', 'Employees')
@section('breadcrumb', 'Employees')

@section('content')
{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 mb-0">Employees</h1>
        <p class="text-muted mb-0 small">Manage your organization's workforce</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal" onclick="openAddModal()">
        <i class="bi bi-plus-lg me-1"></i>
        Add Employee
    </button>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Employees</p>
                        <h3 class="mb-0">{{ $totalEmployees ?? 0 }}</h3>
                    </div>
                    <div class="text-muted">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Active</p>
                        <h3 class="mb-0">{{ $activeEmployees ?? 0 }}</h3>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Departments</p>
                        <h3 class="mb-0">{{ $totalDepartments ?? 0 }}</h3>
                    </div>
                    <div class="text-muted">
                        <i class="bi bi-building fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">On Leave</p>
                        <h3 class="mb-0">{{ $onLeaveEmployees ?? 0 }}</h3>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-clock fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filters Card --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Name or ID" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select name="department" class="form-select">
                    <option value="">All Departments</option>
                    @foreach($departments ?? [] as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="terminated" {{ request('status') === 'terminated' ? 'selected' : '' }}>Terminated</option>
                    <option value="on_leave" {{ request('status') === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Employee Table --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Employee List</span>
        <span class="text-muted small">{{ $employees->total() }} records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Employee</th>
                        <th>Age</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees ?? [] as $employee)
                        <tr>
                            <td>
                                <div class="avatar-initials">
                                    {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $employee->full_name }}</div>
                                <div class="text-muted small">{{ $employee->email }}</div>
                            </td>
                            <td>{{ $employee->age ?? '-' }}</td>
                            <td>
                                <span class="font-monospace small">{{ $employee->phone ?? '-' }}</span>
                            </td>
                            <td style="max-width: 200px;">
                                <div class="text-truncate" title="{{ $employee->address ?? '' }}">
                                    {{ $employee->address ?? '-' }}
                                </div>
                            </td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->position ?? '-' }}</td>
                            <td>
                                @if($employee->status === 'active')
                                    <span class="status-badge status-active">Active</span>
                                @elseif($employee->status === 'terminated')
                                    <span class="status-badge status-terminated">Terminated</span>
                                @elseif($employee->status === 'on_leave')
                                    <span class="status-badge status-on-leave">On Leave</span>
                                @else
                                    <span class="status-badge status-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons justify-content-end">
                                    <button class="btn btn-sm btn-outline-secondary" 
                                            onclick="openEditModal({{ json_encode($employee) }})" 
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-3">No employees found</p>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#employeeModal" onclick="openAddModal()">
                                    <i class="bi bi-plus-lg me-1"></i> Add First Employee
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Pagination --}}
    @if(isset($employees) && $employees->hasPages())
        <div class="card-footer bg-tertiary">
            <div class="d-flex justify-content-end">
                {{ $employees->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Add/Edit Employee Modal --}}
<div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="employeeForm" method="POST" action="{{ route('employees.store') }}">
                @csrf
                <input type="hidden" id="employeeId" name="_method" value="POST">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        {{-- Personal Information Section --}}
                        <div class="col-12">
                            <h6 class="border-bottom-custom pb-2 mb-3">Personal Information</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required 
                                   minlength="5" maxlength="20">
                            <div class="invalid-feedback">First name must be 5-20 characters.</div>
                            <div class="form-text">5-20 characters required</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required
                                   minlength="5" maxlength="20">
                            <div class="invalid-feedback">Last name must be 5-20 characters.</div>
                            <div class="form-text">5-20 characters required</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="age" name="age" required min="21">
                            <div class="invalid-feedback">Age must be greater than 20.</div>
                            <div class="form-text">Must be older than 20</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone" required
                                   pattern="^08\d{7,10}$" placeholder="08xxxxxxxxx">
                            <div class="invalid-feedback">Phone must be 9-12 digits and start with 08.</div>
                            <div class="form-text">Format: 08xxxxxxxxx (9-12 digits)</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="employee_id" class="form-label">Employee ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="employee_id" name="employee_id" required>
                            <div class="invalid-feedback">Employee ID is required.</div>
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="address" name="address" rows="2" required
                                      minlength="10" maxlength="40"></textarea>
                            <div class="invalid-feedback">Address must be 10-40 characters.</div>
                            <div class="form-text">10-40 characters required</div>
                        </div>
                        
                        {{-- Employment Information Section --}}
                        <div class="col-12 mt-4">
                            <h6 class="border-bottom-custom pb-2 mb-3">Employment Information</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="department_id" class="form-label">Department</label>
                            <select class="form-select" id="department_id" name="department_id">
                                <option value="">Select Department</option>
                                @foreach($departments ?? [] as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="position" class="form-label">Position</label>
                            <input type="text" class="form-control" id="position" name="position">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="hire_date" class="form-label">Hire Date</label>
                            <input type="date" class="form-control" id="hire_date" name="hire_date">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" class="form-control" id="salary" name="salary" step="0.01" min="0">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="terminated">Terminated</option>
                                <option value="on_leave">On Leave</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="manager_id" class="form-label">Manager</label>
                            <select class="form-select" id="manager_id" name="manager_id">
                                <option value="">Select Manager</option>
                                @foreach($managers ?? [] as $manager)
                                    <option value="{{ $manager->id }}">{{ $manager->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Active Record
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        <span id="submitText">Save Employee</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Validation Error Toast --}}
@if($errors->any())
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
            <div class="toast-header">
                <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                <strong class="me-auto">Validation Error</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
// Modal Functions
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Employee';
    document.getElementById('employeeForm').action = "{{ route('employees.store') }}";
    document.getElementById('employeeId').value = 'POST';
    document.getElementById('submitText').textContent = 'Save Employee';
    document.getElementById('employeeForm').reset();
    clearValidation();
}

function openEditModal(employee) {
    document.getElementById('modalTitle').textContent = 'Edit Employee';
    document.getElementById('employeeForm').action = "/employees/" + employee.id;
    document.getElementById('employeeId').value = 'PUT';
    document.getElementById('submitText').textContent = 'Update Employee';
    
    // Fill form fields
    document.getElementById('first_name').value = employee.first_name;
    document.getElementById('last_name').value = employee.last_name;
    document.getElementById('email').value = employee.email;
    document.getElementById('age').value = employee.age || '';
    document.getElementById('phone').value = employee.phone || '';
    document.getElementById('employee_id').value = employee.employee_id;
    document.getElementById('address').value = employee.address || '';
    document.getElementById('department_id').value = employee.department_id || '';
    document.getElementById('position').value = employee.position || '';
    document.getElementById('hire_date').value = employee.hire_date ? employee.hire_date.split('T')[0] : '';
    document.getElementById('salary').value = employee.salary || '';
    document.getElementById('status').value = employee.status;
    document.getElementById('manager_id').value = employee.manager_id || '';
    document.getElementById('notes').value = employee.notes || '';
    document.getElementById('is_active').checked = employee.is_active;
    
    clearValidation();
}

// Clear validation states
function clearValidation() {
    document.querySelectorAll('.form-control, .form-select').forEach(function(el) {
        el.classList.remove('is-invalid');
    });
}

// Form Validation
(function() {
    'use strict';
    
    const form = document.getElementById('employeeForm');
    
    form.addEventListener('submit', function(event) {
        let isValid = true;
        
        // Clear previous validation
        clearValidation();
        
        // Validate First Name (5-20 chars)
        const firstName = document.getElementById('first_name');
        if (firstName.value.length < 5 || firstName.value.length > 20) {
            firstName.classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate Last Name (5-20 chars)
        const lastName = document.getElementById('last_name');
        if (lastName.value.length < 5 || lastName.value.length > 20) {
            lastName.classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate Age (> 20)
        const age = document.getElementById('age');
        if (parseInt(age.value) <= 20) {
            age.classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate Address (10-40 chars)
        const address = document.getElementById('address');
        if (address.value.length < 10 || address.value.length > 40) {
            address.classList.add('is-invalid');
            isValid = false;
        }
        
        // Validate Phone (9-12 digits, starts with 08)
        const phone = document.getElementById('phone');
        const phoneRegex = /^08\d{7,10}$/;
        if (!phoneRegex.test(phone.value)) {
            phone.classList.add('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        form.classList.add('was-validated');
    }, false);
})();
</script>
@endpush
