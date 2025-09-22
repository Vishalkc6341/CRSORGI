@extends('layouts.main')

@section('title', 'Edit Service Status')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="min-w-0 flex-1">
                    <h2 class="text-3xl font-bold leading-7 text-gray-900 sm:truncate sm:text-4xl sm:tracking-tight">
                        Edit Service Status
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">Update service status: {{ $serviceStatus->title }}</p>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                    <a href="{{ route('admin.serviceStatus.index') }}"
                        class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                                clip-rule="evenodd" />
                        </svg>
                        Back to Services
                    </a>
                    <a href="{{ route('admin.serviceStatus.create') }}"
                        class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Add New Service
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
                    <h3 class="text-lg font-medium text-gray-900">Service Status Information</h3>
                    <p class="mt-1 text-sm text-gray-500">Update the details below to modify this service status</p>
                </div>

                <form method="POST" action="{{ route('admin.serviceStatus.update', $serviceStatus) }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="p-6 space-y-6">
                        <!-- Basic Information Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Basic Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Service Title
                                        *</label>
                                    <input type="text" id="title" name="title"
                                        value="{{ old('title', $serviceStatus->title) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror"
                                        readonly>
                                    @error('title')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug
                                        (Auto-generated)</label>
                                    <input type="text" id="slug" name="slug"
                                        value="{{ old('slug', $serviceStatus->slug) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                        readonly>
                                    <p class="mt-1 text-xs text-gray-500">This will be auto-generated from the title</p>
                                </div>
                            </div>
                        </div>

                        <!-- Alert Section -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <!--    <h4 class="text-md font-semibold text-gray-800 mb-4">Alert Settings</h4>-->
                            <!--    <div class="space-y-4">-->
                            <!--        <div class="flex items-center">-->
                            <input type="hidden" name="alert_status" value="0">
                            <input type="checkbox" id="alert_status" name="alert_status" value="1"
                                {{ old('alert_status', $serviceStatus->alert_status) ? 'checked' : '' }}
                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="alert_status" class="ml-2 block text-sm text-gray-900">
                                Enable Alert
                            </label>
                            <!--        </div>-->

                            <div>
                                <label for="alert" class="block text-sm font-medium text-gray-700 mb-2">Alert Message
                                    (English)</label>
                                <textarea id="alert" name="alert" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('alert') border-red-500 @enderror"
                                    placeholder="Enter alert message in English">{{ old('alert', $serviceStatus->alert) }}</textarea>
                                @error('alert')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="hindi_alert" class="block text-sm font-medium text-gray-700 mb-2">Alert Message
                                    (Hindi)</label>
                                <textarea id="hindi_alert" name="hindi_alert" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('hindi_alert') border-red-500 @enderror"
                                    placeholder="Enter alert message in Hindi">{{ old('hindi_alert', $serviceStatus->hindi_alert) }}</textarea>
                                @error('hindi_alert')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Header Slider Section -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Header Slider</h4>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="hidden" name="header_slider_status" value="0">
                                <input type="checkbox" id="header_slider_status" name="header_slider_status"
                                    value="1"
                                    {{ old('header_slider_status', $serviceStatus->header_slider_status) ? 'checked' : '' }}
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="header_slider_status" class="ml-2 block text-sm text-gray-900">
                                    Enable Header Slider
                                </label>
                            </div>

                            <div>
                                <label for="header_slider" class="block text-sm font-medium text-gray-700 mb-2">Header
                                    Slider Text</label>
                                <textarea id="header_slider" name="header_slider" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline_none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('header_slider') border-red-500 @enderror"
                                    placeholder="Enter header slider text content">{{ old('header_slider', $serviceStatus->header_slider) }}</textarea>
                                @error('header_slider')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Main Slider Section -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Main Slider</h4>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="hidden" name="slider_status" value="0">
                                <input type="checkbox" id="slider_status" name="slider_status" value="1"
                                    {{ old('slider_status', $serviceStatus->slider_status) ? 'checked' : '' }}
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="slider_status" class="ml-2 block text-sm text-gray-900">
                                    Enable Main Slider
                                </label>
                            </div>

                            <div>
                                <label for="slider" class="block text-sm font-medium text-gray-700 mb-2">Main Slider
                                    Text (English)</label>
                                <textarea id="slider" name="slider" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('slider') border-red-500 @enderror"
                                    placeholder="Enter main slider text content in English">{{ old('slider', $serviceStatus->slider) }}</textarea>
                                @error('slider')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="hindi_slider" class="block text-sm font-medium text-gray-700 mb-2">Main Slider
                                    Text (Hindi)</label>
                                <textarea id="hindi_slider" name="hindi_slider" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('hindi_slider') border-red-500 @enderror"
                                    placeholder="Enter main slider text content in Hindi">{{ old('hindi_slider', $serviceStatus->hindi_slider) }}</textarea>
                                @error('hindi_slider')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Section -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Service Pricing</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="present_amount" class="block text-sm font-medium text-gray-700 mb-2">Service
                                    Price (₹)
                                    *</label>
                                <input type="number" id="present_amount" name="present_amount"
                                    value="{{ old('present_amount', $serviceStatus->present_amount) }}" step="0.01"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('present_amount') border-red-500 @enderror"
                                    required>
                                @error('present_amount')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Current price for this service</p>
                            </div>
                            <div>
                                <label for="old_amount" class="block text-sm font-medium text-gray-700 mb-2">Previous
                                    Price (₹)</label>
                                <input type="number" id="old_amount" name="old_amount"
                                    value="{{ old('old_amount', $serviceStatus->old_amount) }}" step="0.01"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                                    readonly>
                                <p class="mt-1 text-xs text-gray-500">Previous price (automatically updated when
                                    you
                                    change the current price)</p>
                                @if ($serviceStatus->hasAmountChanged())
                                    <p class="mt-1 text-xs text-orange-600 font-medium">Price has been updated from
                                        {{ $serviceStatus->formatted_old_amount }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.serviceStatus.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </a>
                    <!--<button type="button" onclick="deleteService({{ $serviceStatus->id }})"-->
                    <!--        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">-->
                    <!--    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
                    <!--        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />-->
                    <!--    </svg>-->
                    <!--    Delete Service-->
                    <!--</button>-->
                </div>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    Update Service Status
                </button>
            </div>
            </form>
        </div>
    </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-2">Delete Service Status</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">Are you sure you want to delete this service status? This action
                        cannot be undone.</p>
                </div>
                <div class="items-center px-4 py-3">
                    <button id="confirmDelete"
                        class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Delete
                    </button>
                    <button onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-24 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function() {
            const title = this.value;
            const slug = title
                .toLowerCase()
                .replace(/[^a-z0-9 -]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
                .trim('-'); // Remove leading/trailing hyphens

            document.getElementById('slug').value = slug;
        });

        // Delete service
        let serviceToDelete = null;

        function deleteService(serviceId) {
            serviceToDelete = serviceId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            serviceToDelete = null;
        }

        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (serviceToDelete) {
                // Create a form and submit it
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/serviceStatus/${serviceToDelete}`;

                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';

                const tokenField = document.createElement('input');
                tokenField.type = 'hidden';
                tokenField.name = '_token';
                tokenField.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                form.appendChild(methodField);
                form.appendChild(tokenField);
                document.body.appendChild(form);
                form.submit();
            }
        });
    </script>
@endsection
