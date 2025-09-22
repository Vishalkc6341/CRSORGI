@extends('layouts.main')
@section('title', 'Edit Demographic Update')
@section('content')
<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Edit Demographic Update</h2>
            <a href="{{ route('admin.demographicUpdate') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Update Details</h3>
            </div>
            <form method="POST" action="{{ route('admin.demographicUpdate.update', $request->id) }}" enctype="multipart/form-data" class="p-6 space-y-8">
                @csrf
                @method('PUT')

                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Status & Admin Fields</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="purpose_id" class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                            <select id="purpose_id" name="purpose_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required readonly>
                                <option value="4" {{ old('purpose_id', $request->purpose_id)=='4' ? 'selected' : '' }}>Name Update</option>
                                <option value="5" {{ old('purpose_id', $request->purpose_id)=='5' ? 'selected' : '' }}>DOB Update</option>
                                <option value="6" {{ old('purpose_id', $request->purpose_id)=='6' ? 'selected' : '' }}>Gender Update</option>
                                <option value="7" {{ old('purpose_id', $request->purpose_id)=='7' ? 'selected' : '' }}>Address Update</option>
                            </select>
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="0" {{ old('status', $request->status) == '0' ? 'selected' : '' }}>Pending</option>
                                <option value="1" {{ old('status', $request->status) == '1' ? 'selected' : '' }}>Approved</option>
                                <option value="2" {{ old('status', $request->status) == '2' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                            <select id="reason" name="reason" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">Select Reason</option>
                                @foreach (\App\Models\RejectReason::all() as $reason)
                                    <option value="{{ $reason->reason }}" {{ old('reason', $request->reason) == $reason->reason ? 'selected' : '' }}>{{ $reason->reason }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="invoice" class="block text-sm font-medium text-gray-700 mb-2">Invoice</label>
                            <input type="file" id="invoice" name="invoice" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @if($request->invoice)
                                <p class="text-xs text-gray-500 mt-1">Current: {{ basename($request->invoice) }}</p>
                                <div class="mt-2 space-y-2">
                                    <a href="{{ Storage::url($request->invoice) }}" target="_blank" class="inline-flex items-center px-3 py-1 text-sm rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">View Invoice</a>
                                    <a href="{{ Storage::url($request->invoice) }}" download class="inline-flex items-center px-3 py-1 text-sm rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Download Invoice</a>
                                </div>
                            @endif
                        </div>
                        <div>
                            <label for="eid" class="block text-sm font-medium text-gray-700 mb-2">EID</label>
                            <input type="text" id="eid" name="eid" value="{{ old('eid', $request->eid) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="sr_no" class="block text-sm font-medium text-gray-700 mb-2">SR Number</label>
                            <input type="text" id="sr_no" name="sr_no" value="{{ old('sr_no', $request->sr_no) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Applicant Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="aadhaar-no" class="block text-sm font-medium text-gray-700 mb-2">Aadhaar Number</label>
                            <input type="text" id="aadhaar-no" name="aadhaar_no" value="{{ old('aadhaar_no', $request->aadhaar_no) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="000000000000">
                        </div>
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $request->full_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required style="text-transform: uppercase;">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Name (Local Language)</label>
                            <div class="flex gap-2">
                                <select id="languageSelect" class="w-40 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
                                <input type="text" id="fullnameinlocal" name="fullnameinlocal" value="{{ old('fullnameinlocal', $request->fullnameinlocal) }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <select id="gender" name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="Male" {{ old('gender', $request->gender)=='Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $request->gender)=='Female' ? 'selected' : '' }}>Female</option>
                                <option value="Transgender" {{ old('gender', $request->gender)=='Transgender' ? 'selected' : '' }}>Transgender</option>
                            </select>
                        </div>
                        <div>
                            <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth (DD/MM/YYYY)</label>
                            <input type="text" id="birthdate" name="birthdate" value="{{ old('birthdate', optional($request->dob ? \Carbon\Carbon::parse($request->dob) : null)?->format('d/m/Y')) }}" placeholder="dd/mm/yyyy" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="md:col-span-3">
                            <label for="new_data" class="block text-sm font-medium text-gray-700 mb-2">New Data</label>
                            <input type="text" id="new_data" name="new_data" value="{{ old('new_data', $request->new_data) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter new value according to purpose">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Documents & Contact Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">POA (pdf/jpg/png)</label>
                            <input type="file" id="poa" name="poa" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @if($request->poa)
                                <p class="text-xs text-gray-500 mt-1">Current: {{ basename($request->poa) }}</p>
                                <div class="mt-2 space-y-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'poa']) }}" target="_blank" class="inline-flex items-center px-3 py-1 text-sm rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">View POA</a>
                                        <a href="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'poa']) }}?download=1" class="inline-flex items-center px-3 py-1 text-sm rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Download POA</a>
                                    </div>
                                    <div>
                                        @php $ext = strtolower(pathinfo($request->poa, PATHINFO_EXTENSION)); @endphp
                                        @if($ext === 'pdf')
                                            <iframe src="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'poa']) }}" class="w-full h-64 border rounded"></iframe>
                                        @else
                                            <img src="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'poa']) }}" alt="POA" class="w-64 h-auto border rounded">
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Live Photo (jpg/jpeg/png)</label>
                            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                             @if($request->photo)
                                <p class="text-xs text-gray-500 mt-1">Current: {{ basename($request->photo) }}</p>
                                <div class="mt-2 space-y-2">
                                    <div class="flex gap-2">
                                         <a href="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'photo']) }}" target="_blank" class="inline-flex items-center px-3 py-1 text-sm rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">View Photo</a>
                                         <a href="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'photo']) }}?download=1" class="inline-flex items-center px-3 py-1 text-sm rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Download Photo</a>
                                    </div>
                                    <div>
                                         <img src="{{ route('admin.demographicUpdate.file', ['id' => $request->id, 'field' => 'photo']) }}" alt="Live Photo" class="rounded border shadow-sm" style="max-width:220px; max-height:220px; object-fit: cover;">
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="mobile_no" class="block text-sm font-medium text-gray-700 mb-2">Mobile No.</label>
                                <input type="text" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $request->mobile_no) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="+91 99-99-999999">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="user@example.com">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                    <a href="{{ route('admin.demographicUpdate') }}" class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancel</a>
                    <button id="submitBtn" type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/bladeJavascript/child_enroll.js') }}"></script>
@endpush
@endsection


