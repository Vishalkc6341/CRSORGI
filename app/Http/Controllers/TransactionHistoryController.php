<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionHistory;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class TransactionHistoryController extends Controller
{
    /**
     * Display a listing of the transaction history.
     */
    public function index(Request $request)
    {
        $query = TransactionHistory::with(['user', 'ADMIN'])
            ->orderBy('created_at', 'desc');

        // Restrict non-admin users to only see their own transactions
        if (auth()->user()->role_id !== 1) {
            $query->where('user_id', auth()->id());
        } else {
            // Admin can filter by user if specified
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        // Filter by transaction type
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->paginate(20);

        // Get users for filter dropdown (only for admin)
        $users = collect();
        if (auth()->user()->role_id === 1) {
            $users = User::select('id', 'name', 'email')->orderBy('name')->get();
        }

        return view('admin.transactionHistory.index', compact('transactions', 'users'));
    }

    /**
     * Add balance to a user
     */
    public function addBalance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'transaction_type' => 'required|in:credit,debit'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            \DB::beginTransaction();

            $user = User::findOrFail($request->user_id);
            $balanceBefore = $user->balance ?? 0;
            $amount = $request->amount;

            // Calculate new balance
            if ($request->transaction_type === 'credit') {
                $balanceAfter = $balanceBefore + $amount;
            } else {
                // For debit, ensure user has sufficient balance
                if ($balanceBefore < $amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient balance. User has ₹' . number_format($balanceBefore, 2) . ' but trying to debit ₹' . number_format($amount, 2)
                    ], 400);
                }
                $balanceAfter = $balanceBefore - $amount;
            }

            // Update user balance
            $user->update(['balance' => $balanceAfter]);

            // Create transaction record
            $transaction = TransactionHistory::create([
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
                'transaction_type' => $request->transaction_type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $request->description ?: ($request->transaction_type === 'credit' ? 'Balance added by admin' : 'Balance deducted by admin'),
                'reference_id' => 'ADMIN_' . time(),
                'status' => 'completed',
                'metadata' => [
                    'admin_name' => auth()->user()->name,
                    'user_name' => $user->name,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]
            ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Balance updated successfully',
                'transaction' => $transaction->load('user'),
                'new_balance' => $balanceAfter
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update balance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user details for balance management
     */
    public function getUserDetails(Request $request)
    {
        $user = User::select('id', 'name', 'email', 'balance')
            ->find($request->user_id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    /**
     * Get transaction statistics
     */
    public function getStats(Request $request)
    {
        $query = TransactionHistory::query();

        // Restrict non-admin users to only see their own transaction stats
        if (auth()->user()->role_id !== 1) {
            $query->where('user_id', auth()->id());
        } else {
            // Admin can filter by user if specified
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $stats = [
            'total_credits' => $query->clone()->credits()->sum('amount'),
            'total_debits' => $query->clone()->debits()->sum('amount'),
            'total_transactions' => $query->clone()->count(),
            'completed_transactions' => $query->clone()->completed()->count()
        ];

        return response()->json($stats);
    }
}
