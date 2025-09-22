@extends('layouts.main')

@section('title', 'Demographic Update Details')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        Demographic Update Details
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">View demographic update request information</p>
                </div>
                <div class="mt-4 flex flex-col sm:flex-row sm:ml-4 sm:mt-0 space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.demographicUpdate') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        <i class="fas fa-list mr-2"></i>
                        Back to List
                    </a>
                    <a href="{{ route('admin.demographicUpdate.edit', $demographicUpdate->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                    <a href="{{ route('admin.demographicUpdate.finger', $demographicUpdate->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-fingerprint mr-2"></i>
                        View Finger (Single)
                    </a>
                    <a href="{{ route('admin.demographicUpdate.fingerall', $demographicUpdate->id) }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                        <i class="fas fa-fingerprint mr-2"></i>
                        View Finger (All)
                    </a>

                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Request #{{ $demographicUpdate->id }}</h3>
                </div>

                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Applicant</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Full Name</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->full_name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Local Name</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->fullnameinlocal }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Gender</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->gender ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">DOB</label>
                                    <p class="text-base text-gray-900">
                                        {{ $demographicUpdate->dob ? \Carbon\Carbon::parse($demographicUpdate->dob)->format('d/m/Y') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Request</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Purpose</label>
                                    <p class="text-base text-gray-900">
                                        {{ $demographicUpdate->demographic_purpose_display_name ?? $demographicUpdate->purpose_display_name }}
                                    </p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">New Data</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->new_data ?? 'N/A' }}</p>
                                </div>
                                @if ($demographicUpdate->full_name_in_local)
                                    <div>
                                        <label class="text-sm font-medium text-gray-500">Full Name in Local</label>
                                        <p class="text-base text-gray-900">{{ $demographicUpdate->full_name_in_local ?? 'N/A' }}</p>
                                    </div>
                                @endif
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Document Name</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->document_name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Local Language</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->local_language_id ?? 'N/A' }}
                                    </p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Address</label>
                                    <p class="text-base text-gray-900 whitespace-pre-line">
                                        {{ $demographicUpdate->address ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Contact</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Mobile</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->mobile_no }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Email</label>
                                    <p class="text-base text-gray-900">{{ $demographicUpdate->email ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Status</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Status</label>
                                    <div class="mt-1">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if ($demographicUpdate->status == '0') bg-yellow-100 text-yellow-800
                                            @elseif($demographicUpdate->status == '1') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            @if ($demographicUpdate->status == '0')
                                                Pending
                                            @elseif($demographicUpdate->status == '1')
                                                Approved
                                            @else
                                                Rejected
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Applied By</label>
                                    <p class="text-base text-gray-900">
                                        {{ $demographicUpdate->appliedByUser->name ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Applied Date</label>
                                    <p class="text-base text-gray-900">
                                        {{ $demographicUpdate->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                @if ($demographicUpdate->status_update_date)
                                    <div>
                                        <label class="text-sm font-medium text-gray-500">Last Updated</label>
                                        <p class="text-base text-gray-900">
                                            {{ \Carbon\Carbon::parse($demographicUpdate->status_update_date)->format('M d, Y H:i') }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Documents</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-gray-500">POA</label>
                                @if ($demographicUpdate->poa)
                                    <div class="mt-2 space-y-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'poa']) }}"
                                                target="_blank"
                                                class="inline-flex items-center px-3 py-1 text-xs rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">View</a>
                                            <a href="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'poa']) }}?download=1"
                                                class="inline-flex items-center px-3 py-1 text-xs rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Download</a>
                                        </div>
                                        @php $ext = strtolower(pathinfo($demographicUpdate->poa, PATHINFO_EXTENSION)); @endphp
                                        @if ($ext === 'pdf')
                                            <iframe
                                                src="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'poa']) }}"
                                                class="w-full h-64 border rounded"></iframe>
                                        @else
                                            <img src="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'poa']) }}"
                                                alt="POA" class="w-64 h-auto border rounded">
                                        @endif
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No POA uploaded</p>
                                @endif
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Photo</label>
                                @if ($demographicUpdate->photo)
                                    <div class="mt-2 space-y-2">
                                        <a href="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'photo']) }}"
                                            target="_blank"
                                            class="inline-flex items-center px-3 py-1 text-xs rounded bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 hover:bg-indigo-100">View</a>
                                        <a href="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'photo']) }}?download=1"
                                            class="inline-flex items-center px-3 py-1 text-xs rounded bg-gray-50 text-gray-700 ring-1 ring-gray-200 hover:bg-gray-100">Download</a>
                                        <div>
                                            <img src="{{ route('admin.demographicUpdate.file', ['id' => $demographicUpdate->id, 'field' => 'photo']) }}"
                                                alt="Photo" class="w-32 h-32 object-cover rounded-lg border shadow-sm">
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No Photo uploaded</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.demographicUpdate') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Back
                            to List</a>
                        @if ($demographicUpdate->status == '0')
                            <a href="{{ route('admin.demographicUpdate.edit', $demographicUpdate->id) }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Edit
                                Request</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
