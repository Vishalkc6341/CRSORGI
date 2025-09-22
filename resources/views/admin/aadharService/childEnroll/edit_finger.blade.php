@extends('layouts.main')

@section('title', 'Child Enrollment - Fingerprints')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Child Enrollment Fingerprints
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">View individual fingerprint images for child enrollment request #{{ $childEnrollment->id }}</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.childEnroll.show', $childEnrollment->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd" />
                        </svg>
                        Back to Details
                    </a>
                </div>
            </div>

            <!-- Request Information -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Request Information</h3>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Child Name</label>
                            <p class="text-base text-gray-900">{{ $childEnrollment->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Guardian</label>
                            <p class="text-base text-gray-900">{{ $childEnrollment->guardian_name }} ({{ $childEnrollment->guardian }})</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($childEnrollment->status == '0') bg-yellow-100 text-yellow-800
                                @elseif($childEnrollment->status == '1') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                @if($childEnrollment->status == '0') Pending
                                @elseif($childEnrollment->status == '1') Approved
                                @else Rejected
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fingerprint Images -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Guardian Fingerprints</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Individual fingerprint images for verification</p>
                </div>
                
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @for($i = 1; $i <= 5; $i++)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="text-center">
                                    <h4 class="text-lg font-medium text-gray-900 mb-4">Finger {{ $i }}</h4>
                                    
                                    @if(isset($fingerData['photo' . $i]) && $fingerData['photo' . $i])
                                        <div class="mb-4">
                                            <img src="data:image/png;base64,{{ base64_encode($fingerData['photo' . $i]) }}" 
                                                 alt="Finger {{ $i }}" 
                                                 class="w-full h-48 object-contain rounded-lg border shadow-sm mx-auto">
                                        </div>
                                        <div class="text-sm text-green-600 font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Captured
                                        </div>
                                    @else
                                        <div class="mb-4">
                                            <div class="w-full h-48 bg-gray-200 rounded-lg border flex items-center justify-center">
                                                <div class="text-center">
                                                    <i class="fas fa-fingerprint text-4xl text-gray-400 mb-2"></i>
                                                    <p class="text-gray-500 text-sm">No Data Available</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Not Captured
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endfor
                    </div>

                    <!-- Summary -->
                    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Fingerprint Summary</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    @php
                                        $capturedCount = 0;
                                        for($i = 1; $i <= 5; $i++) {
                                            if(isset($fingerData['photo' . $i]) && $fingerData['photo' . $i]) {
                                                $capturedCount++;
                                            }
                                        }
                                    @endphp
                                    <p>Captured: {{ $capturedCount }}/5 fingerprints</p>
                                    @if($capturedCount == 5)
                                        <p class="text-green-700 font-medium">✓ All fingerprints are captured and ready for verification.</p>
                                    @else
                                        <p class="text-yellow-700 font-medium">⚠ Some fingerprints are missing. Please ensure all 5 fingerprints are captured.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 flex items-center justify-between">
                        <a href="{{ route('admin.childEnroll.show', $childEnrollment->id) }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Details
                        </a>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.childEnroll.fingerall', $childEnrollment->id) }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-th-large mr-2"></i>
                                View All Together
                            </a>
                            
                            @if($childEnrollment->status == '0')
                                <a href="{{ route('admin.childEnroll.edit', $childEnrollment->id) }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit Request
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
