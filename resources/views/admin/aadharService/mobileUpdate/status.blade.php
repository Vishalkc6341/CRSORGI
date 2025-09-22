@extends('layouts.main')

@section('title', 'Update Mobile Request Status')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Update Mobile Request Status
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">Update and manage mobile update request details</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.mobileUpdate') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z"
                                clip-rule="evenodd" />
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
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.236 4.53L7.53 9.53a.75.75 0 00-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                    clip-rule="evenodd" />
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
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Form -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Request Information</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Update the mobile update request details</p>
                </div>

                <form method="POST" action="{{ route('admin.mobileUpdate.update', $mobileUpdate->id) }}"
                    enctype="multipart/form-data" class="px-4 py-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Additional Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Additional Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div>
                                    <label for="sr_no" class="block text-sm font-medium text-gray-700 mb-2">SR
                                        Number</label>
                                    <input type="text" id="sr_no" name="sr_no"
                                        value="{{ old('sr_no', $mobileUpdate->sr_no) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('sr_no') border-red-500 @enderror">
                                    @error('sr_no')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="status"
                                        class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                    <select id="status" name="status"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('status') border-red-500 @enderror">
                                        <option value="0"
                                            {{ old('status', $mobileUpdate->status) == '0' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="1"
                                            {{ old('status', $mobileUpdate->status) == '1' ? 'selected' : '' }}>Approved
                                        </option>
                                        <option value="2"
                                            {{ old('status', $mobileUpdate->status) == '2' ? 'selected' : '' }}>Rejected
                                        </option>
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="reason"
                                        class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                                    <select id="reason" name="reason"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('reason') border-red-500 @enderror">
                                        <option value="">Select Reason</option>
                                        @foreach ($rejectReasons as $reason)
                                            <option value="{{ $reason->reason }}"
                                                {{ old('reason', $mobileUpdate->reason) == $reason->reason ? 'selected' : '' }}>
                                                {{ $reason->reason }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('reason')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="eid" class="block text-sm font-medium text-gray-700 mb-2">EID</label>
                                    <input type="text" id="eid" name="eid"
                                        value="{{ old('eid', $mobileUpdate->eid) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('eid') border-red-500 @enderror">
                                    @error('eid')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="invoice"
                                        class="block text-sm font-medium text-gray-700 mb-2">Invoice</label>
                                    @if ($mobileUpdate->invoice)
                                        <div class="mb-2">
                                            <input type="text" value="{{ $mobileUpdate->invoice }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm"
                                                readonly>
                                            <p class="mt-1 text-xs text-blue-600 hover:text-blue-800 cursor-pointer">
                                                <a href="{{ Storage::url($mobileUpdate->invoice) }}" target="_blank">
                                                    Click here to download current invoice
                                                </a>
                                            </p>
                                        </div>
                                    @endif
                                    <input type="file" id="invoice" name="invoice"
                                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('invoice') border-red-500 @enderror">
                                    <p class="mt-1 text-xs text-gray-500">Upload new invoice (PDF, JPG, PNG, DOC, DOCX)</p>
                                    @error('invoice')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- <div>
                                    <label for="status_update_date"
                                        class="block text-sm font-medium text-gray-700 mb-2">Status Update Date</label>
                                    <input type="datetime-local" id="status_update_date" name="status_update_date"
                                        value="{{ old('status_update_date', $mobileUpdate->status_update_date ? \Carbon\Carbon::parse($mobileUpdate->status_update_date)->format('Y-m-d\TH:i') : '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('status_update_date') border-red-500 @enderror">
                                    @error('status_update_date')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div> --}}
                            </div>
                        </div>
                        <!-- Personal Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Personal Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- <div>
                                    <label for="parent_name" class="block text-sm font-medium text-gray-700 mb-2">Parent
                                        Name</label>
                                    <input type="text" id="parent_name" name="parent_name"
                                        value="{{ old('parent_name', $mobileUpdate->parent_name) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('parent_name') border-red-500 @enderror">
                                    @error('parent_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div> --}}
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full
                                        Name</label>
                                    <input type="text" id="full_name" name="full_name"
                                        value="{{ old('full_name', $mobileUpdate->full_name) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('full_name') border-red-500 @enderror">
                                    @error('full_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of
                                        Birth</label>
                                    @php
                                        $dobValue = old('dob');
                                        if (!$dobValue && $mobileUpdate->dob) {
                                            try {
                                                $dobValue = \Carbon\Carbon::parse($mobileUpdate->dob)->format('d/m/Y');
                                            } catch (\Exception $e) {
                                                $dobValue = $mobileUpdate->dob;
                                            }
                                        }
                                    @endphp
                                    <input type="text" id="birthdate" name="dob" value="{{ $dobValue }}"
                                        placeholder="dd/mm/yyyy"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                    @error('dob')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="aadhaar_no" class="block text-sm font-medium text-gray-700 mb-2">Aadhaar
                                        Number</label>
                                    <input type="text" id="aadhaar_no" name="aadhaar_no"
                                        value="{{ old('aadhaar_no', $mobileUpdate->aadhaar_no) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('aadhaar_no') border-red-500 @enderror">
                                    @error('aadhaar_no')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Contact Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="mobile_no" class="block text-sm font-medium text-gray-700 mb-2">Mobile
                                        Number</label>
                                    <input type="text" id="mobile_no" name="mobile_no"
                                        value="{{ old('mobile_no', $mobileUpdate->mobile_no) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('mobile_no') border-red-500 @enderror">
                                    @error('mobile_no')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email
                                        Address</label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', $mobileUpdate->email) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Request Details Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Request Details</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="purpose_id"
                                        class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                                    <select id="purpose_id" name="purpose_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('purpose_id') border-red-500 @enderror">
                                        <option value="">Select Purpose</option>
                                        <option value="1"
                                            {{ old('purpose_id', $mobileUpdate->purpose_id) == '1' ? 'selected' : '' }}>
                                            Mobile No Update</option>
                                        <option value="2"
                                            {{ old('purpose_id', $mobileUpdate->purpose_id) == '2' ? 'selected' : '' }}>
                                            Email ID Update</option>
                                        <option value="3"
                                            {{ old('purpose_id', $mobileUpdate->purpose_id) == '3' ? 'selected' : '' }}>
                                            Both Email and Mobile Update</option>
                                    </select>
                                    @error('purpose_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!--{{-- <div>-->
                                <!--    <label for="status"-->
                                <!--        class="block text-sm font-medium text-gray-700 mb-2">Status</label>-->
                                <!--    <select id="status" name="status"-->
                                <!--        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('status') border-red-500 @enderror">-->
                                <!--        <option value="0"-->
                                <!--            {{ old('status', $mobileUpdate->status) == '0' ? 'selected' : '' }}>Pending-->
                                <!--        </option>-->
                                <!--        <option value="1"-->
                                <!--            {{ old('status', $mobileUpdate->status) == '1' ? 'selected' : '' }}>Approved-->
                                <!--        </option>-->
                                <!--        <option value="2"-->
                                <!--            {{ old('status', $mobileUpdate->status) == '2' ? 'selected' : '' }}>Rejected-->
                                <!--        </option>-->
                                <!--    </select>-->
                                <!--    @error('status')-->
                                <!--        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>-->
                                <!--    @enderror-->
                                <!--</div> --}}-->

                                <div>
                                    <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                        By</label>
                                    <input type="text" id="appliedby" name="appliedby"
                                        value="{{ old('appliedby', $mobileUpdate->appliedByUser->name) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                        readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Created At</label>
                                    <input type="text" value="{{ $mobileUpdate->created_at->format('M d, Y H:i:s') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                        readonly>
                                </div>
                            </div>
                        </div>



                        <!-- Documents Section -->
                        {{-- <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Documents</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label for="poi" class="block text-sm font-medium text-gray-700 mb-2">Proof of
                                        Identity (POI)</label>
                                    <input type="text" id="poi" name="poi"
                                        value="{{ old('poi', $mobileUpdate->poi) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('poi') border-red-500 @enderror">
                                    @error('poi')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="poa" class="block text-sm font-medium text-gray-700 mb-2">Proof of
                                        Address (POA)</label>
                                    <input type="text" id="poa" name="poa"
                                        value="{{ old('poa', $mobileUpdate->poa) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('poa') border-red-500 @enderror">
                                    @error('poa')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="pob" class="block text-sm font-medium text-gray-700 mb-2">Proof of
                                        Birth (POB)</label>
                                    <input type="text" id="pob" name="pob"
                                        value="{{ old('pob', $mobileUpdate->pob) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('pob') border-red-500 @enderror">
                                    @error('pob')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div> --}}

                        <!-- Fingerprint Information Section -->
                        {{-- <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Fingerprint Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <div>
                                    <label for="finger1" class="block text-sm font-medium text-gray-700 mb-2">Finger
                                        1</label>
                                    <input type="text" id="finger1" name="finger1"
                                        value="{{ old('finger1', $mobileUpdate->finger1) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('finger1') border-red-500 @enderror">
                                    @error('finger1')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="finger2" class="block text-sm font-medium text-gray-700 mb-2">Finger
                                        2</label>
                                    <input type="text" id="finger2" name="finger2"
                                        value="{{ old('finger2', $mobileUpdate->finger2) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('finger2') border-red-500 @enderror">
                                    @error('finger2')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="finger3" class="block text-sm font-medium text-gray-700 mb-2">Finger
                                        3</label>
                                    <input type="text" id="finger3" name="finger3"
                                        value="{{ old('finger3', $mobileUpdate->finger3) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('finger3') border-red-500 @enderror">
                                    @error('finger3')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="finger4" class="block text-sm font-medium text-gray-700 mb-2">Finger
                                        4</label>
                                    <input type="text" id="finger4" name="finger4"
                                        value="{{ old('finger4', $mobileUpdate->finger4) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('finger4') border-red-500 @enderror">
                                    @error('finger4')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="finger5" class="block text-sm font-medium text-gray-700 mb-2">Finger
                                        5</label>
                                    <input type="text" id="finger5" name="finger5"
                                        value="{{ old('finger5', $mobileUpdate->finger5) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('finger5') border-red-500 @enderror">
                                    @error('finger5')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div> --}}
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.mobileUpdate') }}"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Cancel
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Update Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
