@extends('layouts.enterprise')

@section('title', 'Edit Employee')
@section('breadcrumb', 'Employees / Edit / ' . $employee->full_name)

@section('content')
<div class="animate-in max-w-5xl">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Employee</h1>
            <p class="text-gray-500 mt-1">Update team member information</p>
        </div>
        <x-ui.button variant="secondary" href="{{ route('employees.index') }}">
            Back to List
        </x-ui.button>
    </div>

    <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6" data-unsaved-warning>
        @csrf
        @method('PUT')

        {{-- Personal Information --}}
        <x-ui.card title="Personal Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-ui.input 
                    label="First Name" 
                    name="first_name" 
                    id="first_name"
                    value="{{ old('first_name', $employee->first_name) }}"
                    required 
                    maxlength="20"
                    :error="$errors->first('first_name')"
                />

                <x-ui.input 
                    label="Last Name" 
                    name="last_name" 
                    id="last_name"
                    value="{{ old('last_name', $employee->last_name) }}"
                    required 
                    maxlength="20"
                    :error="$errors->first('last_name')"
                />

                <x-ui.input 
                    label="Email" 
                    name="email" 
                    id="email"
                    type="email"
                    value="{{ old('email', $employee->email) }}"
                    required
                    autocomplete="email"
                    :error="$errors->first('email')"
                />

                <x-ui.input 
                    label="Age" 
                    name="age" 
                    id="age"
                    type="number"
                    value="{{ old('age', $employee->age) }}"
                    min="21"
                    required
                    :error="$errors->first('age')"
                />

                <x-ui.input 
                    label="Phone" 
                    name="phone" 
                    id="phone"
                    value="{{ old('phone', $employee->phone) }}"
                    placeholder="08xxxxxxxxx"
                    data-type="phone"
                    maxlength="12"
                    :error="$errors->first('phone')"
                />

                <x-ui.textarea 
                    label="Address" 
                    name="address" 
                    id="address"
                    rows="3"
                    required 
                    maxlength="100"
                    :error="$errors->first('address')"
                    class="md:col-span-2"
                />
                <p class="text-xs text-gray-500 -mt-4 md:col-span-2">10-100 characters required</p>
            </div>
        </x-ui.card>

        {{-- Employment Information --}}
        <x-ui.card title="Employment Information">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-ui.input 
                    label="Employee ID" 
                    name="employee_id" 
                    id="employee_id"
                    value="{{ old('employee_id', $employee->employee_id) }}"
                    required
                    data-transform="uppercase"
                    :error="$errors->first('employee_id')"
                />

                <x-ui.input 
                    label="Hire Date" 
                    name="hire_date" 
                    id="hire_date"
                    type="date"
                    value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}"
                    required
                    :error="$errors->first('hire_date')"
                />

                <x-ui.input 
                    label="Position" 
                    name="position" 
                    id="position"
                    value="{{ old('position', $employee->position) }}"
                    :error="$errors->first('position')"
                />

                <x-ui.select 
                    label="Department" 
                    name="department_id" 
                    id="department_id"
                    value="{{ old('department_id', $employee->department_id) }}"
                    :error="$errors->first('department_id')"
                >
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </x-ui.select>

                <x-ui.select 
                    label="Manager" 
                    name="manager_id" 
                    id="manager_id"
                    value="{{ old('manager_id', $employee->manager_id) }}"
                    :error="$errors->first('manager_id')"
                >
                    <option value="">Select Manager</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" {{ old('manager_id', $employee->manager_id) == $manager->id ? 'selected' : '' }}>
                            {{ $manager->full_name }}
                        </option>
                    @endforeach
                </x-ui.select>

                <x-ui.input 
                    label="Salary" 
                    name="salary" 
                    id="salary"
                    type="number"
                    value="{{ old('salary', $employee->salary) }}"
                    step="0.01"
                    min="0"
                    data-type="currency"
                    :error="$errors->first('salary')"
                />

                <x-ui.select 
                    label="Status" 
                    name="status" 
                    id="status"
                    value="{{ old('status', $employee->status) }}"
                    required
                    :error="$errors->first('status')"
                >
                    <option value="active" {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="terminated" {{ old('status', $employee->status) === 'terminated' ? 'selected' : '' }}>Terminated</option>
                    <option value="on_leave" {{ old('status', $employee->status) === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                </x-ui.select>

                <div class="flex items-center pt-6">
                    <x-ui.checkbox 
                        label="Active Record" 
                        name="is_active" 
                        id="is_active"
                        :checked="old('is_active', $employee->is_active)"
                    />
                </div>
            </div>
        </x-ui.card>

        {{-- Notes --}}
        <x-ui.card title="Additional Notes">
            <x-ui.textarea 
                label="Notes" 
                name="notes" 
                id="notes"
                rows="4"
                value="{{ old('notes', $employee->notes) }}"
                :error="$errors->first('notes')"
            />
        </x-ui.card>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-4">
            <x-ui.button type="button" variant="secondary" href="{{ route('employees.index') }}">
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary" icon="
                <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                    <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M5 13l4 4L19 7/>
                </svg>
            ">
                Update Employee
            </x-ui.button>
        </div>
    </form>
</div>
@endsection
