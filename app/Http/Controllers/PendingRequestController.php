<?php

namespace App\Http\Controllers;
use App\Models\AadharAppliedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendingRequestController extends Controller
{
    //fetch all data from the mobile update table
    public function index(Request $request)
    {
        $query = AadharAppliedData::query();

        // Restrict non-admin users to only see their own requests
        if (Auth::user()->role_id !== 1) {
            $query->where('appliedby', Auth::id());
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('aadhaar_no', 'like', "%{$search}%")
                  ->orWhere('mobile_no', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply purpose filter by purpose ID
        if ($request->filled('purpose')) {
            $query->where('purpose_id', $request->purpose);
        }

        // Get paginated results
        $mobileUpdates = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics based on user role and purpose filter
        $baseQuery = AadharAppliedData::query();
        
        // Apply purpose filter to statistics as well
        if ($request->filled('purpose')) {
            $baseQuery->where('purpose_id', $request->purpose);
        }
        
        if (Auth::user()->role_id === 1) {
            // Admin sees all statistics
            $totalRequests = $baseQuery->count();
            $pendingRequests = (clone $baseQuery)->where('status', '0')->count();
            $approvedRequests = (clone $baseQuery)->where('status', '1')->count();
            $rejectedRequests = (clone $baseQuery)->where('status', '2')->count();
        } else {
            // Non-admin users see only their own statistics
            $baseQuery->where('appliedby', Auth::id());
            $totalRequests = $baseQuery->count();
            $pendingRequests = (clone $baseQuery)->where('status', '0')->count();
            $approvedRequests = (clone $baseQuery)->where('status', '1')->count();
            $rejectedRequests = (clone $baseQuery)->where('status', '2')->count();
        }

        return view('admin.PendingRequest.index', compact('mobileUpdates', 'totalRequests', 'pendingRequests', 'approvedRequests', 'rejectedRequests'));
    }
}
