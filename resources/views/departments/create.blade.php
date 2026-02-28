@extends('layouts.enterprise')

@section('title', 'Add Department')
@section('breadcrumb', 'Departments / Add Department')

@section('content')
<div class="animate-in max-w-3xl">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add Department</h1>
            <p class="text-gray-500 mt-1">Create a new organizational unit</p>
        </div>
        <x-ui.button variant="secondary" href="{{ route('departments.index') }}">
            Back to List
        </x-ui.button>
    </div>

    <form action="{{ route('departments.store') }}" method="POST" class="space-y-6" data-unsaved-warning>
        @csrf

        <x-ui.card title="Department Information">
            <div class="space-y-6">
                <x-ui.input 
                    label="Department Name" 
                    name="name" 
                    id="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="e.g., Engineering"
                    :error="$errors->first('name')"
                />

                <x-ui.input 
                    label="Department Code" 
                    name="code" 
                    id="code"
                    value="{{ old('code') }}"
                    required
                    placeholder="e.g., ENG, HR, FIN"
                    data-transform="uppercase"
                    :error="$errors->first('code')"
                />

                <x-ui.textarea 
                    label="Description" 
                    name="description" 
                    id="description"
                    rows="4"
                    value="{{ old('description') }}"
                    placeholder="Brief description of the department's role and responsibilities..."
                    :error="$errors->first('description')"
                />

                <x-ui.input 
                    label="Location" 
                    name="location" 
                    id="location"
                    value="{{ old('location') }}"
                    placeholder="e.g., Building A, Floor 2"
                    :error="$errors->first('location')"
                />

                <div class="pt-4 border-t border-gray-100">
                    <x-ui.checkbox 
                        label="Active Department" 
                        name="is_active" 
                        id="is_active"
                        :checked="old('is_active', true)"
                    />
                </div>
            </div>
        </x-ui.card>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-4">
            <x-ui.button type="button" variant="secondary" href="{{ route('departments.index') }}">
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary" icon="
                <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                    <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M5 13l4 4L19 7/>
                </svg>
            ">
                Save Department
            </x-ui.button>
        </div>
    </form>
</div>
@endsection
