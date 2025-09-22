@extends('layouts.main')

@section('title', 'Child Enrollment Details')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Child Enrollment Details
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">View child enrollment request information</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.childEnroll') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <i class="fas fa-list mr-2"></i>
                        Back to List
                    </a>
                    <a href="{{ route('admin.childEnroll.edit', $childEnrollment->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                    <a href="{{ route('admin.childEnroll.finger', $childEnrollment->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-fingerprint mr-2"></i>
                        View Finger (Single)
                    </a>
                    <a href="{{ route('admin.childEnroll.fingerall', $childEnrollment->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                        <i class="fas fa-fingerprint mr-2"></i>
                        View Finger (All)
                    </a>
                    
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Request #{{ $childEnrollment->id }}</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Child enrollment request details</p>
                </div>
                
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Child Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-child mr-2 text-indigo-600"></i>
                                Child Information
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Child Name</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->full_name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Name in Local Language</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->full_name_in_local }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Gender</label>
                                    <p class="text-base text-gray-900">{{  $childEnrollment->gender }}</p>
                                </div>  
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Date of Birth</label>
                                    <p class="text-base text-gray-900">
                                        {{ $childEnrollment->dob ? \Carbon\Carbon::parse($childEnrollment->dob)->format('d/m/Y') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Guardian Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-user-shield mr-2 text-indigo-600"></i>
                                Guardian Information
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Guardian Type</label>
                                    <p class="text-base text-gray-900">{{ match((int) $childEnrollment->parent_type_id) {1 => 'Father', 2 => 'Mother', 3 => 'Guardian', default => 'N/A' } }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Guardian Name</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->parent_name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Aadhaar Number</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->aadhaar_no }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Address</label>
                                    <p class="text-base text-gray-900 whitespace-pre-line">{{ $childEnrollment->address }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-phone mr-2 text-indigo-600"></i>
                                Contact Information
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Mobile Number</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->mobile_no }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Email</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Purpose</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->purpose_display_name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-info-circle mr-2 text-indigo-600"></i>
                                Status Information
                            </h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Status</label>
                                    <div class="mt-1">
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
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Applied By</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->appliedByUser->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Applied Date</label>
                                    <p class="text-base text-gray-900">{{ $childEnrollment->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                @if($childEnrollment->status_update_date)
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Last Updated</label>
                                    <p class="text-base text-gray-900">{{ \Carbon\Carbon::parse($childEnrollment->status_update_date)->format('M d, Y H:i') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-file-upload mr-2 text-indigo-600"></i>
                            Documents
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Child Photo</label>
                                @if($childEnrollment->photo)
                                    <div class="mt-2 space-y-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'photo']) }}" 
                                               target="_blank"
                                               class="inline-flex items-center px-3 py-1 text-xs rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">
                                                View Photo
                                            </a>
                                            <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'photo']) }}?download=1"
                                               class="inline-flex items-center px-3 py-1 text-xs rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">
                                                Download Photo
                                            </a>
                                        </div>
                                        <img src="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'photo']) }}" 
                                             alt="Child Photo" 
                                             class="w-32 h-32 object-cover rounded-lg border shadow-sm">
                                        <p class="text-xs text-gray-500">{{ basename($childEnrollment->photo) }}</p>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No photo uploaded</p>
                                @endif
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Birth Certificate</label>
                                @if($childEnrollment->pob)
                                    <div class="mt-2 space-y-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'pob']) }}" 
                                               target="_blank" 
                                               class="inline-flex items-center px-3 py-1 text-xs rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">
                                                View PDF
                                            </a>
                                            <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'pob']) }}?download=1" 
                                               class="inline-flex items-center px-3 py-1 text-xs rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">
                                                Download PDF
                                            </a>
                                            
                                        </div>
                                        <div>
                                            <iframe
                                                src="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'pob']) }}"
                                                width="420" height="420" class="rounded border shadow-sm"></iframe>
                                        </div>
                                        <p class="text-xs text-gray-500">{{ basename($childEnrollment->pob) }}</p>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No document uploaded</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Fingerprints Section -->
                    

                    <!-- Action Buttons -->
                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.childEnroll') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to List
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
@endsection
