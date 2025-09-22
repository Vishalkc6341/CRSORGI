<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\AadharAppliedData;
use App\Models\ServiceStatus;
use App\Models\RejectReason;
use App\Models\User;
use App\Helpers\Transaction\GenericServiceHelper;
use App\Helpers\Transaction\ServiceTransactionHelper;

class MobileUpdateController extends Controller
{
    /**
     * Save fingerprint data to file
     */
    private function saveFingerData($fileName, $data)
    {
        if ($fileName == '') return false;

        // Use Laravel storage to save in storage/app/public/aadhar_applied_datas/finger folder
        // Laravel will automatically create the directory structure if it doesn't exist
        $savePath = 'aadhar_applied_datas/mobile_update/finger/' . $fileName;

        try {
            // Save the data directly as text (already in base64 format)
            $saved = Storage::disk('public')->put($savePath, $data);

            if ($saved) {
                return $savePath; // Return the storage path
            } else {
                throw new \Exception("Failed to save file to storage: " . $savePath);
            }
        } catch (\Exception $e) {
            throw new \Exception("Storage error: " . $e->getMessage());
        }
    }

    /**
     * Display a listing of mobile update requests
     */


    /**
     * Display a listing of mobile update requests (original index method)
     */
    public function index(Request $request)
    {
        $query = AadharAppliedData::with('appliedByUser');

        // Check if user is admin - if not, show only their own data
        if (Auth::user()->role_id !== 1) {
            $query->where('appliedby', Auth::id());
        }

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

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply purpose filter
        if ($request->filled('purpose')) {
            $query->where('purpose_id', $request->purpose);
        }

        // Get paginated results
        $mobileUpdates = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics based on user role
        if (Auth::user()->role_id === 1) {
            // Admin sees all statistics
            $totalRequests = AadharAppliedData::count();
            $pendingRequests = AadharAppliedData::where('status', '0')->count();
            $approvedRequests = AadharAppliedData::where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::where('status', '2')->count();
        } else {
            // Non-admin users see only their own statistics
            $totalRequests = AadharAppliedData::where('appliedby', Auth::id())->count();
            $pendingRequests = AadharAppliedData::where('appliedby', Auth::id())->where('status', '0')->count();
            $approvedRequests = AadharAppliedData::where('appliedby', Auth::id())->where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::where('appliedby', Auth::id())->where('status', '2')->count();
        }

        return view('admin.aadharService.mobileUpdate.index', compact(
            'mobileUpdates',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests'
        ));
    }

    /**
     * Store a new mobile update request
     */
    public function store(Request $request)
    {
        // Debug: Log the request data
        Log::info('Mobile Update Store Request:', $request->all());

        // Validate the request
        $request->validate([
            'full_name' => 'required|string|max:255',
            'aadhaar_no' => 'required|string|max:12',
            'dob' => 'nullable|date_format:d/m/Y',
            'mobile_no' => 'nullable|digits:10',
            'email' => 'nullable|email|max:255',
            'purpose_id' => 'nullable|string|in:1,2,3',
            'service_amount' => 'required|numeric|min:0',
            // Fingerprints can come as files or base64 strings. We'll validate presence, not type.
            'finger1' => 'required',
            'finger2' => 'required',
            'finger3' => 'required',
            'finger4' => 'required',
            'finger5' => 'required',
            'poi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'poa' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'pob' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            // Handle file uploads
            $poiPath = null;
            $poaPath = null;
            $pobPath = null;

            if ($request->hasFile('poi')) {
                $poiPath = $request->file('poi')->store('mobile_updates/poi', 'public');
            }
            if ($request->hasFile('poa')) {
                $poaPath = $request->file('poa')->store('mobile_updates/poa', 'public');
            }
            if ($request->hasFile('pob')) {
                $pobPath = $request->file('pob')->store('mobile_updates/pob', 'public');
            }

            // Convert date format from DD/MM/YYYY to YYYY-MM-DD
            $dob = null;
            if ($request->dob) {
                try {
                    $dob = \Carbon\Carbon::createFromFormat('d/m/Y', $request->dob)->format('Y-m-d');
                } catch (\Exception $e) {
                    // If conversion fails, try other common formats
                    try {
                        $dob = \Carbon\Carbon::parse($request->dob)->format('Y-m-d');
                    } catch (\Exception $e2) {
                        $dob = null;
                    }
                }
            }

            // Handle fingerprint data - save to file system and store filenames in database
            $fingerPaths = [];

            // Process all 5 fingers - take data directly as text
            for ($i = 1; $i <= 5; $i++) {
                $key = 'finger' . $i;
                $data = $request->input($key); // Get the text data directly
                $fileName = null;

                // Save fingerprint data to file system using the provided function
                if ($data) {
                    $fileName = time() . '-' . $i . '.txt';
                    $saved = $this->saveFingerData($fileName, $data);
                    if ($saved) {
                        $fingerPaths[$key] = $saved; // Store the full path in database
                    }
                }
            }

            // Prepare data for generic service helper
            $requestData = [
                // 'parent_name' => $request->parent_name,
                'full_name' => $request->full_name,
                'dob' => $dob,
                'aadhaar_no' => $request->aadhaar_no,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'finger1' => $fingerPaths['finger1'] ?? null,
                'finger2' => $fingerPaths['finger2'] ?? null,
                'finger3' => $fingerPaths['finger3'] ?? null,
                'finger4' => $fingerPaths['finger4'] ?? null,
                'finger5' => $fingerPaths['finger5'] ?? null,
                'price' => $request->service_amount, // Store the service amount
            ];

            $additionalFields = [
                'poi' => $poiPath,
                'poa' => $poaPath,
                'pob' => $pobPath,
            ];

            // Use generic service helper
            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: 'mobile-number-update',
                userId: Auth::id(),
                amount: $request->service_amount,
                requestData: $requestData,
                modelClass: AadharAppliedData::class,
                additionalFields: $additionalFields,
                customReason: "Aadhar Mobile Update Service - " . match ($request->purpose_id) {
                    '1' => 'Mobile Number Update',
                    '2' => 'Email ID Update',
                    '3' => 'Both Email and Mobile Update',
                    default => 'Unknown'
                }
            );

            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $result['message']);
            }

            return redirect()->route('admin.mobileUpdate')
                ->with('success', $result['message']);
        } catch (\Exception $e) {
            Log::error('Mobile Update Store Error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit request: ' . $e->getMessage());
        }
    }

    /**
     * Display the mobile update form
     */
    public function create()
    {
        $serviceStatus = ServiceStatus::where('slug', 'mobile-number-update')->first();
        $userBalance = Auth::user()->balance;

        // Default base64 data for fingerprint input
        return view('admin.aadharService.mobileUpdate.create', compact('serviceStatus', 'userBalance'));
    }

    /**
     * Show the form for editing the specified mobile update request
     */
    public function edit($id)
    {
        $request = AadharAppliedData::with('appliedByUser')->find($id);

        if (!$request) {
            return redirect()->route('admin.mobileUpdate')
                ->with('error', 'Request not found');
        }

        return view('admin.aadharService.mobileUpdate.edit', compact('request'));
    }

    /**
     * Update the specified mobile update request
     */
    public function update(Request $request, $id)
    {
        // Convert date format from dd/mm/yyyy to yyyy-mm-dd if needed
        if ($request->has('dob') && $request->dob) {
            try {
                // Check if date is in dd/mm/yyyy format
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $request->dob)) {
                    $date = \Carbon\Carbon::createFromFormat('d/m/Y', $request->dob);
                    $request->merge(['dob' => $date->format('Y-m-d')]);
                }
            } catch (\Exception $e) {
                \Log::warning('Date conversion failed', ['dob' => $request->dob, 'error' => $e->getMessage()]);
            }
        }

        // Log the incoming request for debugging
        \Log::info('Mobile Update Request', [
            'id' => $id,
            'status' => $request->status,
            'all_data' => $request->all()
        ]);

        try {
            $validated = $request->validate([
                // 'parent_name' => 'required|string|max:255',
                'full_name' => 'required|string|max:255',
                'aadhaar_no' => 'required|digits:12',
                'dob' => 'nullable|date',
                'mobile_no' => 'nullable|digits:10',
                'email' => 'nullable|email|max:191',
                'purpose_id' => 'nullable|string|in:1,2,3',
                'status' => 'required|in:0,1,2',
                'reason' => 'nullable|string',
                'eid' => 'nullable|string|max:255',
                'invoice' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
                'sr_no' => 'nullable|string|max:255',
                'poi' => 'nullable|string|max:255',
                'poa' => 'nullable|string|max:255',
                'pob' => 'nullable|string|max:255',
                'finger1' => 'nullable|string|max:255',
                'finger2' => 'nullable|string|max:255',
                'finger3' => 'nullable|string|max:255',
                'finger4' => 'nullable|string|max:255',
                'finger5' => 'nullable|string|max:255',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed for Mobile Update', [
                'id' => $id,
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors())
                ->with('error', 'Validation failed. Please check the form and try again.');
        }

        try {
            DB::beginTransaction();

            $mobileUpdate = AadharAppliedData::findOrFail($id);
            $oldStatus = (string) $mobileUpdate->status;

            $updateData = [
                // 'parent_name' => $request->parent_name,
                'full_name' => $request->full_name,
                'aadhaar_no' => $request->aadhaar_no,
                'dob' => $request->dob,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'status' => $request->status,
                'reason' => $request->reason,
                'eid' => $request->eid,
                'sr_no' => $request->sr_no,
                'poi' => $request->poi,
                'poa' => $request->poa,
                'pob' => $request->pob,
                // 'finger1' => $request->finger1,
                // 'finger2' => $request->finger2,
                // 'finger3' => $request->finger3,
                // 'finger4' => $request->finger4,
                // 'finger5' => $request->finger5,
            ];

            // Automatically set status update info when status changes
            if ($oldStatus !== $request->status) {
                $updateData['status_update_date'] = now();
                $updateData['status_update_by'] = Auth::id();
            }

            // Handle invoice file upload
            if ($request->hasFile('invoice')) {
                // Delete old invoice file if exists
                if ($mobileUpdate->invoice && Storage::disk('public')->exists($mobileUpdate->invoice)) {
                    Storage::disk('public')->delete($mobileUpdate->invoice);
                }
                $updateData['invoice'] = $request->file('invoice')->store('aadhar_applied_datas/mobile_update/invoices', 'public');
            }

            // Refund on 0->2; Deduct on 2->0 or 2->1
            $newStatus = (string) $request->status;
            if ($oldStatus === '0' && $newStatus === '2') {
                // Get service amount
                $serviceStatus = ServiceStatus::where('slug', 'mobile-number-update')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $refundResult = ServiceTransactionHelper::processServiceRefund(
                    serviceSlug: 'mobile-number-update',
                    userId: $mobileUpdate->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $mobileUpdate->id,
                        'aadhaar_no' => $mobileUpdate->aadhaar_no,
                        'full_name' => $mobileUpdate->full_name,
                        'purpose_id' => $mobileUpdate->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Refund for rejected Aadhar Mobile Update Service'
                );

                if (!$refundResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $refundResult['message']);
                }
            } elseif ($oldStatus === '2' && ($newStatus === '0' || $newStatus === '1')) {
                // Re-deduct when moving from Rejected back to Pending/Approved
                $serviceStatus = ServiceStatus::where('slug', 'mobile-number-update')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $paymentResult = ServiceTransactionHelper::processServicePayment(
                    serviceSlug: 'mobile-number-update',
                    userId: $mobileUpdate->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $mobileUpdate->id,
                        'aadhaar_no' => $mobileUpdate->aadhaar_no,
                        'full_name' => $mobileUpdate->full_name,
                        'purpose_id' => $mobileUpdate->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Reprocessing charge for Aadhar Mobile Update Service'
                );

                if (!$paymentResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $paymentResult['message']);
                }
            }

            $mobileUpdate->update($updateData);
            // dd($mobileUpdate->id);

            // If status changed to approved/rejected, also remove id from any assign_work JSON arrays
            if ($request->status === '1' || $request->status === '2') {
                // dd('here');
                try {
                    $mobileUpdate = AadharAppliedData::find($id);
                    if ($mobileUpdate) {
                        $assignments = \App\Models\AssignWork::removeFromAllAssignmentsByPurpose($mobileUpdate->id, $mobileUpdate->purpose_id);
                    }
                } catch (\Throwable $e) {
                    // swallow; keep original success but include a note
                    $result['note'] = 'Assignment cleanup skipped: ' . $e->getMessage();
                }
            }

            DB::commit();

            \Log::info('Mobile Update Success', [
                'id' => $id,
                'status' => $request->status,
                'user_role' => Auth::user()->role_id
            ]);

            if (Auth::user()->role_id === 6) {
                return redirect()->route('operator.work')
                    ->with('success', 'Mobile update request updated successfully!');
            }

            return redirect()->route('admin.mobileUpdate')
                ->with('success', 'Mobile update request updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Mobile Update Error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update request: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified mobile update request
     */
    public function show($id)
    {
        $mobileUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        return view('admin.aadharService.mobileUpdate.show', compact('mobileUpdate'));
    }

    /**
     * Display the status page for updating mobile update request
     */
    public function status($id)
    {
        $mobileUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);
        $rejectReasons = RejectReason::all();

        return view('admin.aadharService.mobileUpdate.status', compact('mobileUpdate', 'rejectReasons'));
    }

    /**
     * Show fingerprint images viewer page
     */
    public function editFinger($id)
    {
        $mobileUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        // Fetch fingerprint text data from storage files
        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $mobileUpdate->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.mobileUpdate.edit_finger', compact('mobileUpdate', 'fingerData'));
    }
    public function editFingerAll($id)
    {
        $mobileUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        // Fetch fingerprint text data from storage files
        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $mobileUpdate->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.mobileUpdate.edit_fingerall', compact('mobileUpdate', 'fingerData'));
    }

    /**
     * Update the status of a mobile update request
     */

    //  i redefined the updateStatus method in this  file and used in 394
    // public function updateStatus(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'status' => 'required|in:0,1,2'
    //     ]);

    //     try {
    //         $mobileUpdate = AadharAppliedData::findOrFail($id);
    //         $mobileUpdate->update(['status' => $validated['status']]);

    //         return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    //     } catch (\Exception $e) {
    //         return response()->json(['success' => false, 'message' => 'Failed to update status'], 500);
    //     }
    // }

    /**
     * Update the status of a mobile update request
     */
    public function updateStatus(Request $request, $id)
    {
        // Get service amount
        $serviceStatus = ServiceStatus::where('slug', 'mobile-number-update')->first();
        $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

        // Use generic service helper for status update with refund
        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: AadharAppliedData::class,
            serviceSlug: 'mobile-number-update',
            newStatus: $request->status,
            amount: $serviceAmount,
            customReason: "Refund for rejected Aadhar Mobile Update Service"
        );

        return response()->json($result);
    }

    /**
     * Remove the specified mobile update request
     */
    public function destroy($id)
    {
        try {
            // Delete associated files if they exist
            $mobileUpdate = AadharAppliedData::findOrFail($id);
            // if ($mobileUpdate->poi) {
            //     Storage::disk('public')->delete($mobileUpdate->poi);
            // }
            // if ($mobileUpdate->poa) {
            //     Storage::disk('public')->delete($mobileUpdate->poa);
            // }
            // if ($mobileUpdate->pob) {
            //     Storage::disk('public')->delete($mobileUpdate->pob);
            // }
            // Delete invoice if present
            if (!empty($mobileUpdate->invoice) && Storage::disk('public')->exists($mobileUpdate->invoice)) {
                Storage::disk('public')->delete($mobileUpdate->invoice);
            }
            // Delete fingerprint images if paths are stored
            for ($i = 1; $i <= 5; $i++) {
                $fingerKey = 'finger' . $i;
                $path = $mobileUpdate->{$fingerKey} ?? null;
                if (!empty($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            // Delete fingerprint data files from storage
            for ($i = 1; $i <= 5; $i++) {
                $fingerKey = 'finger' . $i;
                $filePath = $mobileUpdate->{$fingerKey} ?? null;
                if (!empty($filePath) && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // Get service amount
            $serviceStatus = ServiceStatus::where('slug', 'mobile-number-update')->first();
            $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

            // Use generic service helper for deletion with refund
            $result = GenericServiceHelper::deleteServiceData(
                dataId: $id,
                modelClass: AadharAppliedData::class,
                serviceSlug: 'mobile-number-update',
                amount: $serviceAmount,
                customReason: "Refund for deleted Aadhar Mobile Update Service"
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete request: ' . $e->getMessage()], 500);
        }
    }
}
