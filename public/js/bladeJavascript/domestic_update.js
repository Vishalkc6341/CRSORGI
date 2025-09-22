// Form Scripts for Aadhaar Update Application
// Author: System Administrator
// Version: 2.0 - Cleaned and Fixed

let warningShown = false;
let errorVar = false;

// Initialize application when DOM is loaded
$(document).ready(function() {
    initializeApplication();
});

function initializeApplication() {
    // Disable right-click context menu and developer tools
    setupSecurityMeasures();
    
    // Initialize form formatting
    initializeFormatters();
    
    // Set up event listeners
    setupEventListeners();
    
    // Initialize purpose-based fields
    setOlData('NAME');
}

function setupSecurityMeasures() {
    // Disable right-click context menu
    document.addEventListener('contextmenu', event => event.preventDefault());
    
    // Disable developer tools shortcuts
    document.onkeydown = function(e) {
        if (e.keyCode == 123) return false; // F12
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false; // Ctrl+Shift+I
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) return false; // Ctrl+Shift+J
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false; // Ctrl+U
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) return false; // Ctrl+Shift+C
    }
    
    // Prevent print screen
    document.addEventListener("keyup", function(e) {
        var keyCode = e.keyCode ? e.keyCode : e.which;
        if (keyCode == 44) {
            stopPrntScr();
        }
    });
    
    // Set up clipboard protection
    setInterval("AccessClipboardData()", 300);
}

function initializeFormatters() {
    // Add birthdate input listener
    addBirthdateListeners();
}

function setupEventListeners() {
    // Purpose change handler - Fixed to use correct ID
    $('#purpose_id').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const purposeType = selectedOption.data('type');
        setOlData(purposeType);
        
        const purpose = $(this).val();
        if (purpose == '3') {
            $('#emailContainer').show();
            $('#mobileContainer').show();
        } else if (purpose == '2') {
            $('#emailContainer').show();
            $('#mobileContainer').hide();
        } else if (purpose == '1') {
            $('#emailContainer').hide();
            $('#mobileContainer').show();
        } else {
            $('#emailContainer').show();
            $('#mobileContainer').show();
        }
    });
    
    // Form submission handler
    $('#regform').on('submit', function(e) {
        if (!validateSubmit()) {
            e.preventDefault();
            return false;
        }
        $('#myButton').prop('disabled', true);
    });
    
    // File input handlers (no loaders; just show selected filename)
    $('#poi').on('change', function() {
        let f = this.files && this.files[0] ? this.files[0] : null;
        $('#file-name').text(f ? ('Selected: ' + f.name) : '');
        // Render inline preview for PDF
        const prev = document.getElementById('preview');
        if (prev) {
            prev.innerHTML = '';
            if (f && f.type === 'application/pdf') {
                const url = URL.createObjectURL(f);
                prev.innerHTML = `<iframe src="${url}" class="w-full h-48 border rounded"></iframe>`;
            }
        }
    });
    
    $('#livephoto').on('change', function() {
        let f = this.files && this.files[0] ? this.files[0] : null;
        $('#file-name1').text(f ? ('Selected: ' + f.name) : '');
        const imgPrev = document.getElementById('imagePreview');
        if (imgPrev) {
            imgPrev.innerHTML = '';
            if (f && f.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = e => {
                    imgPrev.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-48 object-cover border rounded">`;
                };
                reader.readAsDataURL(f);
            }
        }
    });
    
    // Language translation handlers
    $('#languageSelect').on('change', function() {
        translateName();
    });
    
    // Input formatters - Remove numbers from name fields
    $('#fullname, #new_data').on('input', function() {
        this.value = this.value.replace(/[0-9]/g, '');
    });
    
    // Aadhaar validation
    // $('#aadhaar-no').on('input', function() {
    //     validateAndFormatAadhar(this);
    // });
    
    // Mobile number validation
    // $('#mobileno').on('input', function() {
    //     validateAndFormatMobile(this);
    // });
}

function addBirthdateListeners() {
    const birthdateInput = document.getElementById("birthdate");
    
    if (birthdateInput) {
        birthdateInput.addEventListener("keypress", formatBirthdateInput);
        birthdateInput.addEventListener("change", function() {
            let birthdateValue = birthdateInput.value;
            let [day, month, year] = birthdateValue.split("/");
            const isValidDate = validateDate(day, month, year);
            if (!isValidDate) {
                errorVar = true;
                alert("Invalid birthdate");
                document.getElementById('myButton').disabled = true;
            } else {
                errorVar = false;
                document.getElementById('myButton').disabled = false;
            }
        });
    }
}

// Validation functions
// function validateAndFormatAadhar(input) {
//     let value = input.value.replace(/\D/g, ''); // Remove non-digits
    
//     if (value.length > 12) {
//         value = value.substring(0, 12);
//     }
    
//     input.value = value;
    
//     // Validate Aadhaar number
//     if (value.length === 12) {
//         // Basic validation - Aadhaar should not start with 0 or 1
//         if (value.charAt(0) === '0' || value.charAt(0) === '1') {
//             input.setCustomValidity('Invalid Aadhaar number');
//         } else {
//             input.setCustomValidity('');
//         }
//     } else if (value.length > 0) {
//         input.setCustomValidity('Aadhaar number must be 12 digits');
//     }
// }

// function validateAndFormatMobile(input) {
//     let value = input.value.replace(/\D/g, ''); // Remove non-digits
    
//     if (value.length > 10) {
//         value = value.substring(0, 10);
//     }
    
//     // Format as +91 00-00-000000
//     if (value.length === 10) {
//         input.value = `+91 ${value.substring(0,2)}-${value.substring(2,4)}-${value.substring(4)}`;
//     } else if (value.length > 0) {
//         let formatted = '+91 ';
//         if (value.length > 2) {
//             formatted += value.substring(0,2) + '-';
//             if (value.length > 4) {
//                 formatted += value.substring(2,4) + '-';
//                 formatted += value.substring(4);
//             } else {
//                 formatted += value.substring(2);
//             }
//         } else {
//             formatted += value;
//         }
//         input.value = formatted;
//     }
// }

function validateDate(day, month, year) {
    if (day > 31 || day < 1) return false;
    if (month > 12 || month < 1) return false;
    if (year > 2100 || year < 1900) return false;
    
    // Check for valid days in specific months
    const daysInMonth = [31, (isLeapYear(year) ? 29 : 28), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    if (day > daysInMonth[month - 1]) return false;
    
    return true;
}

// Birthdate input formatting and validation
function formatBirthdateInput(event) {
    const input = event.target;
    const char = String.fromCharCode(event.charCode);
    const currentText = input.value;
    const cursorPos = input.selectionStart;

    if (!/\d|\//.test(char) && char !== "\b") {
        event.preventDefault();
        return;
    }

    if (currentText.length === 2 && char !== "/") {
        input.value = currentText + "/";
    } else if (currentText.length === 5 && char !== "/") {
        input.value = currentText + "/";
    } else if ((cursorPos === 2 || cursorPos === 5) && char !== "/") {
        event.preventDefault();
    } else if (cursorPos > 9) {
        event.preventDefault();
    }
}

function isLeapYear(year) {
    return (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
}

// Purpose-based field management
function setOlData(value) {
    // Reset required attributes
    if (value === 'Address') {
        $('#poi').prop('required', false);
    } else {
        $('#poi').prop('required', true);
    }
    
    if (value === 'Gender') {
        $('#listdocument').prop('required', false);
        $('#poi').prop('required', false);
    } else {
        $('#listdocument').prop('required', true);
        $('#poi').prop('required', true);
    }

    // Reset all dynamic fields
    resetDynamicFields();
    
    // Configure fields based on purpose
    switch(value) {
        case 'Name':
            setupNameFields();
            break;
        case 'DOB':
            setupDOBFields();
            break;
        case 'Gender':
            setupGenderFields();
            break;
        case 'Address':
            setupAddressFields();
            break;
    }
    
    // Update document options
    updateDocumentOptions(value);
}

function resetDynamicFields() {
    $('#newName').show().html(`
        <label for="new_data" class="block text-sm font-medium text-gray-700 mb-2">NEW NAME</label>
        <input id="new_data" name="new_data" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 uppercase" placeholder="New Name" />
    `);
    $('#newDob').hide().html('');
    $('#newGender').hide().html('');
    $('#oldAddress').hide();
    $('#newAddress').hide().removeClass('grid grid-cols-1 md:grid-cols-2 gap-6');
    $('#nameInLocal').show();
    
    // Reset labels
    $('#nametext').text('Old Name');
    $('#dobtext').text('Date Of Birth');
    $('#gendertext').text('Gender');
    $('#documentType').text('POI');
}

function setupNameFields() {
    $('#documentType').text('POI');
    $('#nameInLocal').show();
    $('#nametext').text('Old Name');
    $('#dobtext').text('Date Of Birth');
    $('#gendertext').text('Gender');
}

function setupDOBFields() {
    $('#documentType').text('POB');
    $('#newDob').show().html(`
        <div>
            <label for="birthdatei" class="block text-sm font-medium text-gray-700 mb-2">NEW DOB</label>
            <input type="text" id="birthdatei" name="new_data" placeholder="dd/mm/yyyy" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 birthdate-input" required>
        </div>
    `);
    $('#newName').hide();
    $('#nameInLocal').hide();
    $('#nametext').text('Name');
    $('#dobtext').text('Old DOB');
    $('#gendertext').text('Gender');
    
    // Add event listener for new date input
    setTimeout(() => {
        const newDateInput = document.getElementById('birthdatei');
        if (newDateInput) {
            newDateInput.addEventListener("keypress", formatBirthdateInput);
        }
    }, 100);
}

function setupGenderFields() {
    $('#documentType').text('POI');
    $('#newGender').show().html(`
        <div>
            <label for="new_gender" class="block text-sm font-medium text-gray-700 mb-2">New Gender</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" name="new_data" id="new_gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Transgender">Transgender</option>
            </select>
        </div>
    `);
    $('#newName').hide();
    $('#nameInLocal').hide();
    $('#nametext').text('Name');
    $('#dobtext').text('Date Of Birth');
    $('#gendertext').text('Old Gender');
}

function setupAddressFields() {
    $('#documentType').text('POA');
    $('#oldAddress').show();
    $('#newAddress').show().addClass('grid grid-cols-1 md:grid-cols-2 gap-6').html(`
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Address</label>
            <textarea name="new_data" id="new_address" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 uppercase" rows="6" placeholder="Enter address in the format:&#10;C/o:&#10;House No./ Bldg./ Apt:&#10;Street/ Road/ Lane:&#10;Landmark:&#10;Area/ Locality/ Sector:&#10;Village/ Town/ City:&#10;Post Office:&#10;District:&#10;State:&#10;PIN Code:" required></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Address In Local</label>
            <select name="localLanguage" id="languageSelectAddress" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 mb-2">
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
            <textarea id="fulladdressinlocal" name="fullnameinlocal" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" rows="6" placeholder="Address In Local Language"></textarea>
        </div>
    `);
    $('#newName').hide();
    $('#nameInLocal').hide();
    $('#nametext').text('Name');
    $('#dobtext').text('Date Of Birth');
    $('#gendertext').text('Gender');
    
    // Add event listener for address translation
    setTimeout(() => {
        $('#languageSelectAddress').on('change', function() {
            translateAddress();
        });
    }, 100);
}

// Document options based on purpose
function updateDocumentOptions(purpose) {
    const documentGroups = {
        'Name': [
            'POI (Proof of Identity) Document Containing Name and Photograph',
            'Indian Passport',
            'PAN Card / e-PAN Card',
            'Ration / PDS Photograph Card / e-Ration Card',
            'Voter Identity Card /e-Voter Identity Card',
            'Driving License',
            'Service Photo Identity Card issued by Central Govt. / State Govt. / PSU / Regulatory Bodies / Statutory Bodies'
        ],
        'DOB': [
            'DOB (Date of Birth) Document Containing Name and DOB',
            'Indian Passport',
            'Mark sheet/ Certificate issued by recognized Board of Education/ University',
            'Birth Certificate issued by Authorized Authority under the Registration of Births and Deaths Act, 1969'
        ],
        'Gender': [
            'For Exception cases of Gender Change: Medical Certificate from surgeon in case resident changed gender surgically'
        ],
        'Address': [
            'POA (Proof of Address) Document Containing Name and Indian Address',
            'Indian Passport',
            'Ration / PDS Photograph Card / e-Ration Card',
            'Voter Identity Card / e-Voter Identity Card',
            'Bank Account Statement / Credit Card Statement (not older than 3 months)',
            'Electricity Bill (not older than 3 months)',
            'Water Bill (not older than 3 months)',
            'Gas Connection Bill (not older than 3 months)'
        ]
    };

    const selectBox = document.getElementById('listdocument');
    if (selectBox) {
        selectBox.innerHTML = '';
        const options = documentGroups[purpose] || [];
        options.forEach((option) => {
            const opt = document.createElement('option');
            opt.value = option;
            opt.textContent = option;
            selectBox.appendChild(opt);
        });
    }
}

// Translation functions
function translateName() {
    const englishName = document.getElementById('new_data')?.value;
    const selectedLanguage = document.getElementById('languageSelect')?.value;

    if (!englishName || selectedLanguage === "en" || !selectedLanguage) {
        const localField = document.getElementById('fullnameinlocal');
        if (localField) localField.value = englishName || "";
        return;
    }

    translateText(englishName, "en", selectedLanguage)
        .then(translatedText => {
            const localField = document.getElementById('fullnameinlocal');
            if (localField) localField.value = translatedText;
        })
        .catch(error => {
            console.error("Translation failed:", error);
            const localField = document.getElementById('fullnameinlocal');
            if (localField) localField.value = "";
        });
}

function translateAddress() {
    const englishAddress = document.getElementById('new_address')?.value;
    const selectedLanguage = document.getElementById('languageSelectAddress')?.value;

    if (!englishAddress || selectedLanguage === "en" || !selectedLanguage) {
        const localField = document.getElementById('fulladdressinlocal');
        if (localField) localField.value = englishAddress || "";
        return;
    }

    translateText(englishAddress, "en", selectedLanguage)
        .then(translatedText => {
            const localField = document.getElementById('fulladdressinlocal');
            if (localField) localField.value = translatedText;
        })
        .catch(error => {
            console.error("Translation failed:", error);
            const localField = document.getElementById('fulladdressinlocal');
            if (localField) localField.value = "";
        });
}

function translateText(text, sourceLang, targetLang) {
    const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=${sourceLang}&tl=${targetLang}&dt=t&q=${encodeURIComponent(text)}`;
    return fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data[0] && data[0][0]) {
                return data[0][0][0];
            } else {
                throw new Error("Translation failed: Unexpected response format.");
            }
        });
}

// File upload functions
// Removed AJAX loaders and preview upload simulators as per requirements

// Form validation
function validateSubmit() {
    let errors = [];

    // Check if user has sufficient balance
    let serviceAmount = window.serviceAmount || 0;
    let userBalance = window.userBalance || 0;
    if (userBalance < serviceAmount) {
        errors.push('Insufficient balance. Required: ₹' + serviceAmount.toFixed(2) + ', Available: ₹' + userBalance
            .toFixed(2));
    }

    // Basic field validation
    if (!$('#fullname').val()?.trim()) {
        errors.push('Please enter full name');
    }
    if (!$('#aadhaar-no').val()?.trim()) {
        errors.push('Please enter aadhaar number');
    }
    if (!$('#birthdate').val()?.trim()) {
        errors.push('Please enter date of birth');
    }

    // Check purpose-specific requirements
    // let purpose = $('#purpose_id').val();
    // if (purpose == '1' || purpose == '3') {
    //     if (!$('#mobileno').val()?.trim()) {
    //         errors.push('Please enter mobile number');
    //     }
    // }
    // if (purpose == '2' || purpose == '3') {
    //     if (!$('#email').val()?.trim()) {
    //         errors.push('Please enter email ID');
    //     }
    // }

    // Check file uploads
    // if (!$('#poa_uploaded_filename').val()) {
    //     errors.push('Please upload document file');
    // }

    // Check fingerprint uploads
    const fingerFields = ['#finger1', '#finger2', '#finger3', '#finger4', '#finger5'];
    fingerFields.forEach((field, idx) => {
        if (!$(field).val()) {
            errors.push(`Finger ${idx + 1} not captured properly.`);
        }
    });

    // Check birthdate validity
    let birthdateValue = $('#birthdate').val();
    if (birthdateValue) {
        let [day, month, year] = birthdateValue.split("/");
        if (!validateDate(day, month, year)) {
            errors.push('Invalid date of birth');
        }
    }

    // Display errors
    if (errors.length > 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Validation Error',
                text: errors.join('\n'),
                icon: 'error',
                confirmButtonText: 'OK'
            });
        } else {
            alert(errors.join('\n'));
        }
        return false;
    }

    // Final confirmation
    // if (!warningShown) {
    //     if (typeof Swal !== 'undefined') {
    //         Swal.fire({
    //             title: 'Please Check',
    //             text: 'Please ensure all details are properly filled and all fingers are properly captured before final Submit. After Final Submit, no details will be modified or changed!',
    //             icon: 'warning',
    //             showCancelButton: true,
    //             confirmButtonText: 'Proceed',
    //             cancelButtonText: 'Review'
    //         }).then((result) => {
    //             if (result.isConfirmed) {
    //                 warningShown = true;
    //                 $('#regform').submit();
    //             }
    //         });
    //     } else {
    //         if (confirm('Please ensure all details are properly filled and all fingers are properly captured before final Submit. After Final Submit, no details will be modified or changed!\n\nProceed with submission?')) {
    //             warningShown = true;
    //             return true;
    //         }
    //     }
    //     return false;
    // }

    return true;
}

// Security functions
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
    inpFld.remove();
}

function AccessClipboardData() {
    try {
        if (window.clipboardData) {
            window.clipboardData.setData('text', "Access Restricted");
        }
    } catch (err) {
    }
}