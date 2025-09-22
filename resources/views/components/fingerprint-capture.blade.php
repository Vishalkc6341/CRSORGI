@props([
    'fingerCount' => 5,
    'showImages' => true,
    'showButtons' => true,
    'buttonText' => 'Capture',
    'containerClass' => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4',
    'cardClass' => 'bg-white rounded-lg shadow-md p-4 text-center'
])

<div class="fingerprint-capture-container {{ $containerClass }}">
    @for($i = 1; $i <= $fingerCount; $i++)
        <div class="fingerprint-card {{ $cardClass }}" data-finger-id="{{ $i }}">
            @if($showImages)
                <div class="mb-3">
                    <img src="https://i.postimg.cc/bJNMpvJ8/AADHAR-FINGER-SETUP.gif" 
                         id="finger-{{ $i }}-image"
                         class="w-full h-32 object-cover rounded border">
                </div>
            @endif
            
            <input type="hidden" id="finger{{ $i }}" name="finger{{ $i }}" required>
            
            @if($showImages)
                <div class="mb-3">
                    <img src="assets/img/check.png" 
                         class="hidden w-16 h-16 mx-auto" 
                         id="finger-{{ $i }}-check" 
                         alt="Check">
                </div>
            @endif
            
            @if($showButtons)
                <button type="button" 
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 capture-btn"
                        data-finger-id="{{ $i }}" 
                        onclick="captureFingerprint({{ $i }})">
                    {{ $buttonText }} {{ $i }}
                </button>
            @endif
            
            <p id="finger-{{ $i }}-status" class="mt-2 text-sm font-medium"></p>
        </div>
    @endfor
</div>

<script>
function captureFingerprint(fingerId) {
    const button = document.querySelector(`button[data-finger-id="${fingerId}"]`);
    const statusElement = document.getElementById(`finger-${fingerId}-status`);
    const checkElement = document.getElementById(`finger-${fingerId}-check`);
    const imageElement = document.getElementById(`finger-${fingerId}-image`);
    const dataElement = document.getElementById(`finger${fingerId}`);
    
    // Show loading state
    const originalText = button.textContent;
    button.textContent = 'Capturing...';
    button.disabled = true;
    statusElement.textContent = 'Capturing...';
    statusElement.className = 'mt-2 text-sm font-medium text-blue-600';
    
    FingerprintHelper.capture(fingerId, function(result) {
        // Reset button
        button.textContent = originalText;
        button.disabled = false;
        
        if (result.error) {
            statusElement.textContent = 'Failed: ' + result.message;
            statusElement.className = 'mt-2 text-sm font-medium text-red-600';
            
            // Show error notification
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', 'Fingerprint capture failed: ' + result.message, 'error');
            } else {
                alert('Fingerprint capture failed: ' + result.message);
            }
        } else {
            // Update UI elements
            if (imageElement) {
                imageElement.src = 'data:image/bmp;base64,' + result.bmpBase64;
            }
            if (dataElement) {
                dataElement.value = result.templateBase64;
            }
            if (checkElement) {
                checkElement.classList.remove('hidden');
            }
            
            statusElement.textContent = 'Captured';
            statusElement.className = 'mt-2 text-sm font-medium text-green-600';
            button.classList.add('bg-green-500', 'hover:bg-green-600');
            button.textContent = '✓ Captured';
        }
    });
}
</script>
