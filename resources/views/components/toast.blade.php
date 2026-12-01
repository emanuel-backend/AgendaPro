@php
    $toastStyles = [
        'success' => ['color' => 'bg-green-600', 'icon' => '✅'],
        'update' => ['color' => 'bg-yellow-500', 'icon' => '✏️'],
        'delete' => ['color' => 'bg-red-600', 'icon' => '🗑️'],
        'error' => ['color' => 'bg-red-600', 'icon' => '⚠️'],
    ];
    $toastType = null;
    foreach (array_keys($toastStyles) as $key) {
        if (session()->has($key)) {
            $toastType = $key;
            break;
        }
    }

    $message = $toastType ? session($toastType) : null;
@endphp

@if ($toastType !== null && $message)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-cloak
        x-transition:enter="transform ease-out duration-300 transition"
        x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="status"
        aria-live="polite"
        class="fixed left-5 right-5 top-5 z-50 overflow-hidden rounded-2xl shadow-2xl ring-1 ring-black ring-opacity-5 sm:left-auto sm:w-full sm:max-w-sm {{ $toastStyles[$toastType]['color'] }}"
    >
        <div class="p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0 text-2xl" aria-hidden="true">{{ $toastStyles[$toastType]['icon'] }}</div>
                <div class="ml-3 w-0 flex-1 pt-0.5">
                    <p class="text-sm font-bold text-white">{{ $message }}</p>
                </div>
                <div class="ml-4 flex flex-shrink-0">
                    <button
                        type="button"
                        @click="show = false"
                        aria-label="Fechar notificação"
                        class="inline-flex rounded-md text-white hover:text-gray-200 focus:outline-none focus:ring-2 focus:ring-white"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="toast-progress h-1 bg-white bg-opacity-40"></div>
    </div>
@endif
