@extends('layouts.main')

@section('title', 'Demographic Update - Aadhaar Update')

@section('content')
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg mb-2">
                        <marquee class="text-lg font-semibold">AP SABKA DATA 2/3 DAYS MAIN SUCCESS HOGA</marquee>
                    </div>
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="#"
                                    class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                                    Home
                                </a>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <span class="ml-1 text-sm font-medium text-gray-500">Demographic Update</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.demographicUpdate') }}"
                    class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-200">
                    <i class="fas fa-users mr-2"></i>
                    View Demographic Updates
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <marquee class="font-bold">
                ATTENTION PLEASE PER DEM CHARGE ₹<span id="birth-fee">{{ $serviceStatus->present_amount ?? 0 }}</span> DEDUCT HOGA!
            </marquee>
        </div>
        <div id="demographic-msg"
            class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-4 hidden">
            <marquee class="font-bold">
                <span id="demographic-text"></span>
            </marquee>
        </div>
    </div>

    <!-- Main Form -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-lg">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 rounded-t-lg">
                <h3 class="text-lg font-medium text-gray-900">Demographic Update Form</h3>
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

            <div class="p-6">
                <form id="regform" action="{{ route('admin.demographicUpdate.store') }}" method="post" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <!-- Basic Information -->
                    <input type="hidden" name="service_amount" value="{{ $serviceStatus->present_amount ?? 0 }}">
                    <div hidden>
                        <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                            By</label>
                        <input type="text" id="appliedby_display" value="{{ auth()->user()->name ?? '' }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100" disabled>
                        <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="purpose_id" class="block text-sm font-medium text-gray-700 mb-2">Purpose of
                                Update</label>
                            <select name="purpose_id" id="purpose_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="4" data-type="Name">Name Update</option>
                                <option value="5" data-type="DOB">DOB Update</option>
                                <option value="6" data-type="Gender">Gender Update</option>
                                <option value="7" data-type="Address">Address Update</option>
                            </select>
                        </div>

                        <div>
                            <label for="listdocument" class="block text-sm font-medium text-gray-700 mb-2">Select A
                                Document</label>
                            <select id="listdocument" name="document_name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required>
                                <option value="">Select a document</option>
                            </select>
                        </div>

                        <div>
                            <label for="aadhaar-no" class="block text-sm font-medium text-gray-700 mb-2">Aadhaar
                                Number</label>
                            <input oninput="validateAndFormatAadhar(this)" id="aadhaar-no" name="aadhaar_no" type="number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                required />
                        </div>
                    </div>

                    <!-- Name Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="fullname" id="nametext" class="block text-sm font-medium text-gray-700 mb-2">Old
                                Name</label>
                            <input id="fullname" name="name" type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 uppercase"
                                placeholder="Full Name" required />
                        </div>

                        <div id="newName">
                            <label for="new_data" class="block text-sm font-medium text-gray-700 mb-2">NEW NAME</label>
                            <input id="new_data" name="new_data" type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 uppercase"
                                placeholder="New Name" />
                        </div>

                        <div id="nameInLocal">
                            <label class="block text-sm font-medium text-gray-700 mb-2">New Name In Local</label>
                            <select name="local_language_id" id="languageSelect"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 mb-2">
                                <option value="">Select Your Local Language</option>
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
                            <input id="fullnameinlocal" name="fullnameinlocal" type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Full Name In Local Language" />
                        </div>
                    </div>

                    <!-- Date and Gender -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="birthdate" id="dobtext"
                                class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                            <input id="birthdate" name="birthdate" type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 birthdate-input"
                                placeholder="dd/mm/yyyy" required />
                        </div>

                        <div id="newDob" class="hidden"></div>

                        <div>
                            <label for="gender" id="gendertext"
                                class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <select id="gender" name="gender"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Transgender">Transgender</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="newGender" style="display:none;"></div>
                    </div>

                    <!-- File Uploads -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="poi" class="block text-sm font-medium text-gray-700 mb-2">
                                Upload <span id="documentType">POI</span> (scan in 400 dpi)
                            </label>
                            {{-- <input type="hidden" name="poa_uploaded_filename" id="poa_uploaded_filename"> --}}
                            <input type="file" accept=".pdf" id="poi" name="poa"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <p id="file-name" class="mt-2 text-sm text-gray-600"></p>
                            <div id="preview" class="mt-2"></div>
                        </div>

                        <div>
                            <label for="livephoto" class="block text-sm font-medium text-gray-700 mb-2">
                                Upload Clear Live Photo of Applicant in plain Background (Jpg/Jpeg/png)
                            </label>
                            <input type="file" accept=".jpg, .jpeg, .png" id="livephoto" name="livephoto"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <p id="file-name1" class="mt-2 text-sm text-gray-600"></p>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>
                    </div>

                    <!-- Address Fields -->
                    <div id="oldAddress" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Old Address</label>
                        <textarea name="fname" id="address"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 uppercase"
                            rows="6"
                            placeholder="Enter address in the format:&#10;C/o:&#10;House No./ Bldg./ Apt:&#10;Street/ Road/ Lane:&#10;Landmark:&#10;Area/ Locality/ Sector:&#10;Village/ Town/ City:&#10;Post Office:&#10;District:&#10;State:&#10;PIN Code:"></textarea>
                    </div>

                    <div id="newAddress" class="hidden grid md:grid-cols-2 gap-6"></div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div id="mobileContainer">
                            <label for="mobileno" class="block text-sm font-medium text-gray-700 mb-2">Mobile
                                Number</label>
                            <input oninput="validateAndFormatMobile(this)" id="mobileno" name="mobile_no"
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div id="emailContainer">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email
                                Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter email address"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Fingerprint Capture -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Fingerprint Capture</h4>
                        <p class="text-sm text-gray-600 mb-6">Please capture all five fingerprints by clicking the
                            buttons below</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                            <!-- Finger 1 -->
                            <div class="bg-white rounded-lg shadow-md p-4 text-center">
                                <div class="mb-3">
                                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" id="im1"
                                        class="w-full h-52 object-cover rounded border">
                                </div>
                                <input type="hidden" id="finger1" value="1" name="finger1" required>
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
                                <input type="hidden" id="finger2" value="2" name="finger2" required>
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
                                <input type="hidden" id="finger3" value="3" name="finger3" required>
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
                                <input type="hidden" id="finger4" value="4" name="finger4" required>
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
                                <input type="hidden" id="finger5" value="5" name="finger5" required>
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
                    </div>

                    <!-- Hidden status field -->
                    <input type="hidden" name="status" value="0">

                    <!-- Submit Button -->
                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button type="submit" onclick="return validateSubmit()" id="myButton" name="myButton"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Page-specific variables that need to be passed to domestic_update.js
        window.serviceAmount = {{ $serviceStatus->present_amount ?? 0 }};
        window.userBalance = {{ $userBalance }};
    </script>
    <script src="{{ asset('js/fingerprintModule/mfs100-9.0.2.6.js') }}"></script>
    <script src="{{ asset('js/fingerprintModule/capture.js') }}"></script>
    <script src="{{ asset('js/bladeJavascript/domestic_update.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure the document list initializes on first load
            var sel = document.getElementById('purpose_id');
            if (sel) {
                var evt = new Event('change');
                sel.dispatchEvent(evt);
            }

            // Simple filename display without loaders or previews
            var poi = document.getElementById('poi');
            var live = document.getElementById('livephoto');
            if (poi) poi.addEventListener('change', function(){
                var f = this.files && this.files[0] ? this.files[0].name : '';
                var el = document.getElementById('file-name');
                if (el) el.textContent = f ? ('Selected: ' + f) : '';
            });
            if (live) live.addEventListener('change', function(){
                var f = this.files && this.files[0] ? this.files[0].name : '';
                var el = document.getElementById('file-name1');
                if (el) el.textContent = f ? ('Selected: ' + f) : '';
            });
        });
    </script>
@endsection
