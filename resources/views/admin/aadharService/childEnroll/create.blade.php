@extends('layouts.main')

@section('title', 'Child Enrollment - Create')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Child Enrollment
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">Fill out the form to add a new child enrollment request</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.childEnroll') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        View Customers
                    </a>
                </div>
            </div>

            <!-- Alert Messages -->
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">
                            <span class="font-semibold">Attention:</span> Per add customer charge will be deducted on
                            submission.
                        </p>
                    </div>

                </div>
            </div>

            <div class="bg-white shadow-lg rounded-lg">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 rounded-t-lg">
                    <h3 class="text-lg font-medium text-gray-900">Child Enrollment Form</h3>
                    <!-- Pricing Information -->
                    <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-blue-900">Service Charges</h4>
                                <p class="text-sm text-blue-700">Amount will be deducted from your balance upon submission
                                </p>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-2xl font-bold text-blue-900">
                                    ₹{{ number_format($serviceStatus->present_amount ?? 0, 2) }}</div>
                                <div class="text-sm text-blue-600">Your Balance: ₹{{ number_format($userBalance, 2) }}</div>
                                @if ($userBalance < ($serviceStatus->present_amount ?? 0))
                                    <div class="text-sm text-red-600 font-medium mt-1">⚠️ Insufficient Balance</div>
                                @else
                                    <div class="text-sm text-green-600 font-medium mt-1">✓ Sufficient Balance</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <form id="childEnrollForm" action="{{ route('admin.childEnroll.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                    @csrf

                    <!-- Child Information Section -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-child mr-2 text-indigo-600"></i>
                            Child Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <input type="hidden" name="service_amount" value="{{ $serviceStatus->present_amount ?? 0 }}">
                            <div hidden>
                                <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                    By</label>
                                <input type="text" id="appliedby_display" value="{{ auth()->user()->name ?? '' }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                    disabled>
                                <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                            </div>
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Child
                                    Name</label>
                                <input type="text" id="full_name" name="full_name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Full Name" required oninput="this.value=this.value.replace(/[0-9]/g,'')"
                                    style="text-transform: uppercase;">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Child Name (Local
                                    Language)</label>
                                <div class="flex gap-2">
                                    <select id="languageSelect"
                                        class="w-40 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        onchange="translateName()">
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
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="Full Name in Local Language" required
                                        oninput="this.value=this.value.replace(/[0-9]/g,'')">
                                </div>
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Child
                                    Gender</label>
                                <select id="gender" name="gender"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Transgender">Transgender</option>
                                </select>
                            </div>

                            <div>
                                <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth
                                    (DD/MM/YYYY)</label>
                                <input type="text" id="birthdate" name="birthdate" placeholder="dd/mm/yyyy"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                            </div>
                        </div>
                    </div>

                    <!-- Guardian Information Section -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-user-shield mr-2 text-indigo-600"></i>
                            Guardian Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div hidden>
                                <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                    By</label>
                                <input type="text" id="appliedby_display" value="{{ auth()->user()->name ?? '' }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                    disabled>
                                <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                            </div>
                            <div>
                                <label for="parent_type"
                                    class="block text-sm font-medium text-gray-700 mb-2">Parent/Guardian</label>
                                <select id="parent_type" name="parent_type"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    onchange="changeParentsData(this.options[this.selectedIndex].text)" required>
                                    <option value="1">Father</option>
                                    <option value="2">Mother</option>
                                    <option value="3">Guardian</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="accordingToparent">Father</span> Name
                                </label>
                                <input type="text" id="parent_name" name="parent_name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    style="text-transform: uppercase;" required
                                    oninput="this.value=this.value.replace(/[0-9]/g,'')">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="accordingToparent">Father</span> Aadhaar No.
                                </label>
                                <input type="text" id="aadhaar_no" name="aadhaar_no"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="0000 0000 0000" required>
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="accordingToparent">Father</span> Address
                                </label>
                                <textarea id="address" name="address"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    rows="5"
                                    placeholder="C/o:&#10;House No./ Bldg./ Apt:&#10;Street/ Road/ Lane:&#10;Landmark:&#10;Area/ Locality/ Sector:&#10;Village/ Town/ City:&#10;Post Office:&#10;District:&#10;State:&#10;PIN Code:"
                                    required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-file-upload mr-2 text-indigo-600"></i>
                            Documents & Contact Information
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div hidden>
                                <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                    By</label>
                                <input type="text" id="appliedby_display" value="{{ auth()->user()->name ?? '' }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                    disabled>
                                <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Child Photo
                                    (jpg/jpeg/png)</label>
                                <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                <input type="hidden" id="poa_uploaded_filename1" name="poi_uploaded_filename">
                                <div class="mt-2" id="imagePreview"></div>
                                <p class="text-xs text-gray-500 mt-1" id="file-name1"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Birth Certificate (PDF,
                                    400dpi)</label>
                                <input type="file" id="pob" name="pob" accept=".pdf"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                <input type="hidden" id="poa_uploaded_filename2" name="poa_uploaded_filename">
                                <div class="mt-2" id="preview"></div>
                                <p class="text-xs text-gray-500 mt-1" id="file-name2"></p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="mobile_no" class="block text-sm font-medium text-gray-700 mb-2">Mobile
                                        No.</label>
                                    <input type="text" id="mobile_no" name="mobile_no"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="+91 99-99-999999" required>
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" id="email" name="email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        placeholder="user@example.com">
                                </div>
                                <div>
                                    <label for="purpose_id"
                                        class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                                    <select id="purpose_id" name="purpose_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        required>
                                        <option value="8">CHILD ENROLLMENT</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fingerprint Section -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-fingerprint mr-2 text-indigo-600"></i>
                            <span class="accordingToparent">Father</span> Fingerprints
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                            <!-- Finger 1 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im1"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger1" name="finger1" value="1" required>
                                <div class="mb-3">
                                    <img src="{{ asset('img/check.png') }}"
                                        class="hidden w-full h-40 object-cover rounded border" id="cim1"
                                        alt="Captured Finger 1">
                                </div>
                                <button type="button"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture"
                                    data-id="1">Capture Finger 1</button>
                                <p id="q1" class="mt-2 text-sm font-medium"></p>
                            </div>

                            <!-- Finger 2 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im2"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger2" name="finger2" value="2" required>
                                <div class="mb-3">
                                    <img src="{{ asset('img/check.png') }}"
                                        class="hidden w-full h-40 object-cover rounded border" id="cim2"
                                        alt="Captured Finger 2">
                                </div>
                                <button type="button"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture"
                                    data-id="2">Capture Finger 2</button>
                                <p id="q2" class="mt-2 text-sm font-medium"></p>
                            </div>

                            <!-- Finger 3 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im3"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger3" name="finger3" value="3" required>
                                <div class="mb-3">
                                    <img src="{{ asset('img/check.png') }}"
                                        class="hidden w-full h-40 object-cover rounded border" id="cim3"
                                        alt="Captured Finger 3">
                                </div>
                                <button type="button"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture"
                                    data-id="3">Capture Finger 3</button>
                                <p id="q3" class="mt-2 text-sm font-medium"></p>
                            </div>

                            <!-- Finger 4 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im4"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger4" name="finger4" value="4" required>
                                <div class="mb-3">
                                    <img src="{{ asset('img/check.png') }}"
                                        class="hidden w-full h-40 object-cover rounded border" id="cim4"
                                        alt="Captured Finger 4">
                                </div>
                                <button type="button"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture"
                                    data-id="4">Capture Finger 4</button>
                                <p id="q4" class="mt-2 text-sm font-medium"></p>
                            </div>

                            <!-- Finger 5 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im5"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger5" name="finger5" value="5" required>
                                <div class="mb-3">
                                    <img src="{{ asset('img/check.png') }}"
                                        class="hidden w-full h-40 object-cover rounded border" id="cim5"
                                        alt="Captured Finger 5">
                                </div>
                                <button type="button"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture"
                                    data-id="5">Capture Finger 5</button>
                                <p id="q5" class="mt-2 text-sm font-medium"></p>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                            <p class="text-sm text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Please capture all five fingerprints of the <span class="accordingToparent">father</span>
                                for verification.
                            </p>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                        <a href="{{ route('admin.childEnroll') }}"
                            class="inline-flex items-center rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        <button id="submitBtn" type="submit"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Submit Enrollment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/fingerprintModule/mfs100-9.0.2.6.js') }}"></script>
        <script src="{{ asset('js/fingerprintModule/capture.js') }}"></script>
        <script src="{{ asset('js/bladeJavascript/child_enroll.js') }}"></script>
    @endpush
@endsection
