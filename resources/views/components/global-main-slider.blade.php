@if($globalActiveMainSliders->count() > 0)
    <div class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($globalActiveMainSliders as $slider)
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-indigo-500">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $slider->title }}</h3>
                                
                                @if($slider->slider)
                                    <div class="mb-4">
                                        <h4 class="text-sm font-medium text-gray-700 mb-2">English</h4>
                                        <p class="text-gray-600 leading-relaxed">{{ $slider->slider }}</p>
                                    </div>
                                @endif
                                
                                @if($slider->hindi_slider)
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700 mb-2">हिंदी</h4>
                                        <p class="text-gray-600 leading-relaxed">{{ $slider->hindi_slider }}</p>
                                    </div>
                                @endif
                                
                                @if($slider->present_amount > 0)
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-gray-700">Service Price:</span>
                                            <span class="text-lg font-bold text-indigo-600">{{ $slider->formatted_present_amount }}</span>
                                        </div>
                                        @if($slider->hasAmountChanged())
                                            <div class="mt-1 text-xs text-gray-500">
                                                Previous: {{ $slider->formatted_old_amount }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
