@props(['type' => 'success', 'message'])

<div 
    id="toast-{{ $type }}"
    class="fixed bottom-5 right-5 z-[100] max-w-sm w-full bg-white border shadow-2xl rounded-xl overflow-hidden pointer-events-auto transition-all duration-500 ease-in-out transform translate-y-0 opacity-100"
    role="alert"
>
    <div class="p-4 flex items-center">
        @if($type === 'success')
            <div class="flex-shrink-0 bg-green-100 p-2 rounded-full">
                <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
        @else
            <div class="flex-shrink-0 bg-red-100 p-2 rounded-full">
                <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
        @endif
        
        <div class="ml-4 flex-1">
            <p class="text-sm font-medium text-gray-900">{{ $message }}</p>
        </div>

        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-500 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    
    {{-- Progress Bar --}}
    <div class="h-1 bg-gray-100 w-full">
        <div class="h-full {{ $type === 'success' ? 'bg-green-500' : 'bg-red-500' }} transition-all duration-[5000ms] ease-linear w-full" id="toast-progress-{{ $type }}"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toast = document.getElementById('toast-{{ $type }}');
        const progress = document.getElementById('toast-progress-{{ $type }}');
        
        if (toast && progress) {
            // Start progress bar animation
            setTimeout(() => {
                progress.style.width = '0%';
            }, 10);

            // Remove toast after 5 seconds
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 5000);
        }
    });
</script>
