@props([
    'id' => 'confirm-modal',
    'title' => 'Confirm Action',
    'message' => 'Are you sure you want to perform this action?',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
    'confirmButtonClass' => 'btn-danger',
    'icon' => 'warning',
    'onConfirm' => null,
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
         onclick="closeModal('{{ $id }}')"></div>

    {{-- Modal Panel --}}
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all scale-100"
             onclick="event.stopPropagation()">
            
            {{-- Header --}}
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    @if($icon === 'warning')
                        <div class="w-12 h-12 rounded-full bg-danger-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    @elseif($icon === 'info')
                        <div class="w-12 h-12 rounded-full bg-info-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-info-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    @elseif($icon === 'success')
                        <div class="w-12 h-12 rounded-full bg-success-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                        @if($message)
                            <p class="text-sm text-gray-500 mt-0.5">{{ $message }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <div class="flex items-center justify-end gap-3">
                    <button type="button"
                            onclick="closeModal('{{ $id }}')"
                            class="btn btn-secondary">
                        {{ $cancelText }}
                    </button>
                    <button type="button"
                            id="{{ $id }}-confirm"
                            class="btn {{ $confirmButtonClass }}">
                        {{ $confirmText }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Focus the confirm button for accessibility
        const confirmBtn = document.getElementById(modalId + '-confirm');
        if (confirmBtn) {
            confirmBtn.focus();
        }
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('[id$="-modal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                closeModal(modal.id);
            }
        });
    }
});
</script>
@endpush
