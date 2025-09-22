@extends('layouts.main')

@section('title', 'Assign Work')

@section('content')
<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                    @if($operator)
                        Assign Work to {{ $operator->name }}
                    @else
                        Assign Work
                    @endif
                </h2>
                <p class="mt-1 sm:mt-2 text-sm text-gray-500">
                    @if($operator)
                        Select data to assign to {{ $operator->name }}
                    @else
                        Select operator and data to assign
                    @endif
                </p>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                <a href="{{ route('admin.assignWork.index') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    <i class="fas fa-arrow-left -ml-0.5 mr-2 h-5 w-5"></i>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle h-5 w-5 text-green-400"></i>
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
                        <i class="fas fa-times-circle h-5 w-5 text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.assignWork.store') }}" class="space-y-6">
            @csrf
            
            <!-- Operator Selection -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Select Operator</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="assign_to" class="block text-sm font-medium text-gray-700 mb-2">Operator *</label>
                        <select name="assign_to" id="assign_to" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @if($operator)
                                <option value="{{ $operator->id }}" selected>
                                    {{ $operator->name }} ({{ $operator->email }})
                                </option>
                            @else
                                <option value="">Select Operator</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <input type="text" name="notes" id="notes" 
                               value="{{ old('notes', $existingAssignment->notes ?? '') }}"
                               placeholder="Add notes for this assignment..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Mobile Update Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Mobile Update Requests</h3>
                    <span class="text-sm text-gray-500">{{ $mobileUpdates->count() }} items</span>
                </div>
                
                @if($mobileUpdates->count() > 0)
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="select_all_mobile" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm font-medium text-gray-700">Select All Mobile Updates</span>
                        </label>
                    </div>
                    
                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-md">
                        <div class="p-4 space-y-2">
                            @foreach($mobileUpdates as $update)
                                <label class="flex items-center p-2 hover:bg-gray-50 rounded">
                                    <input type="checkbox" name="mobile_update_ids[]" value="{{ $update->id }}" 
                                           class="mobile-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                           {{ ($existingAssignment && in_array($update->id, $existingAssignment->mobile_update_ids ?? [])) ? 'checked' : '' }}>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900">{{ $update->full_name }}</div>
                                        <div class="text-sm text-gray-500">
                                            Aadhaar: {{ $update->aadhaar_no }} | 
                                            Mobile: {{ $update->mobile_no ?? 'N/A' }} | 
                                            Status: {{ $update->status == '0' ? 'Pending' : ($update->status == '1' ? 'Approved' : 'Rejected') }}
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <i class="fas fa-info-circle text-gray-400 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-500">No mobile update requests available.</p>
                        <p class="text-xs text-gray-400 mt-1">All mobile update requests may have been assigned to other operators.</p>
                    </div>
                @endif
            </div>

            <!-- Email Update Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Email Update Requests</h3>
                    <span class="text-sm text-gray-500">{{ $emailUpdates->count() }} items</span>
                </div>
                
                @if($emailUpdates->count() > 0)
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="select_all_email" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm font-medium text-gray-700">Select All Email Updates</span>
                        </label>
                    </div>
                    
                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-md">
                        <div class="p-4 space-y-2">
                            @foreach($emailUpdates as $update)
                                <label class="flex items-center p-2 hover:bg-gray-50 rounded">
                                    <input type="checkbox" name="email_update_ids[]" value="{{ $update->id }}" 
                                           class="email-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                           {{ ($existingAssignment && in_array($update->id, $existingAssignment->email_update_ids ?? [])) ? 'checked' : '' }}>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900">{{ $update->full_name }}</div>
                                        <div class="text-sm text-gray-500">
                                            Aadhaar: {{ $update->aadhaar_no }} | 
                                            Email: {{ $update->email ?? 'N/A' }} | 
                                            Status: {{ $update->status == '0' ? 'Pending' : ($update->status == '1' ? 'Approved' : 'Rejected') }}
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <i class="fas fa-info-circle text-gray-400 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-500">No email update requests available.</p>
                        <p class="text-xs text-gray-400 mt-1">All email update requests may have been assigned to other operators.</p>
                    </div>
                @endif
            </div>

            <!-- Mobile & Email Update Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Mobile & Email Update Requests</h3>
                    <span class="text-sm text-gray-500">{{ $mobileEmailUpdates->count() }} items</span>
                </div>
                
                @if($mobileEmailUpdates->count() > 0)
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="select_all_mobile_email" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm font-medium text-gray-700">Select All Mobile & Email Updates</span>
                        </label>
                    </div>
                    
                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-md">
                        <div class="p-4 space-y-2">
                            @foreach($mobileEmailUpdates as $update)
                                <label class="flex items-center p-2 hover:bg-gray-50 rounded">
                                    <input type="checkbox" name="mobile_email_update_ids[]" value="{{ $update->id }}" 
                                           class="mobile-email-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                           {{ ($existingAssignment && in_array($update->id, $existingAssignment->mobile_email_update_ids ?? [])) ? 'checked' : '' }}>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900">{{ $update->full_name }}</div>
                                        <div class="text-sm text-gray-500">
                                            Aadhaar: {{ $update->aadhaar_no }} | 
                                            Mobile: {{ $update->mobile_no ?? 'N/A' }} | 
                                            Email: {{ $update->email ?? 'N/A' }} | 
                                            Status: {{ $update->status == '0' ? 'Pending' : ($update->status == '1' ? 'Approved' : 'Rejected') }}
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <i class="fas fa-info-circle text-gray-400 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-500">No mobile & email update requests available.</p>
                        <p class="text-xs text-gray-400 mt-1">All mobile & email update requests may have been assigned to other operators.</p>
                    </div>
                @endif
            </div>

            <!-- Manual Aadhar Section -->
            <!--<div class="bg-white shadow rounded-lg p-6">-->
            <!--    <div class="flex items-center justify-between mb-4">-->
            <!--        <h3 class="text-lg font-medium text-gray-900">Manual Aadhar PDF Print (using finger)</h3>-->
            <!--        <span class="text-sm text-gray-500">{{ $manualAadhar->count() }} items</span>-->
            <!--    </div>-->
                
            <!--    @if($manualAadhar->count() > 0)-->
            <!--        <div class="mb-4">-->
            <!--            <label class="flex items-center">-->
            <!--                <input type="checkbox" id="select_all_manual" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">-->
            <!--                <span class="ml-2 text-sm font-medium text-gray-700">Select All Manual Aadhar</span>-->
            <!--            </label>-->
            <!--        </div>-->
                    
            <!--        <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-md">-->
            <!--            <div class="p-4 space-y-2">-->
            <!--                @foreach($manualAadhar as $update)-->
            <!--                    <label class="flex items-center p-2 hover:bg-gray-50 rounded">-->
            <!--                        <input type="checkbox" name="manual_aadhar_ids[]" value="{{ $update->id }}" -->
            <!--                               class="manual-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"-->
            <!--                               {{ ($existingAssignment && in_array($update->id, $existingAssignment->manual_aadhar_ids ?? [])) ? 'checked' : '' }}>-->
            <!--                        <div class="ml-3 flex-1">-->
            <!--                            <div class="text-sm font-medium text-gray-900">{{ $update->full_name }}</div>-->
            <!--                            <div class="text-sm text-gray-500">-->
            <!--                                Aadhaar: {{ $update->aadhaar_no }} | -->
            <!--                                DOB: {{ $update->dob ?? 'N/A' }} | -->
            <!--                                Status: {{ $update->status == '0' ? 'Pending' : ($update->status == '1' ? 'Approved' : 'Rejected') }}-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </label>-->
            <!--                @endforeach-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    @else-->
            <!--        <div class="text-center py-8 bg-gray-50 rounded-lg">-->
            <!--            <i class="fas fa-info-circle text-gray-400 text-2xl mb-2"></i>-->
            <!--            <p class="text-sm text-gray-500">No manual aadhar requests available.</p>-->
            <!--            <p class="text-xs text-gray-400 mt-1">All manual aadhar requests may have been assigned to other operators.</p>-->
            <!--        </div>-->
            <!--    @endif-->
            <!--</div>-->

            <!-- Submit Button -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.assignWork.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="fas fa-save mr-2"></i>
                        @if($existingAssignment)
                            Update Assignment
                        @else
                            Assign Work
                        @endif
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Select All functionality
document.getElementById('select_all_mobile').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.mobile-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

document.getElementById('select_all_email').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.email-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

document.getElementById('select_all_mobile_email').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.mobile-email-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

document.getElementById('select_all_manual').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.manual-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const operator = document.getElementById('assign_to').value;
    const mobileChecked = document.querySelectorAll('.mobile-checkbox:checked').length;
    const emailChecked = document.querySelectorAll('.email-checkbox:checked').length;
    const mobileEmailChecked = document.querySelectorAll('.mobile-email-checkbox:checked').length;
    const manualChecked = document.querySelectorAll('.manual-checkbox:checked').length;
    
    if (!operator) {
        e.preventDefault();
        alert('Please select an operator.');
        return;
    }
    
    if (mobileChecked === 0 && emailChecked === 0 && mobileEmailChecked === 0 && manualChecked === 0) {
        e.preventDefault();
        alert('Please select at least one item to assign.');
        return;
    }
});
</script>
@endsection
