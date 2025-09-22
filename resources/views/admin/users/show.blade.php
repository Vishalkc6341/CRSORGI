@extends('layouts.main')

@section('title', 'User Details')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle h-5 w-5 text-green-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </h3>
                </div>
            </div>
        </div>
        @endif

        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-4">
                        <li>
                            <div>
                                <a href="{{ route('admin.users') }}" class="text-gray-400 hover:text-gray-500">
                                    <i class="fas fa-home h-5 w-5"></i>
                                    <span class="sr-only">Users</span>
                                </a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right h-5 w-5 flex-shrink-0 text-gray-300"></i>
                                <a href="{{ route('admin.users') }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">Users</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right h-5 w-5 flex-shrink-0 text-gray-300"></i>
                                <span class="ml-4 text-sm font-medium text-gray-500">User Details</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="mt-2 text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="fas fa-user mr-2"></i>User Details: {{ $user->name }}
                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                <a href="{{ route('admin.users.edit', $user->id) }}" 
                   class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    <i class="fas fa-edit mr-2"></i>Edit User
                </a>
                <a href="{{ route('admin.users') }}" 
                   class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Users
                </a>
            </div>
        </div>

        <!-- User Details -->
        <div class="mt-6 bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <!-- Basic Information -->
                    <div class="sm:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-indigo-600"></i>Basic Information
                        </h3>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-user mr-2"></i>Name
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $user->name }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-phone mr-2"></i>Mobile
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->mobile }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-key mr-2"></i>Password
                        </dt>
                        <dd class="mt-1 flex items-center">
                            <input type="password" 
                                   id="userPassword" 
                                   value="{{ $user->visible_password }}" 
                                   readonly 
                                   class="text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-md px-3 py-1 mr-2 flex-1">
                            <button onclick="togglePassword()" 
                                    class="text-gray-400 hover:text-gray-600 focus:outline-none">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                            <button onclick="copyToClipboard('userPassword')" 
                                    class="ml-2 text-indigo-600 hover:text-indigo-800 focus:outline-none" 
                                    title="Copy Password">
                                <i class="fas fa-copy"></i>
                            </button>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-user-tag mr-2"></i>Role
                        </dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 capitalize">
                                {{ $user->role }}
                            </span>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-toggle-on mr-2"></i>Status
                        </dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $user->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i class="fas {{ $user->status ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                {{ $user->status ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-wallet mr-2"></i>Balance
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 font-semibold text-green-600">
                            ₹{{ number_format($user->balance ?? 0, 2) }}
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>State
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->userDetails->state ?? 'N/A' }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-city mr-2"></i>City
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->userDetails->city ?? 'N/A' }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-calendar-plus mr-2"></i>Created At
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-calendar-edit mr-2"></i>Updated At
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</dd>
                    </div>
                    
                    @if($user->creator)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 flex items-center">
                            <i class="fas fa-user-plus mr-2"></i>Created By
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->creator->name }} ({{ $user->created_by_role }})</dd>
                    </div>
                    @endif
                </div>
                
                <!-- Copy All Details Button -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Share User Details</h3>
                            <p class="text-sm text-gray-500">Copy all user details to share with the user</p>
                        </div>
                        <div class="mt-4 sm:mt-0">
                            <button onclick="copyAllDetails()" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <i class="fas fa-copy mr-2"></i>Copy All Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('userPassword');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    element.select();
    element.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        document.execCommand('copy');
        showNotification('Copied to clipboard!', 'success');
    } catch (err) {
        // Fallback for modern browsers
        navigator.clipboard.writeText(element.value).then(function() {
            showNotification('Copied to clipboard!', 'success');
        }, function(err) {
            showNotification('Failed to copy to clipboard', 'error');
        });
    }
}

function copyAllDetails() {
    const userData = {
        name: '{{ $user->name }}',
        email: '{{ $user->email }}',
        mobile: '{{ $user->mobile }}',
        password: '{{ $user->visible_password }}',
        role: '{{ $user->role }}',
        status: '{{ $user->status ? "Active" : "Inactive" }}',
        balance: '₹{{ number_format($user->balance ?? 0, 2) }}',
        state: '{{ $user->userDetails->state ?? "N/A" }}',
        city: '{{ $user->userDetails->city ?? "N/A" }}',
        created_at: '{{ $user->created_at->format("M d, Y H:i") }}',
        @if($user->creator)
        created_by: '{{ $user->creator->name }} ({{ $user->created_by_role }})'
        @endif
    };
    
    let detailsText = `User Details\n`;
    detailsText += `================\n\n`;
    detailsText += `Name: ${userData.name}\n`;
    detailsText += `Email: ${userData.email}\n`;
    detailsText += `Mobile: ${userData.mobile}\n`;
    detailsText += `Password: ${userData.password}\n`;
    detailsText += `Role: ${userData.role}\n`;
    detailsText += `Status: ${userData.status}\n`;
    detailsText += `Balance: ${userData.balance}\n`;
    detailsText += `State: ${userData.state}\n`;
    detailsText += `City: ${userData.city}\n`;
    detailsText += `Created At: ${userData.created_at}\n`;
    @if($user->creator)
    detailsText += `Created By: ${userData.created_by}\n`;
    @endif
    
    // Create a temporary textarea element
    const textarea = document.createElement('textarea');
    textarea.value = detailsText;
    document.body.appendChild(textarea);
    textarea.select();
    textarea.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        document.execCommand('copy');
        showNotification('All user details copied to clipboard!', 'success');
    } catch (err) {
        // Fallback for modern browsers
        navigator.clipboard.writeText(detailsText).then(function() {
            showNotification('All user details copied to clipboard!', 'success');
        }, function(err) {
            showNotification('Failed to copy to clipboard', 'error');
        });
    }
    
    document.body.removeChild(textarea);
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-md shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            ${message}
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}
</script>
@endsection
