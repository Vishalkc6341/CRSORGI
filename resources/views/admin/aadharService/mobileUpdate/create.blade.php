@extends('layouts.main')

@section('title', 'User Management')

@section('content')



    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-3xl font-bold leading-7 text-gray-900 sm:truncate sm:text-4xl sm:tracking-tight">
                        Aadhar Service Management
                    </h2>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ route('admin.mobileUpdate') }}"
                        class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        See your data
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

            <!-- Form Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Aadhar Mobile Update Form</h3>
                    <p class="mt-1 text-sm text-gray-500">Fill in the details below to submit your mobile update request</p>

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

                <div class="p-6">
                    <form id="regform" method="POST" action="{{ route('admin.mobileUpdate.store') }}"
                        enctype="multipart/form-data" class="space-y-6" autocomplete="off"
                        onsubmit="myButton.disabled = true; return true;">
                        @csrf

                        <!-- Hidden field for service amount -->
                        <input type="hidden" name="service_amount" value="{{ $serviceStatus->present_amount ?? 0 }}">

                        <!-- Basic Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Basic Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                                <div hidden>
                                    <label for="appliedby" class="block text-sm font-medium text-gray-700 mb-2">Applied
                                        By</label>
                                    <input type="text" id="appliedby_display" value="{{ auth()->user()->name ?? '' }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                        disabled>
                                    <input type="hidden" id="appliedby" name="appliedby" value="{{ auth()->id() }}">
                                </div>
                                <div>
                                    <label for="aadhaar-no" class="block text-sm font-medium text-gray-700 mb-2">Aadhaar
                                        Number</label>
                                    <input oninput="validateAndFormatAadhar(this)" id="aadhaar-no" name="aadhaar_no"
                                        type="number"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                        required />
                                </div>
                                <div>
                                    <label for="fullname" class="block text-sm font-medium text-gray-700 mb-2">Full
                                        Name</label>
                                    <input oninput="this.value = this.value.replace(/[0-9]/g, '')" type="text"
                                        placeholder="Enter full name" id="fullname" name="full_name"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 uppercase"
                                        required />
                                </div>
                                <div>
                                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Date of
                                        Birth</label>
                                    <input type="text" id="birthdate" name="dob" placeholder="dd/mm/yyyy"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                </div>
                                <input type="hidden" name="sub" value="1">
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Contact Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label for="purpose_id" class="block text-sm font-medium text-gray-700 mb-2">Purpose of
                                        Update</label>
                                    <select name="purpose_id" id="purpose_id"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="1" data-type="Mobile">Mobile Number Update</option>
                                        <option value="2" data-type="Email">Email ID Update</option>
                                        <option value="3" data-type="{name1:Mobile,name2=Email}">Both Email and
                                            Mobile Update</option>
                                    </select>
                                </div>
                                <div id="mobileContainer">
                                    <label for="mobileno" class="block text-sm font-medium text-gray-700 mb-2">Mobile
                                        Number</label>
                                    <input oninput="validateAndFormatMobile(this)" id="mobileno" name="mobile_no"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                </div>
                                <div id="emailContainer" class="hidden">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email
                                        Address</label>
                                    <input type="email" id="email" name="email"
                                        placeholder="Enter email address"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>

                            </div>
                        </div>
                        <!-- Fingerprint Capture Section -->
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
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Hidden status field -->
                        <input type="hidden" name="status" value="0">

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit" onclick="return validateSubmit()" id="myButton" name="myButton"
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let errorVar = false;
        const birthdateInput = document.getElementById("birthdate");

        birthdateInput.addEventListener("keypress", function(event) {
            const char = String.fromCharCode(event.charCode);
            const currentText = birthdateInput.value;
            const cursorPos = birthdateInput.selectionStart;

            // Only allow numbers, "/" and backspace
            if (!/\d|\//.test(char) && char !== "\b") {
                event.preventDefault();
                return;
            }

            // Enforce format (dd/mm/yyyy)
            if (currentText.length === 2 && char !== "/") {
                birthdateInput.value = currentText + "/";
            } else if (currentText.length === 5 && char !== "/") {
                birthdateInput.value = currentText + "/";
            } else if (cursorPos === 5 || cursorPos === 10) {
                // Prevent entering more than 2 digits for day/month/year
                event.preventDefault();
            }
        });

        birthdateInput.addEventListener("change", function() {
            let birthdateValuew = birthdateInput.value;
            let [day, month, year] = birthdateValuew.split("/");
            const isValidDate = validateDate(day, month, year);
            if (!isValidDate) {
                errorVar = true;
                alert("Invalid birthdate");
                document.getElementById('myButton').disabled = true
            } else {
                errorVar = false;
                document.getElementById('myButton').disabled = false
            }
        })

        function validateDate(day, month, year) {
            if (day > 31 || day < 1) return false;
            if (month > 12 || month < 1) return false;
            if (year > 2100 || year < 1900) return false;
            return true;
        }

        let warningShown = false;

        function validateSubmit() {
            console.log('validateSubmit called');
            let errors = [];

            // Check if user has sufficient balance
            let serviceAmount = {{ $serviceStatus->present_amount ?? 0 }};
            let userBalance = {{ $userBalance }};
            if (userBalance < serviceAmount) {
                errors.push('Insufficient balance. Required: ₹' + serviceAmount.toFixed(2) + ', Available: ₹' + userBalance
                    .toFixed(2));
            }

            // Check if all required fields are filled
            if ($('#fullname').val() == '') {
                errors.push('Please enter full name');
            }
            if ($('#aadhaar-no').val() == '') {
                errors.push('Please enter aadhaar number');
            }
            if ($('#birthdate').val() == '') {
                errors.push('Please enter date of birth');
            }
            // Check if mobile is required based on purpose
            let purpose = $('#purpose_id').val();
            if (purpose == '1' || purpose == '3') {
                if ($('#mobileno').val() == '') {
                    errors.push('Please enter mobile number');
                }
            }

            // Check if email is required based on purpose
            if (purpose == '2' || purpose == '3') {
                if ($('#email').val() == '') {
                    errors.push('Please enter email ID');
                }
            }




            const fvals = [
                $('#finger1').val(),
                $('#finger2').val(),
                $('#finger3').val(),
                $('#finger4').val(),
                $('#finger5').val()
            ];

            fvals.forEach((v, idx) => {
                if (!v) { // only check if value is empty
                    errors.push('Finger ' + (idx + 1) + ' not captured properly.');
                }
            });



            // Check if date of birth is valid
            let birthdateValue = $('#birthdate').val();
            let [day, month, year] = birthdateValue.split("/");
            if (!validateDate(day, month, year)) {
                errors.push('Invalid date of birth');
            }

            // Display errors
            if (errors.length > 0) {
                alert(errors.join('\n'));
                return false;
            }

            // If no errors and warning hasn't been shown yet
            if (!warningShown) {
                Swal.fire({
                    title: 'Please Check',
                    text: 'Please ensure all details are properly filled and all fingers are properly captured before final Submit. After Final Submit, no details will be modified or changed!',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                warningShown = true;
                return false;
            }
            return true;
        }

        $('form').on('submit', () => {
            $('#myButton').attr('disabled', true);
        });

        $('#purpose_id').on('change', function() {
            purpose = $('#purpose_id').val();
            if (purpose == '3') {
                $('#emailContainer').show();
                $('#mobileContainer').show();
            } else if (purpose == '2') {
                $('#emailContainer').show();
                $('#mobileContainer').hide();
            } else if (purpose == '1') {
                $('#emailContainer').hide();
                $('#mobileContainer').show();
            }
        })

        document.addEventListener('contextmenu', event => event.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
                return false;
            }
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
                return false;
            }
        }
        document.addEventListener("keyup", function(e) {
            var keyCode = e.keyCode ? e.keyCode : e.which;
            if (keyCode == 44) {
                stopPrntScr();
            }
        });

        function stopPrntScr() {
            var inpFld = document.createElement("input");
            inpFld.setAttribute("value", ".");
            inpFld.setAttribute("width", "0");
            inpFld.style.height = "0px";
            inpFld.style.width = "0px";
            inpFld.style.border = "0px";
            document.body.appendChild(inpFld);
            inpFld.select();
            document.execCommand("copy");
            inpFld.remove(inpFld);
        }

        function AccessClipboardData() {
            try {
                window.clipboardData.setData('text', "Access   Restricted");
            } catch (err) {}
        }
        setInterval("AccessClipboardData()", 300);
    </script>
    <script src="{{ asset('js/fingerprintModule/mfs100-9.0.2.6.js') }}"></script>
    <script src="{{ asset('js/fingerprintModule/capture.js') }}"></script>
@endsection
