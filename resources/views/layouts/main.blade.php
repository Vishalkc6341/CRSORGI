<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CRSORGI') }} - @yield('title', 'Dashboard')</title>



    {{-- added by vishal link --}}
    <link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.14/dist/sweetalert2.all.min.js"></script>
    <!-- Fav  -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.0/jquery.fancybox.min.css" rel="stylesheet" />
    <!-- Style for Dialog Box -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.0/jquery.fancybox.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.2.0/jquery.fancybox.min.css">

    <!-- font awesome icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"
        integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />






    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/state_city.js'])
    {{-- @includeIf('otheraddlinks.links') --}}

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Fingerprint Helper -->
    <script src="{{ asset('js/globalFunctions/aadhar.js') }}"></script>

    <!-- x-cloak styles -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        .dropdown-menu {
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-arrow {
            transition: transform 0.2s ease-in-out;
        }

        .dropdown-arrow.rotated {
            transform: rotate(90deg);
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-white">
        <!-- Sidebar -->
        <div class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-800 transform transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0"
            id="sidebar">
            <div class="flex items-center justify-center h-16 bg-gray-900">
                <h1 class="text-white text-xl font-bold">{{ config('app.name', 'CRSORGI') }}</h1>
            </div>

            <nav class="mt-5 px-2">
                <div class="space-y-1">
                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}"
                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <i class="fas fa-tachometer-alt mr-3 h-6 w-6"></i>
                        Dashboard
                    </a>

                    <!-- Admin Only Links -->
                    @if (auth()->user()->role_id === 1)
                        <!-- User Management Dropdown -->
                        <div class="space-y-1">
                            <button onclick="toggleDropdown('userManagement')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-users mr-3 h-6 w-6"></i>
                                    User Management
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="userManagement" class="dropdown-menu ml-8 space-y-1">
                                <a href="{{ route('admin.users') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-users mr-3 h-4 w-4"></i>
                                    All Users
                                </a>
                                <a href="{{ route('admin.users.create') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users.create') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-user-plus mr-3 h-4 w-4"></i>
                                    Add New User
                                </a>

                            </div>
                        </div>
                    @endif

                    @if (in_array(auth()->user()->role_id, [1, 2]))
                        <!-- Aadhar Service Dropdown -->
                        <div class="space-y-1">
                            <button onclick="toggleDropdown('aadharService')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.mobileUpdate*') || request()->routeIs('admin.demographicUpdate*') || request()->routeIs('admin.childEnroll*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-id-card mr-3 h-6 w-6"></i>
                                    Aadhar Service
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="aadharService" class="dropdown-menu ml-8 space-y-1">
                                <a href="{{ route('admin.mobileUpdate.create') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.mobileUpdate*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-mobile-alt mr-3 h-4 w-4"></i>
                                    Mobile Update
                                </a>
                                <a href="{{ route('admin.demographicUpdate.create') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.demographicUpdate*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-user-edit mr-3 h-4 w-4"></i>
                                    Demographic Update
                                </a>
                                @if (Route::has('admin.childEnroll.create'))
                                    <a href="{{ route('admin.childEnroll.create') }}"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.childEnroll*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                        <i class="fas fa-child mr-3 h-4 w-4"></i>
                                        Child Enrollment
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                    {{-- @if (auth()->user()->role === 'ADMIN')
                        <div class="space-y-1 mt-2">
                            <button onclick="toggleDropdown('webSetting')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.rejectReasons') || request()->routeIs('admin.proofOfData') ? 'bg-yellow-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-tools mr-3 h-6 w-6"></i>
                                    Web Setting
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="webSetting" class="dropdown-menu ml-8 space-y-1">
                                <a href="{{ route('admin.rejectReasons') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.rejectReasons') ? 'bg-yellow-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-ban mr-3 h-4 w-4"></i>
                                    Reject Reasons
                                </a>
                                <a href="{{ route('admin.proofOfData') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.proofOfData') ? 'bg-yellow-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                    <i class="fas fa-file-alt mr-3 h-4 w-4"></i>
                                    Proof Of Data
                                </a>
                            </div>
                        </div>
                    @endif --}}
                    @if (in_array(auth()->user()->role_id, [6]))

                        <!-- Pending Work Dropdown -->
                        <div class="space-y-1">
                            <button onclick="toggleDropdown('pendingWork')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('operator.work*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-tasks mr-3 h-6 w-6"></i>
                                    Pending Work
                                    @if (auth()->user()->role_id === 1)
                                        <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForAdmin('pending') }}
                                        </span>
                                    @elseif(auth()->user()->role_id === 6)
                                        <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUser(auth()->id(), 'pending') }}
                                        </span>
                                    @endif
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="pendingWork" class="dropdown-menu ml-8 space-y-1">
                                @if (auth()->user()->role_id === 1)
                                    <a href="{{ route('admin.assignWork.index') }}"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-list mr-3 h-4 w-4"></i>
                                        All Assignments
                                        <span class="ml-auto bg-gray-600 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForAdmin() }}
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.assignWork.index') }}?status=pending"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-clock mr-3 h-4 w-4"></i>
                                        Pending Assignments
                                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForAdmin('pending') }}
                                        </span>
                                    </a>
                                @elseif(auth()->user()->role_id === 6)
                                    <a href="{{ route('operator.work') }}"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-list mr-3 h-4 w-4"></i>
                                        My Assignments
                                        <span class="ml-auto bg-gray-600 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUser(auth()->id()) }}
                                        </span>
                                    </a>
                                    <a href="{{ route('operator.work') }}?type=mobile"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-mobile-alt mr-3 h-4 w-4"></i>
                                        Mobile Updates
                                        <span class="ml-auto bg-blue-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUserByType(auth()->id(), 'mobile') }}
                                        </span>
                                    </a>
                                    <a href="{{ route('operator.work') }}?type=email"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-envelope mr-3 h-4 w-4"></i>
                                        Email Updates
                                        <span class="ml-auto bg-green-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUserByType(auth()->id(), 'email') }}
                                        </span>
                                    </a>
                                    <a href="{{ route('operator.work') }}?type=mobile_email"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-mobile-alt mr-3 h-4 w-4"></i>
                                        Mobile & Email Updates
                                        <span class="ml-auto bg-purple-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUserByType(auth()->id(), 'mobile_email') }}
                                        </span>
                                    </a>
                                    {{-- <a href="{{ route('operator.work') }}?type=manual"
                                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                        <i class="fas fa-fingerprint mr-3 h-4 w-4"></i>
                                        Manual Aadhar
                                        <span class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-1">
                                            {{ \App\Models\AssignWork::getTotalItemsForUserByType(auth()->id(), 'manual') }}
                                        </span>
                                    </a> --}}
                                @endif
                            </div>
                        </div>

                    @endif
                    @if (in_array(auth()->user()->role_id, [1, 2]))
                        <a href="{{ route('admin.transactionHistory.index') }}"
                            class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.transactionHistory.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-history mr-3 h-6 w-6"></i>
                            Transaction History
                        </a>
                        <!-- Pending Request Dropdown -->
                        <div class="space-y-1">
                            <button onclick="toggleDropdown('pendingRequest')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.pendingRequest*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-3 h-6 w-6"></i>
                                    Pending Request
                                    @php
                                        $totalPendingCount = \App\Models\AadharAppliedData::where(
                                            'status',
                                            '0',
                                        )->count();
                                    @endphp
                                    <span class="ml-2 bg-yellow-500 text-white text-xs rounded-full px-2 py-1">
                                        {{ $totalPendingCount }}
                                    </span>
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="pendingRequest" class="dropdown-menu ml-8 space-y-1">
                                @php
                                    $counts = \App\Models\AadharAppliedData::getPendingCountsByPurpose(
                                        auth()->user()->role_id === \App\Enums\UserRole::ADMIN->id() ? null : auth()->id(),
                                    );
                                @endphp
                                <a href="{{ route('admin.pendingRequest.index') }}?purpose=1"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-id-card mr-3 h-4 w-4"></i>
                                    Mobile Requests
                                    <span
                                        class="ml-auto bg-blue-600 text-white text-xs rounded-full px-2 py-0.5">{{ $counts[1] }}</span>
                                </a>
                                <a href="{{ route('admin.pendingRequest.index') }}?purpose=2"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-id-card mr-3 h-4 w-4"></i>
                                    Email Requests
                                    <span
                                        class="ml-auto bg-green-600 text-white text-xs rounded-full px-2 py-0.5">{{ $counts[2] }}</span>
                                </a>
                                <a href="{{ route('admin.pendingRequest.index') }}?purpose=3"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-id-card mr-3 h-4 w-4"></i>
                                    Mibile and Email Requests
                                    <span
                                        class="ml-auto bg-purple-600 text-white text-xs rounded-full px-2 py-0.5">{{ $counts[3] }}</span>
                                </a>
                                {{-- <a href="#"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-file-alt mr-3 h-4 w-4"></i>
                                    PAN Requests
                                </a> --}}
                            </div>
                        </div>
                    @endif

                    <!-- Manager and Admin Links -->
                    @if (in_array(auth()->user()->role_id, [1]))
                                <a href="{{ route('admin.assignWork.index') }}"
                            class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.assignWork.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-user-plus mr-3 h-6 w-6"></i>
                            Assign Work
                        </a>
                        <a href="{{ route('admin.serviceStatus.index') }}"
                            class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.serviceStatus.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="fas fa-cogs mr-3 h-6 w-6"></i>
                            Service Status
                        </a>

                        <!-- Admin Report Dropdown -->
                        <div class="space-y-1">
                            <button onclick="toggleDropdown('adminReport')"
                                class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.report*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                                <div class="flex items-center">
                                    <i class="fas fa-chart-bar mr-3 h-6 w-6"></i>
                                    Admin Reports
                                </div>
                                <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                            </button>
                            <div id="adminReport" class="dropdown-menu ml-8 space-y-1">
                                @php
                                    $reportCounts = \App\Models\AadharAppliedData::getPendingCountsByPurpose(null);
                                @endphp
                                <a href="{{ route('admin.report.index') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-tachometer-alt mr-3 h-4 w-4"></i>
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.report.pending') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-clock mr-3 h-4 w-4"></i>
                                    Pending Data
                                    <span class="ml-auto bg-yellow-500 text-white text-xs rounded-full px-2 py-1">
                                        {{ $reportCounts[1] + $reportCounts[2] + $reportCounts[3] }}
                                    </span>
                                </a>
                                <a href="{{ route('admin.report.rejected') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-times-circle mr-3 h-4 w-4"></i>
                                    Rejected Data
                                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                        {{ \App\Models\AadharAppliedData::where('status', '2')->count() }}
                                    </span>
                                </a>
                                <a href="{{ route('admin.report.success') }}"
                                    class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                                    <i class="fas fa-check-circle mr-3 h-4 w-4"></i>
                                    Success Data
                                    <span class="ml-auto bg-green-500 text-white text-xs rounded-full px-2 py-1">
                                        {{ \App\Models\AadharAppliedData::where('status', '1')->count() }}
                                    </span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- All Users Links -->
                    <a href="{{ route('profile.show') }}" {{-- <a href="{{ route('profile.index') }}" --}}
                        class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('profile.*') ? 'bg-yellow-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        <i class="fas fa-user mr-3 h-6 w-6"></i>
                        Profile
                    </a>

                    <!-- Drivers Section -->
                    <div class="space-y-1">
                        <button onclick="toggleDropdown('drivers')"
                            class="group flex items-center justify-between w-full px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
                            <div class="flex items-center">
                                <i class="fas fa-folder mr-3 h-6 w-6"></i>
                                Drivers
                            </div>
                            <i class="fas fa-chevron-right dropdown-arrow h-4 w-4"></i>
                        </button>
                        <div id="drivers" class="dropdown-menu ml-8 space-y-1">
                            <a href="https://drive.google.com/file/d/1-tONwCD8BoqAmDMcqv2iRe5_Bf50lqR-/view"
                                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white" target="_blank">
                                <i class="fas fa-download mr-3 h-4 w-4"></i>
                                Mantra Driver v9.2.0.0 
                                <span class="ml-2 btn-sm btn btn-danger">Mandatory</span>
                            </a>
                            <a href="https://drive.google.com/file/d/17BNAdyPlCZ3utc-8nKmIGb-biE7VtDA1/view"
                                class="group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white" target="_blank">
                                <i class="fas fa-download mr-3 h-4 w-4"></i>
                                Mantra Client Service v9.0.3.8 
                                <span class="ml-2 btn-sm btn btn-danger">Mandatory</span>
                            </a>
                        </div>
                    </div>

                </div>
            </nav>
        </div>

        <!-- Mobile menu button -->
        <div class="lg:hidden">
            <div class="flex items-center justify-between h-16 bg-gray-800 px-4">
                <button type="button" class="text-gray-400 hover:text-white focus:outline-none focus:text-white"
                    id="mobile-menu-button">
                    <i class="fas fa-bars h-6 w-6"></i>
                </button>
                <h1 class="text-white text-lg font-bold">{{ config('app.name', 'CRSORGI') }}</h1>
            </div>
        </div>

        <!-- Main content -->
        <div class="lg:pl-64 flex flex-col min-h-screen">
            <!-- Top navigation -->
            <div
                class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden" id="mobile-menu-button-2">
                    <span class="sr-only">Open sidebar</span>
                    <i class="fas fa-bars h-6 w-6"></i>
                </button>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="flex flex-1"></div>
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- User menu -->
                        <div class="relative">
                            <div class="flex items-center gap-x-4">
                                <div class="hidden lg:block lg:max-w-xs lg:flex lg:items-center lg:justify-end">
                                    <p class="text-sm font-semibold leading-6 text-gray-900">
                                        {{ auth()->user()->name }}</p>
                                    {{-- <p class="text-xs leading-5 text-gray-500 capitalize">{{ auth()->user()->role }}</p> --}}
                                </div>

                                <!-- Profile dropdown -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" type="button"
                                        class="-m-1.5 flex items-center p-1.5">
                                        <span class="sr-only">Open user menu</span>
                                        <img class="h-8 w-8 rounded-full bg-gray-50"
                                            src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                            alt="">
                                        <i class="fas fa-chevron-down ml-2 h-5 w-5 text-gray-400"></i>
                                    </button>

                                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        @click.away="open = false" x-cloak
                                        class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none">
                                        <a href="{{ route('profile.index') }}"
                                            class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">Your
                                            profile</a>
                                        {{-- <a href="{{ route('profile.show') }}" class="block px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">Settings</a> --}}
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="block w-full text-left px-3 py-1 text-sm leading-6 text-gray-900 hover:bg-gray-50">Sign
                                                out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1">
                <!-- Global Alerts (Fixed at top) -->
                {{-- @include('components.global-alerts') --}}

                <!-- Global Header Slider (After alerts) -->
                {{-- @include('components.global-header-slider') --}}

                <!-- Main Content -->
                @yield('content')

                <!-- Global Main Slider (After main content) -->
                {{-- @include('components.global-main-slider') --}}
            </main>
        </div>
    </div>

    <!-- Mobile sidebar overlay -->
    <div class="fixed inset-0 z-40 lg:hidden" id="mobile-sidebar-overlay" style="display: none;">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75" id="mobile-sidebar-backdrop"></div>
    </div>
    @stack('scripts')

    @include('components.sweetalert')

    <script>
        // Mobile menu toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.style.display = overlay.style.display === 'none' ? 'block' : 'none';
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-sidebar-overlay');

            sidebar.classList.add('-translate-x-full');
            overlay.style.display = 'none';
        }

        document.getElementById('mobile-menu-button').addEventListener('click', toggleSidebar);
        document.getElementById('mobile-menu-button-2').addEventListener('click', toggleSidebar);
        document.getElementById('mobile-sidebar-backdrop').addEventListener('click', closeSidebar);

        // Close sidebar when clicking on navigation links (mobile)
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) { // lg breakpoint
                    closeSidebar();
                }
            });
        });

        // Dropdown functionality
        function toggleDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);
            const arrow = dropdown.previousElementSibling.querySelector('.dropdown-arrow');

            // Close all other dropdowns
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                if (menu.id !== dropdownId) {
                    menu.classList.remove('show');
                    const otherArrow = menu.previousElementSibling.querySelector('.dropdown-arrow');
                    if (otherArrow) {
                        otherArrow.classList.remove('rotated');
                    }
                }
            });

            // Toggle current dropdown
            dropdown.classList.toggle('show');
            arrow.classList.toggle('rotated');
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown-menu') && !event.target.closest(
                    'button[onclick*="toggleDropdown"]')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                    const arrow = menu.previousElementSibling.querySelector('.dropdown-arrow');
                    if (arrow) {
                        arrow.classList.remove('rotated');
                    }
                });
            }
        });
    </script>
</body>

</html>
