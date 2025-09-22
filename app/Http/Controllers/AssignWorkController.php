<?php

namespace App\Http\Controllers;

use App\Models\AssignWork;
use App\Models\User;
use App\Models\AadharAppliedData;
use App\Models\TransactionHistory;
use App\Enums\UserRole;
use App\Helpers\Transaction\TransactionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignWorkController extends Controller
{
    /**
     * Display a listing of MOBILE_EMAIL operators
     */
    public function index(Request $request)
    {
        $operators = User::where('role', UserRole::MOBILE_EMAIL->value)->get();
        
        $query = AssignWork::with(['assignBy', 'assignTo']);
        
        // Apply status filter if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $assignments = $query->orderBy('created_at', 'desc')->get();
        
        return view('admin.assignWork.index', compact('operators', 'assignments'));
    }

    /**
     * Show the form for creating/updating assignments
     */
    public function create($operatorId = null)
    {
        $operator = null;
        if ($operatorId) {
            $operator = User::findOrFail($operatorId);
        }
        
        // Get already assigned IDs to exclude them from the form
        $assignedMobileIds = AssignWork::getAllAssignedAadharAppliedDataIds();
        $assignedEmailIds = AssignWork::getAllAssignedEmailUpdateIds();
        $assignedMobileEmailIds = AssignWork::getAllAssignedMobileEmailUpdateIds();
        $assignedManualIds = AssignWork::getAllAssignedManualAadharIds();
        
        // Get existing assignment if updating
        $existingAssignment = null;
        if ($operatorId) {
            $existingAssignment = AssignWork::where('assign_to', $operatorId)->first();
            
            // If updating, include the operator's own assigned items
            if ($existingAssignment) {
                $assignedMobileIds = array_diff($assignedMobileIds, $existingAssignment->mobile_update_ids ?? []);
                $assignedEmailIds = array_diff($assignedEmailIds, $existingAssignment->email_update_ids ?? []);
                $assignedMobileEmailIds = array_diff($assignedMobileEmailIds, $existingAssignment->mobile_email_update_ids ?? []);
                $assignedManualIds = array_diff($assignedManualIds, $existingAssignment->manual_aadhar_ids ?? []);
            }
        }
        
        // Get available data for assignment (excluding already assigned items and only pending status)
        $mobileUpdates = AadharAppliedData::where('purpose_id', 1)
            ->where('status', '0') // Only pending items
            ->whereNotIn('id', $assignedMobileIds)
            ->get(); // Mobile Update
        $emailUpdates = AadharAppliedData::where('purpose_id', 2)
            ->where('status', '0') // Only pending items
            ->whereNotIn('id', $assignedEmailIds)
            ->get(); // Email Update  
        $mobileEmailUpdates = AadharAppliedData::where('purpose_id', 3)
            ->where('status', '0') // Only pending items
            ->whereNotIn('id', $assignedMobileEmailIds)
            ->get(); // Mobile & Email Update
        $manualAadhar = AadharAppliedData::where('purpose_id', 4)
            ->where('status', '0') // Only pending items
            ->whereNotIn('id', $assignedManualIds)
            ->get(); // Manual Aadhar
        
        return view('admin.assignWork.create', compact(
            'operator', 
            'mobileUpdates', 
            'emailUpdates', 
            'mobileEmailUpdates', 
            'manualAadhar',
            'existingAssignment'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'assign_to' => 'required|exists:users,id',
            'mobile_update_ids' => 'array',
            'email_update_ids' => 'array',
            'mobile_email_update_ids' => 'array',
            'manual_aadhar_ids' => 'array',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        
        try {
            // Check if assignment already exists for this operator
            $existingAssignment = AssignWork::where('assign_to', $request->assign_to)->first();
            
            if ($existingAssignment) {
                // Update existing assignment
                $existingAssignment->update([
                    'mobile_update_ids' => $request->mobile_update_ids ?? [],
                    'email_update_ids' => $request->email_update_ids ?? [],
                    'mobile_email_update_ids' => $request->mobile_email_update_ids ?? [],
                    'manual_aadhar_ids' => $request->manual_aadhar_ids ?? [],
                    'notes' => $request->notes,
                    'status' => 'pending'
                ]);
                
                $message = 'Work assignment updated successfully!';
            } else {
                // Create new assignment
                AssignWork::create([
                    'assign_by' => Auth::id(),
                    'assign_to' => $request->assign_to,
                    'mobile_update_ids' => $request->mobile_update_ids ?? [],
                    'email_update_ids' => $request->email_update_ids ?? [],
                    'mobile_email_update_ids' => $request->mobile_email_update_ids ?? [],
                    'manual_aadhar_ids' => $request->manual_aadhar_ids ?? [],
                    'notes' => $request->notes,
                    'status' => 'pending'
                ]);
                
                $message = 'Work assigned successfully!';
            }
            
            DB::commit();
            
            return redirect()->route('admin.assignWork.index')->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to assign work: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AssignWork $assignWork)
    {
        $assignWork->load(['assignBy', 'assignTo']);
        return view('admin.assignWork.show', compact('assignWork'));
    }

    /**
     * Show operator's assigned work
     */
    public function operatorWork(Request $request)
    {
        $query = AssignWork::where('assign_to', Auth::id())
            ->with(['assignBy']);
        
        // Apply status filter if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $assignments = $query->orderBy('created_at', 'desc')->get();
            
        return view('admin.assignWork.operator', compact('assignments'));
    }

    /**
     * Update assignment status
     */
    public function updateStatus(Request $request, AssignWork $assignWork)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);
        
        $assignWork->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssignWork $assignWork)
    {
        $assignWork->delete();
        
        return redirect()->route('admin.assignWork.index')->with('success', 'Assignment deleted successfully!');
    }

    /**
     * Process individual item (approve/reject)
     */
    public function processItem(Request $request, AssignWork $assignWork)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'type' => 'required|in:mobile,email,mobile_email,manual',
            'action' => 'required|in:approve,reject'
        ]);

        try {
            $mobileUpdate = $assignWork->processItem(
                $request->item_id,
                $request->type,
                $request->action,
                Auth::id()
            );

            // If rejected, handle refund logic
            if ($request->action === 'reject' && $mobileUpdate) {
                $refundResult = $this->handleRefund($mobileUpdate);
                
                if (!$refundResult['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Item rejected but refund failed: ' . $refundResult['message']
                    ], 500);
                }
            }

            $message = $request->action === 'approve' 
                ? 'Item approved successfully!' 
                : 'Item rejected and payment refunded!';

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle refund when item is rejected
     */
    private function handleRefund($mobileUpdate)
    {
        // Get the user who applied for this update
        $user = User::find($mobileUpdate->appliedby);
        
        if ($user && $mobileUpdate->price > 0) {
            // Use your existing TransactionHelper to add money back to user
            $refundResult = TransactionHelper::addMoney(
                $user->id,
                $mobileUpdate->price,
                "Refund for rejected {$mobileUpdate->purpose_display_name} (ID: {$mobileUpdate->id})",
                Auth::id(), // Admin/Operator who processed the rejection
                "REFUND_MOBILE_UPDATE_{$mobileUpdate->id}",
                [
                    'mobile_update_id' => $mobileUpdate->id,
                    'service_type' => $mobileUpdate->purpose_display_name,
                    'rejected_by' => Auth::id(),
                    'rejected_at' => now()->toDateTimeString()
                ]
            );
            
            // Log the refund result for debugging
            if (!$refundResult['success']) {
                Log::error('Refund failed for mobile update ID: ' . $mobileUpdate->id, [
                    'user_id' => $user->id,
                    'amount' => $mobileUpdate->price,
                    'error' => $refundResult['message']
                ]);
            }
            
            return $refundResult;
        }
        
        return ['success' => false, 'message' => 'No refund needed - price is zero or user not found'];
    }
}
