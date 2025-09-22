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
                    <p class="text-lg"><span class="font-semibold">UID NO:</span> {{ $mobileUpdate->aadhaar_no ?? 'N/A' }}
                    </p>
                </div>

                <!-- Control Panel -->
                <div class="bg-gray-900 rounded-lg p-4 mb-6">
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('admin.mobileUpdate') }}"
                            class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            Back To Dashboard
                        </a>

                        <button id="increaseBtn"
                            class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            + Increase Brightness
                        </button>

                        <button id="decreaseBtn"
                            class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            - Decrease Brightness
                        </button>

                        <button id="zoomInBtn"
                            class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            + Zoom In
                        </button>

                        <button id="zoomOutBtn"
                            class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            - Zoom Out
                        </button>

                        <button id="resetBtn"
                            class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            Reset
                        </button>

                        <button id="resetPositions"
                            class="bg-yellow-600 hover:bg-yellow-700 px-4 py-2 rounded text-sm font-semibold transition-colors">
                            Reset Positions
                        </button>
                    </div>
                </div>
            </div>

            <!-- Zoom/Pan Controls (Hidden but functional) -->
            <div class="hidden">
                <span id="zoomValue">100%</span>
                <span id="brightnessValue">100%</span>
            </div>

            <!-- Fingerprints Display - All Images Draggable -->
            <div class="fingerprint-container" id="fingerprintContainer">
                @foreach ([1, 2, 3, 4, 5] as $i)
                    @php
                        $key = 'finger' . $i;
                        $data = $fingerData[$key] ?? null;
                    @endphp

                    <div class="fingerprint-wrapper draggable" data-index="{{ $i }}"
                        style="position: absolute; top: {{ ($i - 1) * 200 + 100 }}px; left: 50%; transform: translateX(-50%);">
                        @if ($data)
                            <div class="inline-block bg-black p-5 rounded-lg">
                                <img src="{{ $data }}" alt="Fingerprint {{ $i }}"
                                    class="finger-img mx-auto" draggable="false" />
                            </div>
                        @else
                            <div class="inline-block bg-gray-800 p-16 rounded-lg">
                                <svg class="w-96 h-96 mx-auto mb-4 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-400 text-lg">No Fingerprint Available</p>
                            </div>
                        @endif
                    </div>
                @endforeach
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

        /* Fingerprint container */
        .fingerprint-container {
            position: relative;
            min-height: 1200px;
            width: 100%;
        }

        /* Draggable fingerprint wrappers */
        .fingerprint-wrapper {
            cursor: move;
            user-select: none;
            z-index: 1;
            transition: transform 0.1s ease-out;
        }

        .fingerprint-wrapper.dragging {
            z-index: 999;
            opacity: 0.9;
            transition: none;
        }

        /* Match original PHP design sizing */
        .finger-img {
            filter: invert(1) grayscale(1) brightness(1.8) contrast(1);
            transition: filter 0.3s ease, transform 0.3s ease;
            width: 500px;
            height: auto;
            max-width: 100%;
            object-fit: contain;
            border-radius: 8px;
            transform: scaleX(-1);
            /* Mirror image like original */
            pointer-events: none;
            /* Prevent image drag interference */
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
            console.log('Fingerprint viewer loaded');

            // State variables - match original functionality
            let brightness = 1.8; // Start with higher brightness like original
            let scale = 1.0;

            // DOM elements
            const fingerprintImages = document.querySelectorAll('.finger-img');
            const brightnessValue = document.getElementById('brightnessValue');
            const zoomValue = document.getElementById('zoomValue');
            const draggableElements = document.querySelectorAll('.draggable');

            // Store original positions for reset (centered)
            const originalPositions = [];
            draggableElements.forEach((element, index) => {
                originalPositions.push({
                    top: index * 200 + 100,
                    left: '50%',
                    transform: 'translateX(-50%)'
                });
            });

            // Apply transformations to all images - match original filters
            function applyTransforms() {
                fingerprintImages.forEach(img => {
                    img.style.filter = `invert(1) grayscale(1) brightness(${brightness})`;
                    img.style.transform = `scaleX(-1) scale(${scale})`;
                });

                if (brightnessValue) brightnessValue.textContent = Math.round(brightness * 100) + '%';
                if (zoomValue) zoomValue.textContent = Math.round(scale * 100) + '%';
            }

            // Zoom In - incremental like original
            const zoomInBtn = document.getElementById('zoomInBtn');
            if (zoomInBtn) {
                zoomInBtn.addEventListener('click', function() {
                    scale = Math.min(scale + 0.1, 3);
                    applyTransforms();
                });
            }

            // Zoom Out - incremental like original
            const zoomOutBtn = document.getElementById('zoomOutBtn');
            if (zoomOutBtn) {
                zoomOutBtn.addEventListener('click', function() {
                    scale = Math.max(scale - 0.1, 0.3);
                    applyTransforms();
                });
            }

            // Increase Brightness
            const increaseBtn = document.getElementById('increaseBtn');
            if (increaseBtn) {
                increaseBtn.addEventListener('click', function() {
                    brightness = Math.min(brightness + 0.05, 4);
                    applyTransforms();
                });
            }

            // Decrease Brightness
            const decreaseBtn = document.getElementById('decreaseBtn');
            if (decreaseBtn) {
                decreaseBtn.addEventListener('click', function() {
                    brightness = Math.max(brightness - 0.05, 0.1);
                    applyTransforms();
                });
            }

            // Reset brightness and zoom
            const resetBtn = document.getElementById('resetBtn');
            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    brightness = 1.8; // Original default
                    scale = 1.0;
                    applyTransforms();
                });
            }

            // Reset positions
            const resetPositionsBtn = document.getElementById('resetPositions');
            if (resetPositionsBtn) {
                resetPositionsBtn.addEventListener('click', function() {
                    draggableElements.forEach((element, index) => {
                        element.style.top = originalPositions[index].top + 'px';
                        element.style.left = originalPositions[index].left;
                        element.style.transform = originalPositions[index].transform;
                    });
                });
            }

            // Make all fingerprint containers draggable
            draggableElements.forEach(element => {
                let isDragging = false;
                let currentX = 0;
                let currentY = 0;
                let initialX = 0;
                let initialY = 0;
                let xOffset = 0;
                let yOffset = 0;

                // Mouse events
                element.addEventListener('mousedown', dragStart);
                document.addEventListener('mousemove', drag);
                document.addEventListener('mouseup', dragEnd);

                // Touch events for mobile
                element.addEventListener('touchstart', dragStart);
                document.addEventListener('touchmove', drag);
                document.addEventListener('touchend', dragEnd);

                function dragStart(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const clientX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX;
                    const clientY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY;

                    initialX = clientX - xOffset;
                    initialY = clientY - yOffset;

                    if (e.target === element || element.contains(e.target)) {
                        isDragging = true;
                        element.classList.add('dragging');
                    }
                }

                function drag(e) {
                    if (isDragging) {
                        e.preventDefault();

                        const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX;
                        const clientY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY;

                        currentX = clientX - initialX;
                        currentY = clientY - initialY;

                        xOffset = currentX;
                        yOffset = currentY;

                        // Smooth dragging with requestAnimationFrame
                        requestAnimationFrame(() => {
                            setTranslate(currentX, currentY, element);
                        });
                    }
                }

                function dragEnd(e) {
                    if (isDragging) {
                        e.preventDefault();
                        e.stopPropagation();

                        initialX = currentX;
                        initialY = currentY;
                        isDragging = false;
                        element.classList.remove('dragging');
                    }
                }

                function setTranslate(xPos, yPos, el) {
                    el.style.transform = `translate(${xPos}px, ${yPos}px)`;
                }
            });

            // Initialize with default values
            applyTransforms();
        });
    </script>
@endpush
