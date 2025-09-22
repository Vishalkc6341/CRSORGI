@if($globalActiveHeaderSliders->count() > 0)
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                @foreach($globalActiveHeaderSliders as $slider)
                    <div class="mb-4 last:mb-0">
                        <h2 class="text-2xl md:text-3xl font-bold mb-2">{{ $slider->title }}</h2>
                        @if($slider->header_slider)
                            <p class="text-lg md:text-xl opacity-90 max-w-4xl mx-auto">{{ $slider->header_slider }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
