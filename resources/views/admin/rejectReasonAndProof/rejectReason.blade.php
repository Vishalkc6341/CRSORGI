@extends('layouts.main')

@section('title', 'Reject Reasons')

@section('content')
<div class="py-6">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow p-6 mb-6">
      <h2 class="text-lg font-semibold mb-4">Add Reject Reason</h2>
      @if(session('success'))
        <div class="mb-3 rounded bg-green-50 text-green-800 px-3 py-2 text-sm">{{ session('success') }}</div>
      @endif
      <form method="POST" action="" class="flex items-center gap-3">
        @csrf
        <input type="text" name="reason" placeholder="Enter reason" class="flex-1 px-3 py-2 border rounded-md" required />
        <input type="text" value="Slug auto-generated" class="px-3 py-2 border rounded-md bg-gray-100 text-gray-500" disabled />
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Add</button>
      </form>
    </div>

    <div class="bg-white rounded-lg shadow">
      <div class="p-6 border-b"><h3 class="font-semibold">All Reject Reasons</h3></div>
      <div class="p-6">
        <ul class="divide-y">
          @forelse($reasons as $r)
            <li class="py-2 flex items-center justify-between">
              <span>{{ $r->reason }}</span>
              <span class="text-xs text-gray-500">{{ $r->slug }}</span>
            </li>
          @empty
            <li class="py-2 text-gray-500">No reasons added yet.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
  </div>
@endsection

