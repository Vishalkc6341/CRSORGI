@if($globalActiveAlerts->count() > 0)
    <div class="fixed top-0 left-0 right-0 z-50 bg-red-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center">
                    <svg class="h-6 w-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div class="flex-1">
                        @foreach($globalActiveAlerts as $alert)
                            <div class="mb-2 last:mb-0">
                                <h3 class="text-lg font-semibold">{{ $alert->title }}</h3>
                                @if($alert->alert)
                                    <p class="text-sm opacity-90">{{ $alert->alert }}</p>
                                @endif
                                @if($alert->hindi_alert)
                                    <p class="text-sm opacity-90 mt-1">{{ $alert->hindi_alert }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <button onclick="closeGlobalAlert()" class="ml-4 text-white hover:text-gray-200 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-full p-1">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <script>
        function closeGlobalAlert() {
            const alert = document.querySelector('.fixed.top-0.left-0.right-0.z-50.bg-red-600');
            if (alert) {
                alert.style.display = 'none';
            }
        }
        
        // Auto-hide alert after 10 seconds
        setTimeout(function() {
            closeGlobalAlert();
        }, 10000);
    </script>
@endif
