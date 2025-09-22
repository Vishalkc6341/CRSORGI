<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AadharAppliedData;
use App\Models\TransactionHistory;
use App\Models\ServiceStatus;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics and user data.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get user balance
        $userBalance = $user->balance ?? 0;
        
        // Get statistics based on user role
        if ($user->role_id === 1) {
            // Admin sees all statistics
            $totalUsers = User::where('role', '!=', 'ADMIN')->count();
            $totalRequests = AadharAppliedData::count();
            $pendingRequests = AadharAppliedData::where('status', '0')->count();
            $approvedRequests = AadharAppliedData::where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::where('status', '2')->count();
            $totalTransactions = TransactionHistory::count();
            $totalRevenue = TransactionHistory::where('transaction_type', 'debit')->sum('amount');
            $activeServices = ServiceStatus::where('service_status', true)->count();
        } else {
            // Non-admin users see only their own statistics
            $totalUsers = 0; // Users don't see user count
            $totalRequests = AadharAppliedData::where('appliedby', $user->id)->count();
            $pendingRequests = AadharAppliedData::where('appliedby', $user->id)->where('status', '0')->count();
            $approvedRequests = AadharAppliedData::where('appliedby', $user->id)->where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::where('appliedby', $user->id)->where('status', '2')->count();
            $totalTransactions = TransactionHistory::where('user_id', $user->id)->count();
            $totalRevenue = 0; // Users don't see revenue
            $activeServices = ServiceStatus::where('service_status', true)->count();
        }
        
        // Get recent transactions for the user
        $recentTransactions = TransactionHistory::where('user_id', $user->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get recent mobile update requests
        if ($user->role_id === 1) {
            $recentRequests = AadharAppliedData::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            $recentRequests = AadharAppliedData::where('appliedby', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }
        
        // Get active services
        $services = ServiceStatus::where('service_status', true)
            ->select('title', 'present_amount', 'slug')
            ->get();
        
        return view('dashboard', compact(
            'userBalance',
            'totalUsers',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'totalTransactions',
            'totalRevenue',
            'activeServices',
            'recentTransactions',
            'recentRequests',
            'services'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
