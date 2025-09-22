// Validation data
const d = [
    [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
    [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
    [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
    [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
    [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
    [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
    [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
    [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
    [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
    [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]
];
const p = [
    [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
    [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
    [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
    [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
    [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
    [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
    [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
    [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]
];
const inv = [0, 4, 3, 2, 1, 5, 6, 7, 8, 9];

// Convert the input string to a reversed integer array
function stringToReversedIntArray(inputtxt) {
    return inputtxt.split('').reverse().map(Number);
}

// Validate Aadhaar number using checksum algorithm
function isValidAadhaar(inputtxt) {
    let c = 0;
    const myArray = stringToReversedIntArray(inputtxt);
    for (let i = 0; i < myArray.length; i++) {
        c = d[c][p[i % 8][myArray[i]]];
    }
    return c === 0;
}

// Function to validate and format Aadhaar card number
function validateAndFormatAadhar(input) {
    // Remove all non-numeric characters
    let sanitized = input.value.replace(/\D/g, '');
    
    // Limit to exactly 12 digits
    sanitized = sanitized.substring(0, 12);

    // Format the Aadhaar number with spaces
    const formatted = sanitized.replace(/(\d{4})(\d{4})(\d{4})/, "$1$2$3");

    // Update the input value
    input.value = formatted;

    // Validate the formatted Aadhaar number
    return validateAadhar(input.value);
}

function validateAadhar(aadharNumber) {
    const input = document.getElementById('aadhaar-no');
    const sanitized = aadharNumber.replace(/\s+/g, ''); // Remove spaces for validation

    // Check if the sanitized number is exactly 12 digits
    if (sanitized.length !== 12) {
        input.setCustomValidity("Aadhaar number must be exactly 12 digits.");
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        input.reportValidity();
        document.querySelector('button[type=submit]').setAttribute('disabled', true);
        return false;
    } else {
        // Validate using checksum
        if (!isValidAadhaar(sanitized)) {
            input.setCustomValidity("Provided Aadhaar number is invalid.");
            input.reportValidity();
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            document.querySelector('button[type=submit]').setAttribute('disabled', true);
            return false;
        }

        input.setCustomValidity(""); // Clear any previous custom error
        input.reportValidity();
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
        document.querySelector('button[type=submit]').removeAttribute('disabled');
        return true;
    }
}

// Function to validate and format mobile number
function validateAndFormatMobile(input) {
    // Remove all non-numeric characters
    let sanitized = input.value.replace(/\D/g, '');
    
    // Limit to exactly 10 digits
    sanitized = sanitized.substring(0, 10);

    // Update the input value
    input.value = sanitized;

    // Validate the mobile number
    return validateMobile(sanitized);
}

function validateMobile(mobileNumber) {
    const input = document.getElementById('mobile-no');
    
    // Check if the number is exactly 10 digits
    if (mobileNumber.length !== 10) {
        input.setCustomValidity("Mobile number must be exactly 10 digits.");
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        input.reportValidity();
        document.querySelector('button[type=submit]').setAttribute('disabled', true);
        return false;
    } else {
        // Check if it starts with valid digits (6, 7, 8, 9)
        if (!/^[6-9]/.test(mobileNumber)) {
            input.setCustomValidity("Mobile number must start with 6, 7, 8, or 9.");
            input.reportValidity();
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            document.querySelector('button[type=submit]').setAttribute('disabled', true);
            return false;
        }

        input.setCustomValidity(""); // Clear any previous custom error
        input.reportValidity();
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
        document.querySelector('button[type=submit]').removeAttribute('disabled');
        return true;
    }
}

// Example usage with event listener
document.addEventListener('DOMContentLoaded', function() {
    const aadhaarInput = document.getElementById('aadhaar-no');
    const mobileInput = document.getElementById('mobile-no');
    
    if (aadhaarInput) {
        aadhaarInput.addEventListener('input', function() {
            validateAndFormatAadhar(this);
        });
    }
    
    if (mobileInput) {
        mobileInput.addEventListener('input', function() {
            validateAndFormatMobile(this);
        });
    }
});