@props([
    'count' => null,
    'totalPages' => null,
    'currentPage' => 1,
    'onPageChange' => null,
    'class' => '',
])

@if($count ?? $totalPages > 1)
    <nav class="flex items-center justify-between border-t border-gray-200 px-4 py-3" {{ $attributes }}>
        <div class="flex flex-1 items-center justify-between">
            <div>
                @if($count)
                    <p class="text-sm text-gray-600">
                        Showing <span class="font-medium">{{ (($currentPage - 1) * 10) + 1 }}</span> to 
                        <span class="font-medium">{{ min($currentPage * 10, $count) }}</span> of 
                        <span class="font-medium">{{ $count }}</span> results
                    </p>
                @endif
            </div>
            
            <div>
                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                    {{-- Previous Button --}}
                    @if($currentPage > 1)
                        <a href="{{ $onPageChange ? $onPageChange($currentPage - 1) : '#' }}"
                           class="relative inline-flex items-center rounded-l-md px-3 py-2 text-sm font-semibold text-gray-600 bg-white ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Previous</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span class="relative inline-flex items-center rounded-l-md px-3 py-2 text-sm font-semibold text-gray-300 bg-white ring-1 ring-inset ring-gray-300 cursor-not-allowed">
                            <span class="sr-only">Previous</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    @endif

                    {{-- Page Numbers --}}
                    @for($i = 1; $i <= ($totalPages ?? 1); $i++)
                        @if($i === $currentPage)
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-primary-600 ring-1 ring-inset ring-primary-600">
                                {{ $i }}
                            </span>
                        @elseif($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 2)
                            <a href="{{ $onPageChange ? $onPageChange($i) : '#' }}"
                               class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-600 bg-white ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                {{ $i }}
                            </a>
                        @elseif(abs($i - $currentPage) === 3)
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-600 bg-white ring-1 ring-inset ring-gray-300">
                                ...
                            </span>
                        @endif
                    @endfor

                    {{-- Next Button --}}
                    @if($currentPage < ($totalPages ?? 1))
                        <a href="{{ $onPageChange ? $onPageChange($currentPage + 1) : '#' }}"
                           class="relative inline-flex items-center rounded-r-md px-3 py-2 text-sm font-semibold text-gray-600 bg-white ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span class="relative inline-flex items-center rounded-r-md px-3 py-2 text-sm font-semibold text-gray-300 bg-white ring-1 ring-inset ring-gray-300 cursor-not-allowed">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    @endif
                </nav>
            </div>
        </div>
    </nav>
@endif
