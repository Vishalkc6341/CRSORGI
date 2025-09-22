@extends('layouts.main')

@section('title', 'Rejected Data Report')

@section('content')
<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                    Rejected Data Report
                </h2>
                <p class="mt-1 sm:mt-2 text-sm text-gray-500">All rejected requests with reasons</p>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                <a href="{{ route('admin.report.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500">
                    <svg class="-ml-0.5 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Back to Reports
                </a>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        Total Rejected Requests: {{ number_format($totalRejected) }}
                    </h3>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-4 py-5 sm:p-6">
                <form method="GET" class="space-y-4">
                    <!-- Row 1 -->
                    <div class="sm:flex sm:items-end sm:space-x-4">
                        <div class="flex-1">
                            <label for="search" class="block text-xs text-gray-500">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" name="search" id="search" value="{{ request('search') }}"
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    placeholder="Search by name, Aadhar, mobile, or email...">
                            </div>
                        </div>
                        <div class="mt-4 sm:mt-0 sm:w-64">
                            <label for="purpose" class="block text-xs text-gray-500">Purpose</label>
                            <select id="purpose" name="purpose" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="">All Purposes</option>
                                <option value="1" {{ request('purpose') == '1' ? 'selected' : '' }}>Mobile Number Update</option>
                                <option value="2" {{ request('purpose') == '2' ? 'selected' : '' }}>Email ID Update</option>
                                <option value="3" {{ request('purpose') == '3' ? 'selected' : '' }}>Both Email and Mobile Update</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="sm:flex sm:items-end sm:space-x-4">
                        <div class="sm:w-48">
                            <label for="from_date" class="block text-xs text-gray-500">From date</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div class="mt-4 sm:mt-0 sm:w-48">
                            <label for="to_date" class="block text-xs text-gray-500">End date</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div class="mt-4 sm:mt-0 sm:flex-1">
                            <label for="operator_id" class="block text-xs text-gray-500">Operator</label>
                            <select name="operator_id" id="operator_id" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="">All Operators</option>
                                @isset($operators)
                                    @foreach($operators as $op)
                                        <option value="{{ $op->id }}" {{ request('operator_id') == $op->id ? 'selected' : '' }}>{{ $op->name }}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        <div class="mt-4 sm:mt-0 flex space-x-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Search
                            </button>
                            <a href="{{ route('admin.report.rejected') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            @if($rejectedData->count() > 0)
                <ul class="divide-y divide-gray-200">
                    @foreach($rejectedData as $request)
                    <li>
                        <div class="px-4 py-4 flex items-center justify-between hover:bg-gray-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-gray-900">{{ $request->full_name }}</p>
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            {{ $request->purpose_display_name }}
                                        </span>
                                    </div>
                                    <div class="mt-1 text-sm text-gray-500">
                                        <p>Aadhar: {{ $request->aadhaar_no }} | Mobile: {{ $request->mobile_no ?? 'N/A' }} | Email: {{ $request->email ?? 'N/A' }}</p>
                                        <p>Applied by: {{ $request->appliedByUser->name ?? 'Unknown' }} | Rejected on: {{ $request->status_update_date ? \Carbon\Carbon::parse($request->status_update_date)->format('M d, Y H:i') : 'N/A' }}</p>
                                        @if($request->statusUpdateBy)
                                        <p>Rejected by: {{ $request->statusUpdateBy->name ?? 'Unknown' }}</p>
                                        @endif
                                        @if($request->reason)
                                        <p class="text-red-600 font-medium">Reason: {{ $request->reason }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.mobileUpdate.show', $request->id) }}"
                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    View
                                </a>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                
                <!-- Pagination -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    {{ $rejectedData->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No rejected requests</h3>
                    <p class="mt-1 text-sm text-gray-500">There are currently no rejected requests to display.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
