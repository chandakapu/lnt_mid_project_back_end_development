@extends('layouts.enterprise')

@section('title', 'Departments')
@section('breadcrumb', 'Departments')

@section('content')
<div class="animate-in space-y-6">
    
    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Departments</h1>
            <p class="text-gray-500 mt-1">Manage organizational units and structure</p>
        </div>
        <x-ui.button variant="primary" href="{{ route('departments.create') }}" icon="
            <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M12 4v16m8-8H4/>
            </svg>
        ">
            Add Department
        </x-ui.button>
    </div>

    {{-- Search --}}
    <x-ui.card>
        <form action="{{ route('departments.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <x-ui.input 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search departments..."
                class="flex-1"
                icon="<svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24><path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z/></svg>"
            />
            <div class="flex gap-2">
                <x-ui.button type="submit" variant="primary" icon="
                    <svg class=w-4 h-4 fill=none stroke=currentColor viewBox=0 0 24 24>
                        <path stroke-linecap=round stroke-linejoin=round stroke-width=2 d=M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z/>
                    </svg>
                ">
                    Search
                </x-ui.button>
                <x-ui.button type="button" variant="ghost" href="{{ route('departments.index') }}">
                    Clear
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Departments Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($departments as $department)
            <div class="card group hover:shadow-md transition-all duration-200">
                <div class="card-body">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-primary-200 transition-colors">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $department->name }}</h3>
                                <x-ui.badge variant="neutral" class="mt-1">{{ $department->code }}</x-ui.badge>
                            </div>
                        </div>
                        @if($department->is_active)
                            <x-ui.badge variant="success">Active</x-ui.badge>
                        @else
                            <x-ui.badge variant="neutral">Inactive</x-ui.badge>
                        @endif
                    </div>

                    @if($department->description)
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $department->description }}</p>
                    @endif

                    <div class="flex items-center justify-between py-3 border-t border-b border-gray-100 mb-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $department->location ?? 'No location' }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="font-semibold text-gray-900 ml-1">{{ $department->employees_count }}</span>
                            <span class="ml-1">employees</span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('departments.show', $department) }}"
                           class="flex-1 px-4 py-2 bg-primary-50 text-primary-600 rounded-lg text-sm font-medium hover:bg-primary-100 transition-colors text-center">
                            View
                        </a>
                        <a href="{{ route('departments.edit', $department) }}"
                           class="flex-1 px-4 py-2 bg-success-50 text-success-600 rounded-lg text-sm font-medium hover:bg-success-100 transition-colors text-center">
                            Edit
                        </a>
                        <form action="{{ route('departments.destroy', $department) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this department?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-danger-50 text-danger-600 rounded-lg text-sm font-medium hover:bg-danger-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="empty-state bg-white rounded-xl border border-gray-200 py-16">
                    <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <p class="empty-state-title">No departments found</p>
                    <p class="empty-state-description">Create your first department to organize your workforce</p>
                    <x-ui.button variant="primary" href="{{ route('departments.create') }}">
                        Create Department
                    </x-ui.button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($departments->hasPages())
        <x-ui.card>
            {{ $departments->links('components.ui.pagination') }}
        </x-ui.card>
    @endif
</div>
@endsection
