@extends('layouts.main')
@section('title', 'Edit Child Enrollment')
@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Edit Child Enrollment</h2>
                <a href="{{ route('admin.childEnroll') }}"
                    class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
            </div>

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">{{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Update Details</h3>
                </div>
                <form method="POST" action="{{ route('admin.childEnroll.update', $childEnrollment->id) }}"
                    enctype="multipart/form-data" class="p-6 space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Status & Admin Fields</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select id="status" name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="0"
                                        {{ old('status', $childEnrollment->status) == '0' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="1"
                                        {{ old('status', $childEnrollment->status) == '1' ? 'selected' : '' }}>Approved
                                    </option>
                                    <option value="2"
                                        {{ old('status', $childEnrollment->status) == '2' ? 'selected' : '' }}>Rejected
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                                <select id="reason" name="reason"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">Select Reason</option>
                                    @foreach ($rejectReasons as $reason)
                                        <option value="{{ $reason->reason }}"
                                            {{ old('reason', $childEnrollment->reason) == $reason->reason ? 'selected' : '' }}>
                                            {{ $reason->reason }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="eid_no" class="block text-sm font-medium text-gray-700 mb-2">EID</label>
                                <input type="text" id="eid_no" name="eid_no"
                                    value="{{ old('eid_no', $childEnrollment->eid_no) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="sr_no" class="block text-sm font-medium text-gray-700 mb-2">SR Number</label>
                                <input type="text" id="sr_no" name="sr_no"
                                    value="{{ old('sr_no', $childEnrollment->sr_no) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="md:col-span-2">
                                <label for="invoice" class="block text-sm font-medium text-gray-700 mb-2">Invoice</label>
                                @if ($childEnrollment->invoice)
                                    <div class="mb-2">
                                        <input type="text" value="{{ $childEnrollment->invoice }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm"
                                            readonly>
                                        <p class="mt-1 text-xs text-blue-600 hover:text-blue-800 cursor-pointer">
                                            <a href="{{ Storage::url($childEnrollment->invoice) }}" target="_blank">Click
                                                here to download current invoice</a>
                                        </p>
                                    </div>
                                @endif
                                <input type="file" id="invoice" name="invoice" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <p class="mt-1 text-xs text-gray-500">Upload new invoice (PDF, JPG, PNG, DOC, DOCX)</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Child Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Child
                                    Name</label>
                                <input type="text" id="full_name" name="full_name"
                                    value="{{ old('full_name', $childEnrollment->full_name) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required style="text-transform: uppercase;">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Child Name (Local
                                    Language)</label>
                                <div class="flex gap-2">
                                    <select id="languageSelect"
                                        class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        <option value="">Language</option>
                                        <option value="en">English</option>
                                        <option value="hi">Hindi</option>
                                        <option value="bn">Bengali</option>
                                        <option value="mr">Marathi</option>
                                        <option value="ta">Tamil</option>
                                        <option value="te">Telugu</option>
                                        <option value="kn">Kannada</option>
                                        <option value="ml">Malayalam</option>
                                        <option value="gu">Gujarati</option>
                                        <option value="pa">Punjabi</option>
                                        <option value="ur">Urdu</option>
                                        <option value="as">Assamese</option>
                                        <option value="or">Oriya</option>
                                        <option value="ne">Nepali</option>
                                        <option value="si">Sinhala</option>
                                    </select>
                                    <input type="text" id="full_name_in_local" name="full_name_in_local"
                                        value="{{ old('full_name_in_local', $childEnrollment->full_name_in_local) }}"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        required>
                                </div>
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Child
                                    Gender</label>
                                <select id="gender" name="gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required>
                                    <option value="Male"
                                        {{ old('gender', $childEnrollment->gender) == 'Male' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="Female"
                                        {{ old('gender', $childEnrollment->gender) == 'Female' ? 'selected' : '' }}>Female
                                    </option>
                                    <option value="Transgender"
                                        {{ old('gender', $childEnrollment->gender) == 'Transgender' ? 'selected' : '' }}>
                                        Transgender</option>
                                </select>
                            </div>
                            <div>
                                <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth
                                    (DD/MM/YYYY)</label>
                                <input type="text" id="birthdate" name="birthdate"
                                    value="{{ old('birthdate', optional($childEnrollment->dob ? \Carbon\Carbon::parse($childEnrollment->dob) : null)?->format('d/m/Y')) }}"
                                    placeholder="dd/mm/yyyy"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Guardian Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="parent_type"
                                    class="block text-sm font-medium text-gray-700 mb-2">Parent/Guardian</label>
                                <select id="parent_type" name="parent_type"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required>
                                    <option value="1"
                                        {{ old('parent_type', $childEnrollment->parent_type) == '1' ? 'selected' : '' }}>
                                        Father</option>
                                    <option value="2"
                                        {{ old('parent_type', $childEnrollment->parent_type) == '2' ? 'selected' : '' }}>
                                        Mother</option>
                                    <option value="3"
                                        {{ old('parent_type', $childEnrollment->parent_type) == '3' ? 'selected' : '' }}>
                                        Guardian</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2"><span
                                        class="accordingToparent">Father</span> Name</label>
                                <input type="text" id="parent_name" name="parent_name"
                                    value="{{ old('parent_name', $childEnrollment->parent_name) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required style="text-transform: uppercase;">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2"><span
                                        class="accordingToparent">Father</span> Aadhaar No.</label>
                                <input type="text" id="aadhaar_no" name="aadhaar_no"
                                    value="{{ old('aadhaar_no', $childEnrollment->aadhaar_no) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    placeholder="0000 0000 0000" required>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-sm font-medium text-gray-700 mb-2"><span
                                        class="accordingToparent">Father</span> Address</label>
                                <textarea id="address" name="address" rows="5"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    required>{{ old('address', $childEnrollment->address) }}</textarea>
                                <div hidden>
                                    <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                        By</label>
                                    <input type="text" id="appliedby_display"
                                        value="{{ auth()->user()->name ?? '' }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                        disabled>
                                    <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Documents & Contact Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Child Photo
                                    (jpg/jpeg/png)</label>
                                <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @if ($childEnrollment->photo)
                                    <p class="text-xs text-gray-500 mt-1">Current: {{ basename($childEnrollment->photo) }}
                                    </p>
                                    <div class="mt-2 space-y-2">
                                        <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'photo']) }}?download=1"
                                            class="inline-flex items-center px-3 py-1 text-sm rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">Download
                                            Photo</a>
                                        <div>
                                            <img src="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'photo']) }}"
                                                alt="Current Photo" class="rounded border shadow-sm"
                                                style="max-width:220px; max-height:220px; object-fit: cover;">
                                        </div>
                                    </div>
                                @endif
                                <div class="mt-2" id="imagePreview"></div>
                                <p class="text-xs text-gray-500 mt-1" id="file-name1"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Birth Certificate (PDF,
                                    400dpi)</label>
                                <input type="file" id="pob" name="pob" accept=".pdf"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @if ($childEnrollment->pob)
                                    <p class="text-xs text-gray-500 mt-1">Current: {{ basename($childEnrollment->pob) }}
                                    </p>
                                    <div class="mt-2 space-y-2">
                                        <a href="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'pob']) }}?download=1"
                                            class="inline-flex items-center px-3 py-1 text-sm rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">Download
                                            PDF</a>
                                        <div>
                                            <iframe
                                                src="{{ route('admin.childEnroll.file', ['id' => $childEnrollment->id, 'field' => 'pob']) }}"
                                                width="420" height="420" class="rounded border shadow-sm"></iframe>
                                        </div>
                                    </div>
                                @endif
                                <div class="mt-2" id="preview"></div>
                                <p class="text-xs text-gray-500 mt-1" id="file-name2"></p>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="mobile_no" class="block text-sm font-medium text-gray-700 mb-2">Mobile
                                        No.</label>
                                    <input type="text" id="mobile_no" name="mobile_no"
                                        value="{{ old('mobile_no', $childEnrollment->mobile_no) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        placeholder="+91 99-99-999999" required>
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', $childEnrollment->email) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        placeholder="user@example.com">
                                </div>
                                <div>
                                    <label for="purpose_id"
                                        class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                                    <select id="purpose_id" name="purpose_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                        required>
                                        <option value="8" selected>CHILD ENROLLMENT</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                        <a href="{{ route('admin.childEnroll') }}"
                            class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</a>
                        <button id="submitBtn" type="submit"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/bladeJavascript/child_enroll.js') }}"></script>
    @endpush
@endsection
