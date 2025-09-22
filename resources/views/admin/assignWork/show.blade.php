@extends('layouts.main')

@section('title', 'Assignment Details')

@section('content')
<div class="py-12 bg-gray-100 min-h-screen">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Assignment Details</h2>
      <a href="{{ route('admin.assignWork.index') }}" class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-700">
        <i class="fas fa-arrow-left mr-2"></i> Back
      </a>
    </div>

    <div class="bg-white shadow rounded-lg">
      <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">Assignment #{{ $assignment->id }}</h3>
          <p class="text-sm text-gray-500">Assigned to {{ $assignment->assignTo->name }} by {{ $assignment->assignBy->name }} on {{ $assignment->created_at->format('M d, Y H:i') }}</p>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
          @if($assignment->status == 'pending') bg-yellow-100 text-yellow-800
          @elseif($assignment->status == 'in_progress') bg-blue-100 text-blue-800
          @else bg-green-100 text-green-800
          @endif">
          {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
        </span>
      </div>

      <div class="p-6 space-y-6">
        @if($assignment->notes)
          <div class="p-3 bg-gray-50 rounded-md">
            <h4 class="text-sm font-medium text-gray-700 mb-1">Notes:</h4>
            <p class="text-sm text-gray-600">{{ $assignment->notes }}</p>
          </div>
        @endif

        @php
          $sections = [
            ['title' => 'Mobile Updates', 'icon' => 'fa-mobile-alt text-blue-600', 'items' => $assignment->mobileUpdates()],
            ['title' => 'Email Updates', 'icon' => 'fa-envelope text-green-600', 'items' => $assignment->emailUpdates()],
            ['title' => 'Mobile & Email Updates', 'icon' => 'fa-mobile-alt text-purple-600', 'items' => $assignment->mobileEmailUpdates()],
            ['title' => 'Manual Aadhar', 'icon' => 'fa-fingerprint text-orange-600', 'items' => $assignment->manualAadhar()],
          ];
        @endphp

        @foreach($sections as $section)
          @if($section['items'] && $section['items']->count())
          <div>
            <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
              <i class="fas {{ $section['icon'] }} mr-2"></i>
              {{ $section['title'] }} ({{ $section['items']->count() }})
            </h4>
            <div class="overflow-x-auto">
              <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aadhaar</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  @foreach($section['items'] as $update)
                    <tr class="hover:bg-gray-50">
                      <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $update->full_name }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ $update->aadhaar_no }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ $update->mobile_no ?? 'N/A' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ $update->email ?? 'N/A' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">₹{{ $update->price }}</td>
                      <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                          @if($update->status == '0') bg-yellow-100 text-yellow-800
                          @elseif($update->status == '1') bg-green-100 text-green-800
                          @else bg-red-100 text-red-800 @endif">
                          @if($update->status == '0') Pending
                          @elseif($update->status == '1') Approved
                          @else Rejected @endif
                        </span>
                      </td>
                      <td class="px-4 py-3 text-sm font-medium">
                        <a href="{{ route('admin.mobileUpdate.show', $update->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md text-xs font-medium transition-colors">
                          <i class="fas fa-eye mr-1"></i> View
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
          @endif
        @endforeach

        <div class="pt-4 border-t border-gray-200 flex items-center justify-between text-sm text-gray-500">
          <span>Total Items: {{ $assignment->total_items }}</span>
          <span>Last Updated: {{ $assignment->updated_at->format('M d, Y H:i') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


