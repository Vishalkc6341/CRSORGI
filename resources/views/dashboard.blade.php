@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    Welcome back, {{ auth()->user()->name }}!
        </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Here's what's happening with your account today.
                </p>
            </div>
        </div>

        <!-- User Balance Card -->
        <div class="mt-8">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium">Account Balance</h3>
                        <p class="text-3xl font-bold">₹{{ number_format($userBalance, 2) }}</p>
                        <p class="text-indigo-100 text-sm">Available for services</p>
                    </div>
                    <div class="text-4xl opacity-80">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mt-8">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Users (Admin only) -->
                @if(auth()->user()->role_id === 1)
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users h-6 w-6 text-blue-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $totalUsers }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Total Requests -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-file-alt h-6 w-6 text-gray-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Requests</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $totalRequests }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Requests -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock h-6 w-6 text-yellow-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $pendingRequests }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Requests -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle h-6 w-6 text-green-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Approved</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $approvedRequests }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejected Requests -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle h-6 w-6 text-red-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Rejected</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $rejectedRequests }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Transactions -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-history h-6 w-6 text-purple-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Transactions</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $totalTransactions }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Services -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-cogs h-6 w-6 text-indigo-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Services</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $activeServices }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue (Admin only) -->
                @if(auth()->user()->role_id === 1)
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-rupee-sign h-6 w-6 text-green-400"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                                    <dd class="text-lg font-medium text-gray-900">₹{{ number_format($totalRevenue, 2) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Activity and Services -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Transactions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Transactions</h3>
                    <div class="mt-5">
                        @if($recentTransactions->count() > 0)
                            <div class="flow-root">
                                <ul role="list" class="mb-1">
                                    @foreach($recentTransactions as $transaction)
                                        <li>
                                            <div class="relative {{ !$loop->last ? 'pb-8' : '' }}">
                                                <div class="relative flex space-x-3">
                                                    <div>
                                                        <span class="h-8 w-8 rounded-full {{ $transaction->transaction_type === 'credit' ? 'bg-green-500' : 'bg-red-500' }} flex items-center justify-center ring-8 ring-white">
                                                            <i class="fas {{ $transaction->transaction_type === 'credit' ? 'fa-plus' : 'fa-minus' }} h-4 w-4 text-white"></i>
                                                        </span>
                                                    </div>
                                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                        <div>
                                                            <p class="text-sm text-gray-500">
                                                                {{ $transaction->transaction_type === 'credit' ? 'Received' : 'Paid' }} 
                                                                <span class="font-medium text-gray-900">₹{{ number_format($transaction->amount, 2) }}</span>
                                                            </p>
                                                            <p class="text-xs text-gray-400">{{ $transaction->description }}</p>
                                                        </div>
                                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                            <time datetime="{{ $transaction->created_at }}">{{ $transaction->created_at->diffForHumans() }}</time>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-history text-gray-400 text-4xl mb-2"></i>
                                <p class="text-sm text-gray-500">No recent transactions</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Requests -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Requests</h3>
                    <div class="mt-5">
                        @if($recentRequests->count() > 0)
                            <div class="flow-root">
                                <ul role="list" class="mb-1">
                                    @foreach($recentRequests as $request)
                                        <li>
                                            <div class="relative {{ !$loop->last ? 'pb-8' : '' }}">
                                                <div class="relative flex space-x-3">
                                                    <div>
                                                        <span class="h-8 w-8 rounded-full 
                                                            @if($request->status == '0') bg-yellow-500
                                                            @elseif($request->status == '1') bg-green-500
                                                            @else bg-red-500
                                                            @endif flex items-center justify-center ring-8 ring-white">
                                                            <i class="fas fa-file-alt h-4 w-4 text-white"></i>
                                                        </span>
                                                    </div>
                                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                        <div>
                                                            <p class="text-sm text-gray-500">
                                                                <span class="font-medium text-gray-900">{{ $request->full_name }}</span>
                                                                - {{ $request->purpose_display_name ?? 'Mobile Update' }}
                                                            </p>
                                                            <p class="text-xs text-gray-400">
                                                                Status: 
                                                                @if($request->status == '0') Pending
                                                                @elseif($request->status == '1') Approved
                                                                @else Rejected
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                            <time datetime="{{ $request->created_at }}">{{ $request->created_at->diffForHumans() }}</time>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-file-alt text-gray-400 text-4xl mb-2"></i>
                                <p class="text-sm text-gray-500">No recent requests</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Services -->
        @if($services->count() > 0)
        <div class="mt-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Available Services</h3>
                    <div class="mt-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($services as $service)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">{{ $service->title }}</h4>
                                            <p class="text-lg font-bold text-indigo-600">₹{{ number_format($service->present_amount, 2) }}</p>
                                        </div>
                                        <div class="text-indigo-400">
                                            <i class="fas fa-cog text-2xl"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
