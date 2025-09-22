@extends('layouts.main')

@section('title', 'Mobile Update Request Details')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Mobile Update Request Details
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">View complete details of the mobile update request</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.mobileUpdate') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <i class="fas fa-arrow-left -ml-0.5 mr-2"></i>
                        Back to List
                    </a>
                    @if (in_array(auth()->user()->role_id, [1, 6]))
                        <a href="{{ route('admin.mobileUpdate.status', $mobileUpdate->id) }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <i class="fas fa-pen -ml-0.5 mr-2"></i>
                            Update Status
                        </a>
                        {{-- <a href="{{ route('admin.mobileUpdate.finger', $mobileUpdate->id) }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 ml-2">
                            <i class="fas fa-fingerprint -ml-0.5 mr-2"></i>
                            View Fingers
                        </a> --}}
                        <a href="{{ route('admin.mobileUpdate.finger', $mobileUpdate->id) }}"
                            class="inline-flex items-center justify-center w-8 h-8 bg-purple-50 text-purple-600 hover:bg-purple-100 rounded-md">
                            <i class="fas fa-fingerprint"></i>
                        </a>
                        <a href="{{ route('admin.mobileUpdate.fingerall', $mobileUpdate->id) }}"
                            class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md">
                            <i class="fas fa-fingerprint"></i>
                        </a>
                    @endif
                    @if ($mobileUpdate->status == '0')
                        <a href="{{ route('admin.mobileUpdate.edit', $mobileUpdate->id) }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <i class="fas fa-edit -ml-0.5 mr-2"></i>
                            Edit
                        </a>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Request Information</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Complete details of the mobile update request</p>
                </div>

                <div class="px-4 py-5 sm:p-6">
                    <div class="space-y-6">
                        <!-- Additional Information Section -->
                        @if (
                            $mobileUpdate->reason ||
                                $mobileUpdate->eid ||
                                $mobileUpdate->invoice ||
                                $mobileUpdate->sr_no ||
                                $mobileUpdate->status_update_date)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="text-md font-semibold text-gray-800 mb-4">Additional Information</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @if ($mobileUpdate->reason)
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                                            <div
                                                class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border min-h-[80px]">
                                                {{ $mobileUpdate->reason }}
                                            </div>
                                        </div>
                                    @endif
                                    @if ($mobileUpdate->eid)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">EID</label>
                                            <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ $mobileUpdate->eid }}
                                            </div>
                                        </div>
                                    @endif
                                    @if ($mobileUpdate->invoice)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Invoice</label>
                                            <div class="mt-1">
                                                <input type="text" value="{{ $mobileUpdate->invoice }}"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm"
                                                    readonly>
                                                <p class="mt-1 text-xs text-blue-600 hover:text-blue-800 cursor-pointer">
                                                    <a href="{{ Storage::url($mobileUpdate->invoice) }}" target="_blank">
                                                        Click here to download
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($mobileUpdate->sr_no)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">SR Number</label>
                                            <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ $mobileUpdate->sr_no }}
                                            </div>
                                        </div>
                                    @endif
                                    @if ($mobileUpdate->status_update_date)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Update
                                                Date</label>
                                            <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ \Carbon\Carbon::parse($mobileUpdate->status_update_date)->format('M d, Y H:i:s') }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <!-- Personal Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Personal Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Parent Name</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->parent_name }}
                                    </div>
                                </div> --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->full_name }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->dob ? \Carbon\Carbon::parse($mobileUpdate->dob)->format('M d, Y') : 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Aadhaar Number</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->aadhaar_no }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Contact Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Number</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->mobile_no ?? 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->email ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Request Details Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Request Details</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ match ((int) $mobileUpdate->purpose_id) {1 => 'Mobile Number Update',2 => 'Email ID Update',3 => 'Both Email and Mobile Update',default => 'N/A'} }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                    <div class="mt-1">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            @if ($mobileUpdate->status == '0') bg-yellow-100 text-yellow-800
                                            @elseif($mobileUpdate->status == '1') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            @if ($mobileUpdate->status == '0')
                                                Pending
                                            @elseif($mobileUpdate->status == '1')
                                                Approved
                                            @else
                                                Rejected
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Applied By</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->appliedByUser->name ?? 'User ID: ' . $mobileUpdate->appliedby }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Created At</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->created_at->format('M d, Y H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Documents Section -->
                        {{-- <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Documents</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Proof of Identity (POI)</label>
                                    <div class="mt-1">
                                        @if ($mobileUpdate->poi)
                                            <div class="text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ $mobileUpdate->poi }}
                                            </div>
                                        @else
                                            <div class="text-sm text-gray-500 bg-gray-100 p-3 rounded border">
                                                Not provided
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Proof of Address (POA)</label>
                                    <div class="mt-1">
                                        @if ($mobileUpdate->poa)
                                            <div class="text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ $mobileUpdate->poa }}
                                            </div>
                                        @else
                                            <div class="text-sm text-gray-500 bg-gray-100 p-3 rounded border">
                                                Not provided
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Proof of Birth (POB)</label>
                                    <div class="mt-1">
                                        @if ($mobileUpdate->pob)
                                            <div class="text-sm text-gray-900 bg-white p-3 rounded border">
                                                {{ $mobileUpdate->pob }}
                                            </div>
                                        @else
                                            <div class="text-sm text-gray-500 bg-gray-100 p-3 rounded border">
                                                Not provided
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Fingerprint Information Section -->
                        {{-- <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Fingerprint Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Finger 1</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->finger1 ?? 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Finger 2</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->finger2 ?? 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Finger 3</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->finger3 ?? 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Finger 4</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->finger4 ?? 'N/A' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Finger 5</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->finger5 ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- System Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">System Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Request ID</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        #{{ $mobileUpdate->id }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Updated</label>
                                    <div class="mt-1 text-sm text-gray-900 bg-white p-3 rounded border">
                                        {{ $mobileUpdate->updated_at->format('M d, Y H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
