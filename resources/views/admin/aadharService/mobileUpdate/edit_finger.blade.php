@extends('layouts.main')
@section('title', 'Finger Prints')
@section('content')
<div class="min-h-screen bg-black text-white">
  <div class="max-w-6xl mx-auto px-4 py-6">
    
    <!-- Header Section -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-white mb-6">{{ $mobileUpdate->full_name ?? 'User' }}'s Finger Prints</h1>
      
      <div class="space-y-2 text-white mb-6">
        <p class="text-lg"><span class="font-semibold">Name:</span> {{ $mobileUpdate->full_name ?? 'N/A' }}</p>
        <p class="text-lg"><span class="font-semibold">DOB:</span> {{ $mobileUpdate->dob ?? 'N/A' }}</p>
        <p class="text-lg"><span class="font-semibold">Mob:</span> {{ $mobileUpdate->mobile_no ?? 'N/A' }}</p>
        <p class="text-lg"><span class="font-semibold">UID NO:</span> {{ $mobileUpdate->aadhaar_no ?? 'N/A' }}</p>
      </div>
      
      <!-- Control Panel -->
      <div class="bg-gray-900 rounded-lg p-4 mb-6">
        <div class="flex flex-wrap items-center gap-4">
          <a href="{{ route('admin.mobileUpdate') }}" 
             class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            Back To Dashboard
          </a>
          
          <button id="brightUpBtn" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            + Increase Brightness
          </button>
          
          <button id="brightDownBtn" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            - Decrease Brightness  
          </button>
          
          <button id="zoomInBtn" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            + Zoom In
          </button>
          
          <button id="zoomOutBtn" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            - Zoom Out
          </button>
          
          <button id="resetZoomBtn" class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            Reset
          </button>
          
          <button id="resetPositions" class="bg-yellow-600 hover:bg-yellow-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
            Reset Positions
          </button>
        </div>
      </div>
    </div>

    <!-- Main Viewer Container -->
    <div class="bg-black rounded-lg overflow-hidden">
      <!-- Image Carousel Container -->
      <div class="relative bg-black min-h-[600px] flex items-center justify-center">
        <!-- Navigation Buttons -->
        <button id="prevBtn" 
                class="absolute left-4 top-1/2 transform -translate-y-1/2 z-10 bg-gray-800/80 hover:bg-gray-700 text-white rounded-full p-3 transition-colors">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>
        
        <button id="nextBtn" 
                class="absolute right-4 top-1/2 transform -translate-y-1/2 z-10 bg-gray-800/80 hover:bg-gray-700 text-white rounded-full p-3 transition-colors">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </button>

        <!-- Image Display Area -->
        <div id="imageContainer" class="relative overflow-hidden cursor-move select-none" style="width: 90%; height: 550px;">
          @foreach([1,2,3,4,5] as $i)
            @php
              $key = 'finger' . $i;
              $data = $fingerData[$key] ?? null;
            @endphp
            <div class="image-slide absolute inset-0 flex items-center justify-center {{ $i === 1 ? 'active' : '' }}" 
                 data-slide="{{ $i }}">
              @if($data)
                <img src="{{ $data }}" 
                     alt="Finger {{ $i }}" 
                     class="finger-img max-w-full max-h-full object-contain"
                     draggable="false" />
              @else
                <div class="text-gray-400 text-center">
                  <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <p>No Fingerprint {{ $i }} Available</p>
                </div>
              @endif
            </div>
          @endforeach
        </div>

        <!-- Image Counter -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-gray-800/80 text-white px-4 py-2 rounded-full text-sm">
          <span id="currentSlide">1</span> / 5
        </div>
      </div>

      <!-- Thumbnail Navigation -->
      <div class="bg-gray-900 p-4">
        <div class="flex justify-center gap-2">
          @foreach([1,2,3,4,5] as $i)
            @php
              $key = 'finger' . $i;
              $data = $fingerData[$key] ?? null;
            @endphp
            <button class="thumbnail-btn w-16 h-16 rounded-lg overflow-hidden border-2 {{ $i === 1 ? 'border-blue-500' : 'border-gray-600' }} hover:border-blue-400 transition-colors" 
                    data-slide="{{ $i }}">
              @if($data)
                <img src="{{ $data }}" alt="Thumb {{ $i }}" class="w-full h-full object-cover invert grayscale">
              @else
                <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                  <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                </div>
              @endif
            </button>
          @endforeach
        </div>
      </div>
    </div>

    
  </div>
</div>

<!-- Custom CSS -->
<style>
body {
  background-color: #000000;
}

.slider {
  -webkit-appearance: none;
  appearance: none;
  background: #4a5568;
  outline: none;
  border-radius: 6px;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  background: #6366f1;
  cursor: pointer;
  border-radius: 50%;
}

.slider::-moz-range-thumb {
  width: 20px;
  height: 20px;
  background: #6366f1;
  cursor: pointer;
  border-radius: 50%;
  border: none;
}

.image-slide {
  opacity: 0;
  transition: opacity 0.3s ease-in-out;
  pointer-events: none;
}

.image-slide.active {
  opacity: 1;
  pointer-events: all;
}

.finger-img {
  filter: invert(1) grayscale(1) brightness(1.8) contrast(1);
  transform: scaleX(-1) scale(1);
  transition: transform 0.1s ease, filter 0.1s ease;
}

/* Responsive adjustments - maintain aspect ratio */
@media (max-width: 640px) {
  .finger-img {
    width: 90px;
    height: 80px;
  }
}

@media (min-width: 641px) and (max-width: 1024px) {
  .finger-img {
    width: 150px;
  }
}

@media (min-width: 1025px) {
  .finger-img {
    width: 150px;
  }
}

/* Pan/Zoom container */
.panzoom {
  overflow: hidden;
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('Fingerprint viewer script loaded');
  
  // State variables
  let currentSlide = 1;
  let scale = 1.0;
  let brightness = 1.8;
  let contrast = 1.0;
  let panX = 0;
  let panY = 0;
  let isDragging = false;
  let lastX = 0;
  let lastY = 0;

  // DOM elements - with error checking
  const imageContainer = document.getElementById('imageContainer');
  const slides = document.querySelectorAll('.image-slide');
  const thumbnails = document.querySelectorAll('.thumbnail-btn');
  const currentSlideSpan = document.getElementById('currentSlide');
  
  // Progress elements
  const zoomValue = document.getElementById('zoomValue');
  const brightnessValue = document.getElementById('brightnessValue');

  console.log('Found elements:', {
    imageContainer: !!imageContainer,
    slides: slides.length,
    thumbnails: thumbnails.length
  });

  // Apply current transformations to active image
  function applyTransforms() {
    console.log('Applying transforms:', { scale, brightness, contrast, panX, panY });
    
    const activeSlide = document.querySelector('.image-slide.active');
    const img = activeSlide ? activeSlide.querySelector('.finger-img') : null;
    
    if (img) {
      img.style.transform = `scaleX(-1) scale(${scale}) translate(${panX / scale}px, ${panY / scale}px)`;
      img.style.filter = `invert(1) grayscale(1) brightness(${brightness}) contrast(${contrast})`;
      img.style.transition = 'transform 0.1s ease, filter 0.1s ease';
    }
    
    // Update progress indicators
    if (zoomValue && brightnessValue) {
      zoomValue.textContent = Math.round(scale * 100) + '%';
      brightnessValue.textContent = Math.round(brightness * 100) + '%';
    }
  }

  // Show specific slide
  function showSlide(slideNumber) {
    console.log('Showing slide:', slideNumber);
    
    slides.forEach((slide, index) => {
      slide.classList.remove('active');
      if (index + 1 === slideNumber) {
        slide.classList.add('active');
      }
    });
    
    thumbnails.forEach((thumb, index) => {
      thumb.classList.remove('border-blue-500');
      thumb.classList.add('border-gray-600');
      if (index + 1 === slideNumber) {
        thumb.classList.remove('border-gray-600');
        thumb.classList.add('border-blue-500');
      }
    });
    
    currentSlide = slideNumber;
    if (currentSlideSpan) {
      currentSlideSpan.textContent = slideNumber;
    }
    
    // Reset pan when changing slides but keep other settings
    panX = 0;
    panY = 0;
    
    applyTransforms();
  }

  // Navigation functions
  function nextSlide() {
    showSlide(currentSlide < 5 ? currentSlide + 1 : 1);
  }

  function prevSlide() {
    showSlide(currentSlide > 1 ? currentSlide - 1 : 5);
  }

  // Control button event listeners
  const zoomInBtn = document.getElementById('zoomInBtn');
  if (zoomInBtn) {
    zoomInBtn.addEventListener('click', function() {
      console.log('Zoom in clicked');
      scale = Math.min(scale + 0.2, 5);
      applyTransforms();
    });
  }

  const zoomOutBtn = document.getElementById('zoomOutBtn');
  if (zoomOutBtn) {
    zoomOutBtn.addEventListener('click', function() {
      console.log('Zoom out clicked');
      scale = Math.max(scale - 0.2, 0.2);
      applyTransforms();
    });
  }

  const resetZoomBtn = document.getElementById('resetZoomBtn');
  if (resetZoomBtn) {
    resetZoomBtn.addEventListener('click', function() {
      console.log('Reset clicked');
      scale = 1.0;
      brightness = 1.8;
      contrast = 1.0;
      panX = 0;
      panY = 0;
      applyTransforms();
    });
  }

  const brightUpBtn = document.getElementById('brightUpBtn');
  if (brightUpBtn) {
    brightUpBtn.addEventListener('click', function() {
      console.log('Brightness up clicked');
      brightness = Math.min(brightness + 0.1, 3);
      applyTransforms();
    });
  }

  const brightDownBtn = document.getElementById('brightDownBtn');
  if (brightDownBtn) {
    brightDownBtn.addEventListener('click', function() {
      console.log('Brightness down clicked');
      brightness = Math.max(brightness - 0.1, 0.1);
      applyTransforms();
    });
  }

  // Navigation buttons
  const nextBtn = document.getElementById('nextBtn');
  if (nextBtn) {
    nextBtn.addEventListener('click', nextSlide);
  }

  const prevBtn = document.getElementById('prevBtn');
  if (prevBtn) {
    prevBtn.addEventListener('click', prevSlide);
  }

  // Thumbnail navigation
  thumbnails.forEach((thumb, index) => {
    thumb.addEventListener('click', function() {
      showSlide(index + 1);
    });
  });

  // Keyboard navigation
  document.addEventListener('keydown', function(e) {
    switch(e.key) {
      case 'ArrowRight':
        e.preventDefault();
        nextSlide();
        break;
      case 'ArrowLeft':
        e.preventDefault();
        prevSlide();
        break;
      case '=':
      case '+':
        e.preventDefault();
        scale = Math.min(scale + 0.2, 5);
        applyTransforms();
        break;
      case '-':
        e.preventDefault();
        scale = Math.max(scale - 0.2, 0.2);
        applyTransforms();
        break;
      case '0':
        e.preventDefault();
        scale = 1.0;
        brightness = 1.8;
        contrast = 1.0;
        panX = 0;
        panY = 0;
        applyTransforms();
        break;
    }
  });

  // Mouse wheel zoom
  if (imageContainer) {
    imageContainer.addEventListener('wheel', function(e) {
      e.preventDefault();
      const delta = e.deltaY > 0 ? -0.1 : 0.1;
      scale = Math.max(0.2, Math.min(5, scale + delta));
      applyTransforms();
    });

    // Pan functionality
    imageContainer.addEventListener('mousedown', function(e) {
      if (scale > 1) {
        isDragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        imageContainer.style.cursor = 'grabbing';
        e.preventDefault();
      }
    });
  }

  document.addEventListener('mousemove', function(e) {
    if (isDragging && scale > 1) {
      const deltaX = e.clientX - lastX;
      const deltaY = e.clientY - lastY;
      panX += deltaX;
      panY += deltaY;
      lastX = e.clientX;
      lastY = e.clientY;
      applyTransforms();
    }
  });

  document.addEventListener('mouseup', function() {
    isDragging = false;
    if (imageContainer) {
      imageContainer.style.cursor = scale > 1 ? 'move' : 'default';
    }
  });

  // Touch support for mobile
  let lastTouchX = 0;
  let lastTouchY = 0;

  if (imageContainer) {
    imageContainer.addEventListener('touchstart', function(e) {
      if (scale > 1 && e.touches.length === 1) {
        isDragging = true;
        lastTouchX = e.touches[0].clientX;
        lastTouchY = e.touches[0].clientY;
      }
    });

    imageContainer.addEventListener('touchmove', function(e) {
      if (isDragging && scale > 1 && e.touches.length === 1) {
        e.preventDefault();
        const deltaX = e.touches[0].clientX - lastTouchX;
        const deltaY = e.touches[0].clientY - lastTouchY;
        panX += deltaX;
        panY += deltaY;
        lastTouchX = e.touches[0].clientX;
        lastTouchY = e.touches[0].clientY;
        applyTransforms();
      }
    });

    imageContainer.addEventListener('touchend', function() {
      isDragging = false;
    });
  }

  // Initialize
  console.log('Initializing...');
  applyTransforms();
  showSlide(1);
  
  // Test buttons
  setTimeout(function() {
    console.log('Testing button clicks after 1 second...');
    const testBtn = document.getElementById('zoomInBtn');
    if (testBtn) {
      console.log('Zoom in button found and ready');
    } else {
      console.error('Zoom in button not found!');
    }
  }, 1000);
});
</script>
@endpush