<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AadharAppliedData;
use App\Models\User;
use App\Models\TransactionHistory;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    /**
     * Display the main admin report dashboard
     */
    public function index()
    {
        // Get overall statistics
        $totalRequests = AadharAppliedData::count();
        $pendingRequests = AadharAppliedData::where('status', '0')->count();
        $approvedRequests = AadharAppliedData::where('status', '1')->count();
        $rejectedRequests = AadharAppliedData::where('status', '2')->count();
        
        // Get recent activity
        $recentRequests = AadharAppliedData::with('appliedByUser')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Get revenue statistics
        $totalRevenue = TransactionHistory::where('transaction_type', 'debit')->sum('amount');
        $todayRevenue = TransactionHistory::where('transaction_type', 'debit')
            ->whereDate('created_at', today())
            ->sum('amount');

        return view('admin.adminReport.index', compact(
            'totalRequests',
            'pendingRequests', 
            'approvedRequests',
            'rejectedRequests',
            'recentRequests',
            'totalRevenue',
            'todayRevenue'
        ));
    }

    /**
     * Display all pending data
     */
    public function pendingData(Request $request)
    {
        $query = AadharAppliedData::with('appliedByUser')
            ->where('status', '0');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('aadhaar_no', 'like', "%{$search}%")
                    ->orWhere('mobile_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply purpose filter
        if ($request->filled('purpose')) {
            $query->where('purpose_id', $request->purpose);
        }

        $pendingData = $query->orderBy('created_at', 'desc')->paginate(15);
        $totalPending = AadharAppliedData::where('status', '0')->count();

        return view('admin.adminReport.pending', compact('pendingData', 'totalPending'));
    }

    /**
     * Display all rejected data
     */
    public function rejectedData(Request $request)
    {
        $query = AadharAppliedData::with(['appliedByUser', 'statusUpdateBy'])
            ->where('status', '2');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('aadhaar_no', 'like', "%{$search}%")
                    ->orWhere('mobile_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply purpose filter
        if ($request->filled('purpose')) {
            $query->where('purpose_id', $request->purpose);
        }

        // Apply operator filter (by applicant)
        if ($request->filled('operator_id')) {
            $query->where('appliedby', $request->operator_id);
        }

        // Apply date range filter on status update date
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from = Carbon::parse($request->from_date)->startOfDay();
            $to = Carbon::parse($request->to_date)->endOfDay();
            $query->whereBetween('status_update_date', [$from, $to]);
        } elseif ($request->filled('from_date')) {
            $from = Carbon::parse($request->from_date)->startOfDay();
            $query->where('status_update_date', '>=', $from);
        } elseif ($request->filled('to_date')) {
            $to = Carbon::parse($request->to_date)->endOfDay();
            $query->where('status_update_date', '<=', $to);
        }

        $rejectedData = $query->orderBy('status_update_date', 'desc')->paginate(15)->appends($request->query());
        $totalRejected = AadharAppliedData::where('status', '2')->count();

        // Operators list for dropdown (active OPERATOR and MOBILE_EMAIL)
        $operators = User::whereIn('role', ['OPERATOR', 'MOBILE_EMAIL'])->orderBy('name')->get(['id', 'name']);

        return view('admin.adminReport.rejected', compact('rejectedData', 'totalRejected', 'operators'));
    }

    /**
     * Display all success/approved data
     */
    public function successData(Request $request)
    {
        $query = AadharAppliedData::with(['appliedByUser', 'statusUpdateBy'])
            ->where('status', '1');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('aadhaar_no', 'like', "%{$search}%")
                    ->orWhere('mobile_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply purpose filter
        if ($request->filled('purpose')) {
            $query->where('purpose_id', $request->purpose);
        }

        // Apply operator filter (by applicant)
        if ($request->filled('operator_id')) {
            $query->where('appliedby', $request->operator_id);
        }

        // Apply date range filter on status update date
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from = Carbon::parse($request->from_date)->startOfDay();
            $to = Carbon::parse($request->to_date)->endOfDay();
            $query->whereBetween('status_update_date', [$from, $to]);
        } elseif ($request->filled('from_date')) {
            $from = Carbon::parse($request->from_date)->startOfDay();
            $query->where('status_update_date', '>=', $from);
        } elseif ($request->filled('to_date')) {
            $to = Carbon::parse($request->to_date)->endOfDay();
            $query->where('status_update_date', '<=', $to);
        }

        $successData = $query->orderBy('status_update_date', 'desc')->paginate(15)->appends($request->query());
        $totalSuccess = AadharAppliedData::where('status', '1')->count();

        // Operators list for dropdown (active OPERATOR and MOBILE_EMAIL)
        $operators = User::whereIn('role', ['OPERATOR', 'MOBILE_EMAIL'])->orderBy('name')->get(['id', 'name']);

        return view('admin.adminReport.success', compact('successData', 'totalSuccess', 'operators'));
    }

    /**
     * Get counts for navigation (AJAX endpoint)
     */
    public function getCounts()
    {
        $counts = [
            'pending' => AadharAppliedData::where('status', '0')->count(),
            'rejected' => AadharAppliedData::where('status', '2')->count(),
            'success' => AadharAppliedData::where('status', '1')->count(),
        ];

        return response()->json($counts);
    }
}