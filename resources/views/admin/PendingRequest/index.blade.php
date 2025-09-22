@extends('layouts.main')

@section('title', 'Mobile Update Requests')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        @if (request('purpose') == '1')
                            Mobile Update Requests
                        @elseif(request('purpose') == '2')
                            Email Update Requests
                        @elseif(request('purpose') == '3')
                            Mobile and Email Update Requests
                        @else
                            Mobile Update Requests
                        @endif
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">View and manage all mobile update requests</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.mobileUpdate.create') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <i class="fas fa-plus -ml-0.5 mr-2 h-5 w-5"></i>
                        New Request
                    </a>
                    <button onclick="refreshData()"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <i class="fas fa-sync-alt -ml-0.5 mr-2 h-5 w-5"></i>
                        Refresh
                    </button>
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

            <!-- Search and Filter Section -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Search & Filter</h3>
                </div>
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.pendingRequest.index') }}"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Search by name, aadhaar, mobile..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Status</option>
                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Approved</option>
                                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div>
                            <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                            <select id="purpose" name="purpose"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Purposes</option>
                                <option value="1" {{ request('purpose') == '1' ? 'selected' : '' }}>Mobile Update
                                </option>
                                <option value="2" {{ request('purpose') == '2' ? 'selected' : '' }}>Email Update
                                </option>
                                <option value="3" {{ request('purpose') == '3' ? 'selected' : '' }}>Mobile and Email
                                    Update</option>
                            </select>
                        </div>
                        <div class="flex items-end space-x-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <i class="fas fa-search mr-1"></i>Search
                            </button>
                            @if (request()->hasAny(['search', 'status', 'purpose']))
                                <a href="{{ route('admin.pendingRequest.index') }}"
                                    class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 text-center">
                                    <i class="fas fa-times mr-1"></i>Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Active Filters Indicator -->
            @if (request()->hasAny(['search', 'status', 'purpose']))
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-filter text-blue-500 mr-2"></i>
                            <span class="text-sm font-medium text-blue-800">Active Filters:</span>
                        </div>
                        <a href="{{ route('admin.pendingRequest.index') }}"
                            class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-times mr-1"></i>Clear All
                        </a>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @if (request('search'))
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Search: "{{ request('search') }}"
                            </span>
                        @endif
                        @if (request('status'))
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Status:
                                {{ request('status') == '0' ? 'Pending' : (request('status') == '1' ? 'Approved' : 'Rejected') }}
                            </span>
                        @endif
                        @if (request('purpose'))
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Purpose:
                                {{ request('purpose') == '1' ? 'Mobile Update' : (request('purpose') == '2' ? 'Email Update' : 'Mobile and Email Update') }}
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-file-alt h-6 w-6 text-gray-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Requests</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $totalRequests ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock h-6 w-6 text-yellow-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $pendingRequests ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle h-6 w-6 text-green-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Approved</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $approvedRequests ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle h-6 w-6 text-red-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Rejected</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $rejectedRequests ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Mobile Update Requests</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">List of all mobile update requests</p>
                </div>

                @if (isset($mobileUpdates) && $mobileUpdates->count() > 0)
                    <!-- Mobile Card View -->
                    <div class="block sm:hidden space-y-4">
                        @foreach ($mobileUpdates as $request)
                            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div
                                                class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <span class="text-sm font-medium text-indigo-600">
                                                    {{ substr($request->full_name, 0, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <a href="{{ route('admin.mobileUpdate.show', $request->id) }}"
                                                class="text-sm font-medium text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                                {{ $request->full_name }}
                                            </a>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if ($request->status == '0') bg-yellow-100 text-yellow-800
                                                @elseif($request->status == '1') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800 @endif">
                                                @if ($request->status == '0')
                                                    Pending
                                                @elseif($request->status == '1')
                                                    Approved
                                                @else
                                                    Rejected
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2 mb-4">
                                    <p class="text-xs text-gray-500">
                                        <span class="font-medium">Aadhaar:</span> {{ $request->aadhaar_no }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <span class="font-medium">Mobile:</span> {{ $request->mobile_no ?? 'N/A' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <span class="font-medium">Purpose:</span>
                                            {{ match((int) $request->purpose_id) { 1 => 'Mobile Number Update', 2 => 'Email ID Update', 3 => 'Both Email and Mobile Update', default => 'N/A' } }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Applied: {{ $request->created_at->format('M d, Y H:i') }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.mobileUpdate.show', $request->id) }}"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if ($request->status == '0')
                                            <a href="{{ route('admin.mobileUpdate.edit', $request->id) }}"
                                                class="inline-flex items-center justify-center w-8 h-8 bg-yellow-50 text-yellow-600 hover:bg-yellow-100 rounded-md">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="{{ route('admin.mobileUpdate.finger', $request->id) }}"
                                                class="inline-flex items-center justify-center w-8 h-8 bg-purple-50 text-purple-600 hover:bg-purple-100 rounded-md">
                                                <i class="fas fa-fingerprint"></i>
                                            </a>
                                            <a href="{{ route('admin.mobileUpdate.fingerall', $request->id) }}"
                                                class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md">
                                                <i class="fas fa-fingerprint"></i>
                                            </a>


                                            <button onclick="deleteRequest({{ $request->id }})"
                                                class="inline-flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 hover:bg-red-100 rounded-md">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-gray-400 text-xs">
                                                @if ($request->status == '1')
                                                    <i class="fas fa-check-circle"></i> Approved
                                                @else
                                                    <i class="fas fa-times-circle"></i> Rejected
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name</th>
                                    {{-- <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aadhaar</th> --}}

                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Purpose</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Applied By</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Applied</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($mobileUpdates as $request)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div
                                                        class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                                        <span class="text-sm font-medium text-indigo-600">
                                                            {{ substr($request->full_name, 0, 2) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <a href="{{ route('admin.mobileUpdate.show', $request->id) }}"
                                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-900 cursor-pointer">
                                                        {{ $request->full_name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        {{-- <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $request->aadhaar_no }}</td> --}}

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ match((int) $request->purpose_id) { 1 => 'Mobile Number Update', 2 => 'Email ID Update', 3 => 'Both Email and Mobile Update', default => 'N/A' } }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if ($request->status == '0') bg-yellow-100 text-yellow-800
                                                @elseif($request->status == '1') bg-green-100 text-green-800
                                                @else bg-red-100 text-red-800 @endif">
                                                @if ($request->status == '0')
                                                    Pending
                                                @elseif($request->status == '1')
                                                    Approved
                                                @else
                                                    Rejected
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $request->appliedByUser->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $request->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.mobileUpdate.show', $request->id) }}"
                                                    class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if ($request->status == '0')
                                                    <a href="{{ route('admin.mobileUpdate.edit', $request->id) }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 bg-yellow-50 text-yellow-600 hover:bg-yellow-100 rounded-md">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.mobileUpdate.finger', $request->id) }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 bg-purple-50 text-purple-600 hover:bg-purple-100 rounded-md">
                                                        <i class="fas fa-fingerprint"></i>
                                                    </a>
                                                    <a href="{{ route('admin.mobileUpdate.fingerall', $request->id) }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md">
                                                        <i class="fas fa-fingerprint"></i>
                                                    </a>

                                                    <button onclick="deleteRequest({{ $request->id }})"
                                                        class="inline-flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 hover:bg-red-100 rounded-md">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @else
                                                    <span class="text-gray-400 text-xs">
                                                        @if ($request->status == '1')
                                                            <i class="fas fa-check-circle"></i> Approved
                                                        @else
                                                            <i class="fas fa-times-circle"></i> Rejected
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                        <div class="flex-1 flex justify-between sm:hidden">
                            {{ $mobileUpdates->links() }}
                        </div>
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Showing {{ $mobileUpdates->firstItem() }} to {{ $mobileUpdates->lastItem() }} of
                                    {{ $mobileUpdates->total() }} results
                                </p>
                            </div>
                            <div>
                                {{ $mobileUpdates->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-file-alt mx-auto h-12 w-12 text-gray-400"></i>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No requests found</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new mobile update request.</p>
                        <div class="mt-6">
                            <a href="{{ route('admin.mobileUpdate.create') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <i class="fas fa-plus -ml-1 mr-2 h-5 w-5"></i>
                                New Request
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>



    <script>
        function refreshData() {
            window.location.reload();
        }


        function updateStatus(id, status) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to update the status?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, update it'
            }).then((result) => {
                if (!result.isConfirmed) return;
                fetch(`/admin/mobileUpdate/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Updated', text: data.message || 'Status updated.' })
                            .then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Error updating status' });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Error updating status' });
                });
            });
        }

        function deleteRequest(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it'
            }).then((result) => {
                if (!result.isConfirmed) return;
                fetch(`/admin/mobileUpdate/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Deleted', text: data.message || 'Request deleted.' })
                            .then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Error deleting request' });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Error deleting request' });
                });
            });
        }

        // Close modal when clicking outside
        document.getElementById('detailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection
