@extends('layouts.main')

@section('title', 'My Assigned Work')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8">
                <div class="min-w-0 flex-1">
                    <h2
                        class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-7 text-gray-900 sm:truncate sm:tracking-tight">
                        My Assigned Work
                    </h2>
                    <p class="mt-1 sm:mt-2 text-sm text-gray-500">Review and process your assigned work items</p>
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

            @if ($assignments->count() > 0)
                <div class="space-y-6">
                    @foreach ($assignments as $assignment)
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900">
                                            Assignment #{{ $assignment->id }}
                                        </h3>
                                        <p class="text-sm text-gray-500">
                                            Assigned by {{ $assignment->assignBy->name }} on
                                            {{ $assignment->created_at->format('M d, Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if ($assignment->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($assignment->status == 'in_progress') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                @if ($assignment->notes)
                                    <div class="mb-4 p-3 bg-gray-50 rounded-md">
                                        <h4 class="text-sm font-medium text-gray-700 mb-1">Notes:</h4>
                                        <p class="text-sm text-gray-600">{{ $assignment->notes }}</p>
                                    </div>
                                @endif

                                <!-- Mobile Updates -->
                                @if ($assignment->mobile_update_ids && count($assignment->mobile_update_ids) > 0)
                                    <div class="mb-6">
                                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                            <i class="fas fa-mobile-alt mr-2 text-blue-600"></i>
                                            Mobile Updates ({{ count($assignment->mobile_update_ids) }})
                                        </h4>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Name</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Aadhaar</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Mobile</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Price</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Status</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200">
                                                    @foreach ($assignment->mobileUpdates() as $update)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                                                {{ $update->full_name }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->aadhaar_no }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->mobile_no ?? 'N/A' }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                ₹{{ $update->price }}</td>
                                                            <td class="px-4 py-3">
                                                                <span
                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if ($update->status == '0') bg-yellow-100 text-yellow-800
                                                                @elseif($update->status == '1') bg-green-100 text-green-800
                                                                @else bg-red-100 text-red-800 @endif">
                                                                    @if ($update->status == '0')
                                                                        Pending
                                                                    @elseif($update->status == '1')
                                                                        Approved
                                                                    @else
                                                                        Rejected
                                                                    @endif
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 text-sm font-medium">
                                                                <div class="flex space-x-2">
                                                                    <a href="{{ route('admin.mobileUpdate.show', $update->id) }}"
                                                                        class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    @if ($update->status == '0')
                                                                        <a href="{{ route('admin.mobileUpdate.edit', $update->id) }}"
                                                                            class="text-yellow-600 hover:text-yellow-900">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.finger', $update->id) }}"
                                                                            class="text-purple-600 hover:text-purple-900">
                                                                            <i class="fas fa-fingerprint"></i> finger
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.fingerall', $update->id) }}"
                                                                            class="text-blue-600 hover:text-blue-900">
                                                                            <i class="fas fa-fingerprint"></i> All fingers
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Email Updates -->
                                @if ($assignment->email_update_ids && count($assignment->email_update_ids) > 0)
                                    <div class="mb-6">
                                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                            <i class="fas fa-envelope mr-2 text-green-600"></i>
                                            Email Updates ({{ count($assignment->email_update_ids) }})
                                        </h4>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Name</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Aadhaar</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Email</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Price</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Status</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200">
                                                    @foreach ($assignment->emailUpdates() as $update)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                                                {{ $update->full_name }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->aadhaar_no }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->email ?? 'N/A' }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                ₹{{ $update->price }}</td>
                                                            <td class="px-4 py-3">
                                                                <span
                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if ($update->status == '0') bg-yellow-100 text-yellow-800
                                                                @elseif($update->status == '1') bg-green-100 text-green-800
                                                                @else bg-red-100 text-red-800 @endif">
                                                                    @if ($update->status == '0')
                                                                        Pending
                                                                    @elseif($update->status == '1')
                                                                        Approved
                                                                    @else
                                                                        Rejected
                                                                    @endif
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 text-sm font-medium">
                                                                <div class="flex space-x-2">
                                                                    <a href="{{ route('admin.mobileUpdate.show', $update->id) }}"
                                                                        class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    @if ($update->status == '0')
                                                                        <a href="{{ route('admin.mobileUpdate.edit', $update->id) }}"
                                                                            class="text-yellow-600 hover:text-yellow-900">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.finger', $update->id) }}"
                                                                            class="text-purple-600 hover:text-purple-900">
                                                                            <i class="fas fa-fingerprint"></i> finger
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.fingerall', $update->id) }}"
                                                                            class="text-blue-600 hover:text-blue-900">
                                                                            <i class="fas fa-fingerprint"></i> All fingers
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Mobile & Email Updates -->
                                @if ($assignment->mobile_email_update_ids && count($assignment->mobile_email_update_ids) > 0)
                                    <div class="mb-6">
                                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                            <i class="fas fa-mobile-alt mr-2 text-purple-600"></i>
                                            <i class="fas fa-envelope mr-1 text-purple-600"></i>
                                            Mobile & Email Updates ({{ count($assignment->mobile_email_update_ids) }})
                                        </h4>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Name</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Aadhaar</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Mobile</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Email</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Price</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Status</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200">
                                                    @foreach ($assignment->mobileEmailUpdates() as $update)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                                                {{ $update->full_name }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->aadhaar_no }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->mobile_no ?? 'N/A' }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->email ?? 'N/A' }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                ₹{{ $update->price }}</td>
                                                            <td class="px-4 py-3">
                                                                <span
                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if ($update->status == '0') bg-yellow-100 text-yellow-800
                                                                @elseif($update->status == '1') bg-green-100 text-green-800
                                                                @else bg-red-100 text-red-800 @endif">
                                                                    @if ($update->status == '0')
                                                                        Pending
                                                                    @elseif($update->status == '1')
                                                                        Approved
                                                                    @else
                                                                        Rejected
                                                                    @endif
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 text-sm font-medium">
                                                                <div class="flex space-x-2">
                                                                    <a href="{{ route('admin.mobileUpdate.show', $update->id) }}"
                                                                        class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    @if ($update->status == '0')
                                                                        <a href="{{ route('admin.mobileUpdate.edit', $update->id) }}"
                                                                            class="text-yellow-600 hover:text-yellow-900">
                                                                            <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.finger', $update->id) }}"
                                                                            class="text-purple-600 hover:text-purple-900">
                                                                            <i class="fas fa-fingerprint"></i> finger
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.fingerall', $update->id) }}"
                                                                            class="text-blue-600 hover:text-blue-900">
                                                                            <i class="fas fa-fingerprint"></i> All fingers
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Manual Aadhar -->
                                @if ($assignment->manual_aadhar_ids && count($assignment->manual_aadhar_ids) > 0)
                                    <div class="mb-6">
                                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                            <i class="fas fa-fingerprint mr-2 text-orange-600"></i>
                                            Manual Aadhar ({{ count($assignment->manual_aadhar_ids) }})
                                        </h4>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Name</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Aadhaar</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            DOB</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Price</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Status</th>
                                                        <th
                                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200">
                                                    @foreach ($assignment->manualAadhar() as $update)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                                                {{ $update->full_name }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->aadhaar_no }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                {{ $update->dob ?? 'N/A' }}</td>
                                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                                ₹{{ $update->price }}</td>
                                                            <td class="px-4 py-3">
                                                                <span
                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                                @if ($update->status == '0') bg-yellow-100 text-yellow-800
                                                                @elseif($update->status == '1') bg-green-100 text-green-800
                                                                @else bg-red-100 text-red-800 @endif">
                                                                    @if ($update->status == '0')
                                                                        Pending
                                                                    @elseif($update->status == '1')
                                                                        Approved
                                                                    @else
                                                                        Rejected
                                                                    @endif
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 text-sm font-medium">
                                                                <div class="flex space-x-2">
                                                                    <a href="{{ route('admin.mobileUpdate.show', $update->id) }}"
                                                                        class="inline-flex items-center justify-center w-8 h-8 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                    @if ($update->status == '0')
                                                                         <a href="{{ route('admin.mobileUpdate.edit', $update->id) }}" 
                                                                        class="text-yellow-600 hover:text-yellow-900">
                                                                        <i class="fas fa-edit"></i>
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.finger', $update->id) }}"
                                                                            class="text-purple-600 hover:text-purple-900">
                                                                            <i class="fas fa-fingerprint"></i> finger
                                                                        </a>
                                                                        <a href="{{ route('admin.mobileUpdate.fingerall', $update->id) }}"
                                                                            class="text-blue-600 hover:text-blue-900">
                                                                            <i class="fas fa-fingerprint"></i> All fingers
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <span>Total Items: {{ $assignment->total_items }}</span>
                                        <span>Last Updated: {{ $assignment->updated_at->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-tasks mx-auto h-12 w-12 text-gray-400"></i>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No work assigned</h3>
                    <p class="mt-1 text-sm text-gray-500">You don't have any assigned work yet.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function processItem(assignmentId, itemId, type, action) {
            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to ${action} this item?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed'
            }).then((result) => {
                if (!result.isConfirmed) return;

                fetch(`/operator/work/${assignmentId}/process-item`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        type: type,
                        action: action
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Done', text: data.message || 'Action completed.' })
                            .then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to process item.' });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred while processing the item.' });
                });
            });
        }

        function showMessage(message, type) {
            const alertClass = type === 'success' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800';
            const iconClass = type === 'success' ? 'fa-check-circle text-green-400' : 'fa-times-circle text-red-400';

            const alertDiv = document.createElement('div');
            alertDiv.className = `mb-6 rounded-lg p-4 ${alertClass}`;
            alertDiv.innerHTML = `
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas ${iconClass} h-5 w-5"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium">${message}</p>
            </div>
        </div>
    `;

            // Insert at the top of the content
            const content = document.querySelector('.py-12');
            content.insertBefore(alertDiv, content.firstChild);

            // Remove after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    </script>
@endsection
