@extends('layouts.main')

@section('title', 'Help & Support')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    Help & Support
                </h2>
            </div>
        </div>

        <div class="mt-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Frequently Asked Questions</h3>
                    <div class="mt-5 space-y-4">
                        <div>
                            <h4 class="text-md font-medium text-gray-900">How do I update my profile?</h4>
                            <p class="mt-1 text-sm text-gray-600">You can update your profile information by clicking on the Profile link in the sidebar.</p>
                        </div>
                        <div>
                            <h4 class="text-md font-medium text-gray-900">How do I change my password?</h4>
                            <p class="mt-1 text-sm text-gray-600">Password changes can be made through your account settings in the profile section.</p>
                        </div>
                        <div>
                            <h4 class="text-md font-medium text-gray-900">Who can I contact for support?</h4>
                            <p class="mt-1 text-sm text-gray-600">For technical support, please contact your system administrator or IT department.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
