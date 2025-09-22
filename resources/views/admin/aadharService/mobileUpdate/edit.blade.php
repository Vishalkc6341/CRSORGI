@extends('layouts.main')

@section('title', 'Edit Mobile Update Request')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-3xl font-bold leading-7 text-gray-900 sm:truncate sm:text-4xl sm:tracking-tight">
                        Edit Mobile Update Request
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">Update the mobile update request details</p>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ route('admin.mobileUpdate') }}"
                        class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Back to List
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.236 4.53L7.53 9.53a.75.75 0 00-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Edit Mobile Update Request</h3>
                    <p class="mt-1 text-sm text-gray-500">Update the details below for request #{{ $request->id }}</p>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('admin.mobileUpdate.update', $request->id) }}" enctype="multipart/form-data" class="space-y-6" autocomplete="off">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Basic Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                {{-- <div>
                                    <label for="parent" class="block text-sm font-medium text-gray-700 mb-2">Parent/Guardian</label>
                                    <input type="text" id="parent" name="parent_name" value="{{ old('parent_name', $request->parent_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 uppercase" required />
                                </div> --}}
                                <div>
                                    <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied By</label>
                                    <input type="text" id="appliedby_display" value="{{ $request->appliedByUser->name ?? 'N/A' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100" disabled>
                                </div>
                                <div>
                                    <label for="aadhaar-no" class="block text-sm font-medium text-gray-700 mb-2">Aadhaar Number</label>
                                    <input oninput="validateAndFormatAadhar(this)" id="aadhaar-no" name="aadhaar_no" value="{{ old('aadhaar_no', $request->aadhaar_no) }}"
                                        type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required />
                                </div>
                                <div>
                                    <label for="fullname" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input oninput="this.value = this.value.replace(/[0-9]/g, '')" type="text"
                                        placeholder="Enter full name" id="fullname" name="full_name" value="{{ old('full_name', $request->full_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 uppercase" required />
                                </div>
                                <div>
                                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                    @php
                                        $dobValue = old('dob');
                                        if (!$dobValue && $request->dob) {
                                            try {
                                                $dobValue = \Carbon\Carbon::parse($request->dob)->format('d/m/Y');
                                            } catch (\Exception $e) {
                                                $dobValue = $request->dob;
                                            }
                                        }
                                    @endphp
                                    <input type="text" id="birthdate" name="dob" value="{{ $dobValue }}" placeholder="dd/mm/yyyy"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Contact Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label for="purpose_id" class="block text-sm font-medium text-gray-700 mb-2">Purpose of Update</label>
                                    <select name="purpose_id" id="purpose_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="1" {{ old('purpose_id', $request->purpose_id) == '1' ? 'selected' : '' }}>Mobile Number Update</option>
                                        <option value="2" {{ old('purpose_id', $request->purpose_id) == '2' ? 'selected' : '' }}>Email ID Update</option>
                                        <option value="3" {{ old('purpose_id', $request->purpose_id) == '3' ? 'selected' : '' }}>Both Email and Mobile Update</option>
                                    </select>
                                </div>
                                <div id="mobileContainer">
                                    <label for="mobileno" class="block text-sm font-medium text-gray-700 mb-2">Mobile Number</label>
                                    <input oninput="validateAndFormatMobile(this)" id="mobileno" name="mobile_no" value="{{ old('mobile_no', $request->mobile_no) }}"
                                        type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                </div>
                                <div id="emailContainer" class="hidden">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" placeholder="Enter email address" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                
                            </div>
                        </div>

                        <!-- Document Upload Section -->
                        {{-- <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Document Upload (Optional)</h4>
                            <p class="text-sm text-gray-600 mb-6">Upload supporting documents if available</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label for="poi" class="block text-sm font-medium text-gray-700 mb-2">Proof of Identity (POI)</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition duration-200">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="poi" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <span>Upload a file</span>
                                                    <input id="poi" name="poi" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PDF, JPG, PNG up to 2MB</p>
                                            @if($request->poi)
                                                <p class="text-xs text-green-600">Current: {{ basename($request->poi) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="poa" class="block text-sm font-medium text-gray-700 mb-2">Proof of Address (POA)</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition duration-200">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="poa" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <span>Upload a file</span>
                                                    <input id="poa" name="poa" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PDF, JPG, PNG up to 2MB</p>
                                            @if($request->poa)
                                                <p class="text-xs text-green-600">Current: {{ basename($request->poa) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="pob" class="block text-sm font-medium text-gray-700 mb-2">Proof of Birth (POB)</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition duration-200">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="pob" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <span>Upload a file</span>
                                                    <input id="pob" name="pob" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PDF, JPG, PNG up to 2MB</p>
                                            @if($request->pob)
                                                <p class="text-xs text-green-600">Current: {{ basename($request->poa) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit" id="myButton" name="myButton"
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    // Show/hide email container based on purpose
    $('#purpose_id').on('change', function() {
        purpose = $('#purpose_id').val();
        if (purpose == '3') {
            $('#emailContainer').removeClass('hidden').addClass('block');
            $('#mobileContainer').removeClass('hidden').addClass('block');
        } else if (purpose == '2') {
            $('#emailContainer').removeClass('hidden').addClass('block');
            $('#mobileContainer').removeClass('block').addClass('hidden');
        } else if (purpose == '1') {
            $('#emailContainer').removeClass('block').addClass('hidden');
            $('#mobileContainer').removeClass('hidden').addClass('block');
        }
    });

    // Initialize on page load
    $(document).ready(function() {
        $('#purpose_id').trigger('change');
    });
</script>
@endsection
