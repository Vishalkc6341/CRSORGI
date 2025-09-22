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

class demographicUpdateController extends Controller
{
    /**
     * Save fingerprint data to file
     */
    private function saveFingerData($fileName, $data)
    {
        if ($fileName == '') return false;

        // Use Laravel storage to save in storage/app/public/aadhar_applied_datas/finger folder
        $savePath = 'aadhar_applied_datas/demographic_update/finger/' . $fileName;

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
     * Display a listing of demographic update requests
     */
    public function index(Request $request)
    {
        $query = AadharAppliedData::with('appliedByUser')
            ->whereIn('purpose_id', [4, 5, 6, 7]); // Filter for demographic purposes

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
        $demographicUpdates = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics based on user role
        if (Auth::user()->role_id === 1) {
            // Admin sees all statistics for demographic updates
            $totalRequests = AadharAppliedData::whereIn('purpose_id', [4, 5, 6, 7])->count();
            $pendingRequests = AadharAppliedData::whereIn('purpose_id', [4, 5, 6, 7])->where('status', '0')->count();
            $approvedRequests = AadharAppliedData::whereIn('purpose_id', [4, 5, 6, 7])->where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::whereIn('purpose_id', [4, 5, 6, 7])->where('status', '2')->count();
        } else {
            // Non-admin users see only their own statistics
            $totalRequests = AadharAppliedData::where('appliedby', Auth::id())->whereIn('purpose_id', [4, 5, 6, 7])->count();
            $pendingRequests = AadharAppliedData::where('appliedby', Auth::id())->whereIn('purpose_id', [4, 5, 6, 7])->where('status', '0')->count();
            $approvedRequests = AadharAppliedData::where('appliedby', Auth::id())->whereIn('purpose_id', [4, 5, 6, 7])->where('status', '1')->count();
            $rejectedRequests = AadharAppliedData::where('appliedby', Auth::id())->whereIn('purpose_id', [4, 5, 6, 7])->where('status', '2')->count();
        }

        return view('admin.aadharService.demographicUpdate.index', compact(
            'demographicUpdates',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests'
        ));
    }

    /**
     * Store a new demographic update request
     */
    public function store(Request $request)
    {
        // Debug: Log the request data
        Log::info('Demographic Update Store Request:', $request->all());

        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'aadhaar_no' => 'required|string|max:12',
            'birthdate' => 'nullable|date_format:d/m/Y',
            'mobile_no' => 'nullable|digits:10',
            'email' => 'nullable|email|max:255',
            'purpose_id' => 'required|string|in:4,5,6,7',
            'service_amount' => 'required|numeric|min:0',
            'document_name' => 'required|string',
            'new_data' => 'nullable|string|max:255',
            'fullnameinlocal' => 'nullable|string|max:255',
            'local_language_id' => 'nullable|string|max:10',
            'gender' => 'nullable|string|in:Male,Female,Transgender',
            'fname' => 'nullable|string|max:1000', // For address
            // Fingerprints can come as files or base64 strings
            'finger1' => 'required',
            'finger2' => 'required',
            'finger3' => 'required',
            'finger4' => 'required',
            'finger5' => 'required',
            'poa' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'livephoto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            // Handle file uploads based on purpose
            $poaPath = null;
            $livephotoPath = null;

            $baseDir = match ($request->purpose_id) {
                '4' => 'demographic_updates/name',
                '5' => 'demographic_updates/dob',
                '6' => 'demographic_updates/gender',
                '7' => 'demographic_updates/address',
                default => 'demographic_updates/other'
            };

            if ($request->hasFile('poa')) {
                $poaPath = $request->file('poa')->store($baseDir . '/poa', 'public');
            }
            if ($request->hasFile('livephoto')) {
                $livephotoPath = $request->file('livephoto')->store($baseDir . '/livephoto', 'public');
            }

            // Convert date format from DD/MM/YYYY to YYYY-MM-DD
            $dob = null;
            if ($request->birthdate) {
                try {
                    $dob = \Carbon\Carbon::createFromFormat('d/m/Y', $request->birthdate)->format('Y-m-d');
                } catch (\Exception $e) {
                    try {
                        $dob = \Carbon\Carbon::parse($request->birthdate)->format('Y-m-d');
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
                $data = $request->input($key);
                $fileName = null;

                // Save fingerprint data to file system
                if ($data) {
                    $fileName = time() . '-' . $i . '.txt';
                    $saved = $this->saveFingerData($fileName, $data);
                    if ($saved) {
                        $fingerPaths[$key] = $saved;
                    }
                }
            }

            // Prepare data for generic service helper
            $requestData = [
                'full_name' => $request->name,
                'dob' => $dob,
                'aadhaar_no' => $request->aadhaar_no,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'gender' => $request->gender,
                'new_data' => $request->new_data,
                'document_name' => $request->document_name,
                'poa' => $poaPath,
                'photo' => $livephotoPath,
                'full_name_in_local' => $request->fullnameinlocal,
                'local_language_id' => $request->local_language_id,
                'address' => $request->fname, // Old address
                'finger1' => $fingerPaths['finger1'] ?? null,
                'finger2' => $fingerPaths['finger2'] ?? null,
                'finger3' => $fingerPaths['finger3'] ?? null,
                'finger4' => $fingerPaths['finger4'] ?? null,
                'finger5' => $fingerPaths['finger5'] ?? null,
                'price' => $request->service_amount,
            ];
            // dd($requestData);
           

            // Use generic service helper
            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: 'demographic-update',
                userId: Auth::id(),
                amount: $request->service_amount,
                requestData: $requestData,
                modelClass: AadharAppliedData::class,
                customReason: "Aadhar Demographic Update Service - " . match ($request->purpose_id) {
                    '4' => 'Name Update',
                    '5' => 'DOB Update',
                    '6' => 'Gender Update',
                    '7' => 'Address Update',
                    default => 'Unknown'
                }
            );

            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $result['message']);
            }

            return redirect()->route('admin.demographicUpdate')
                ->with('success', $result['message']);
        } catch (\Exception $e) {
            Log::error('Demographic Update Store Error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit request: ' . $e->getMessage());
        }
    }

    /**
     * Display the demographic update form
     */
    public function create()
    {
        $serviceStatus = ServiceStatus::where('slug', 'demographic-update')->first();
        $userBalance = Auth::user()->balance;

        return view('admin.aadharService.demographicUpdate.create', compact('serviceStatus', 'userBalance'));
    }

    /**
     * Show the form for editing the specified demographic update request
     */
    public function edit($id)
    {
        $request = AadharAppliedData::with('appliedByUser')->find($id);

        if (!$request) {
            return redirect()->route('admin.demographicUpdate')
                ->with('error', 'Request not found');
        }

        return view('admin.aadharService.demographicUpdate.edit', compact('request'));
    }

    /**
     * Update the specified demographic update request
     */
    public function update(Request $request, $id)
    {
        // Convert date format from dd/mm/yyyy to yyyy-mm-dd if needed
        if ($request->has('birthdate') && $request->birthdate) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $request->birthdate)) {
                    $date = \Carbon\Carbon::createFromFormat('d/m/Y', $request->birthdate);
                    $request->merge(['birthdate' => $date->format('Y-m-d')]);
                }
            } catch (\Exception $e) {
                \Log::warning('Date conversion failed', ['birthdate' => $request->birthdate, 'error' => $e->getMessage()]);
            }
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'aadhaar_no' => 'required|digits:12',
                'birthdate' => 'nullable|date',
                'mobile_no' => 'nullable|digits:10',
                'email' => 'nullable|email|max:191',
                'purpose_id' => 'required|string|in:4,5,6,7',
                'status' => 'required|in:0,1,2',
                'reason' => 'nullable|string',
                'eid' => 'nullable|string|max:255',
                'sr_no' => 'nullable|string|max:255',
                'new_data' => 'nullable|string|max:255',
                'full_name_in_local' => 'nullable|string|max:255',
                'gender' => 'nullable|string|in:Male,Female,Transgender',
                'address' => 'nullable|string|max:1000',
                'invoice' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors())
                ->with('error', 'Validation failed. Please check the form and try again.');
        }
        // Prepare new file paths without overwriting request values
        $newPhotoPath = null;
        $newPoaPath = null;
        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('aadhar_applied_datas/demographic_update/photos', 'public');
        }
        if ($request->hasFile('poa')) {
            $newPoaPath = $request->file('poa')->store('aadhar_applied_datas/demographic_update/poas', 'public');
        }
        $newInvoicePath = null;
        if ($request->hasFile('invoice')) {
            $newInvoicePath = $request->file('invoice')->store('aadhar_applied_datas/demographic_update/invoices', 'public');
        }

        try {
            DB::beginTransaction();

            $demographicUpdate = AadharAppliedData::findOrFail($id);
            $oldStatus = (string) $demographicUpdate->status;

            $updateData = [
                'full_name' => $request->name,
                'aadhaar_no' => $request->aadhaar_no,
                'dob' => $request->birthdate,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'status' => $request->status,
                'invoice' => $newInvoicePath,   
                'reason' => $request->reason,
                'eid' => $request->eid,
                'sr_no' => $request->sr_no,
                'new_data' => $request->new_data,
                'full_name_in_local' => $request->fullnameinlocal,
                'local_language_id' => $request->local_language_id,
                'gender' => $request->gender,
                'address' => $request->address,
                // file fields will be conditionally set below
            ];

            // Update    files only when new files uploaded; delete old ones first
            if ($newPhotoPath) {
                if (!empty($demographicUpdate->photo) && Storage::disk('public')->exists($demographicUpdate->photo)) {
                    Storage::disk('public')->delete($demographicUpdate->photo);
                }
                $updateData['photo'] = $newPhotoPath;
            }
            if ($newPoaPath) {
                if (!empty($demographicUpdate->poa) && Storage::disk('public')->exists($demographicUpdate->poa)) {
                    Storage::disk('public')->delete($demographicUpdate->poa);
                }
                $updateData['poa'] = $newPoaPath;
            }
            if ($newInvoicePath) {
                if (!empty($demographicUpdate->invoice) && Storage::disk('public')->exists($demographicUpdate->invoice)) {
                    Storage::disk('public')->delete($demographicUpdate->invoice);
                }
                $updateData['invoice'] = $newInvoicePath;
            }

            // Automatically set status update info when status changes
            if ($oldStatus !== $request->status) {
                $updateData['status_update_date'] = now();
                $updateData['status_update_by'] = Auth::id();
            }

            // Refund on 0->2; Deduct on 2->0 or 2->1
            $newStatus = (string) $request->status;
            if ($oldStatus === '0' && $newStatus === '2') {
                $serviceStatus = ServiceStatus::where('slug', 'demographic-update')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $refundResult = ServiceTransactionHelper::processServiceRefund(
                    serviceSlug: 'demographic-update',
                    userId: $demographicUpdate->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $demographicUpdate->id,
                        'aadhaar_no' => $demographicUpdate->aadhaar_no,
                        'full_name' => $demographicUpdate->full_name,
                        'purpose_id' => $demographicUpdate->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Refund for rejected Aadhar Demographic Update Service'
                );

                if (!$refundResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $refundResult['message']);
                }
            } elseif ($oldStatus === '2' && ($newStatus === '0' || $newStatus === '1')) {
                $serviceStatus = ServiceStatus::where('slug', 'demographic-update')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $paymentResult = ServiceTransactionHelper::processServicePayment(
                    serviceSlug: 'demographic-update',
                    userId: $demographicUpdate->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $demographicUpdate->id,
                        'aadhaar_no' => $demographicUpdate->aadhaar_no,
                        'full_name' => $demographicUpdate->full_name,
                        'purpose_id' => $demographicUpdate->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Reprocessing charge for Aadhar Demographic Update Service'
                );

                if (!$paymentResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $paymentResult['message']);
                }
            }

            $demographicUpdate->update($updateData);

            // If status changed to approved/rejected, remove from assign_work JSON arrays
            if ($request->status === '1' || $request->status === '2') {
                try {
                    $demographicUpdate = AadharAppliedData::find($id);
                    if ($demographicUpdate) {
                        \App\Models\AssignWork::removeFromAllAssignmentsByPurpose($demographicUpdate->id, $demographicUpdate->purpose_id);
                    }
                } catch (\Throwable $e) {
                    // Continue with success but log the error
                    Log::warning('Assignment cleanup failed', ['error' => $e->getMessage()]);
                }
            }

            DB::commit();

            return redirect()->route('admin.demographicUpdate')
                ->with('success', 'Demographic update request updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Demographic Update Error', [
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
     * Display the specified demographic update request
     */
    public function show($id)
    {
        $demographicUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        return view('admin.aadharService.demographicUpdate.show', compact('demographicUpdate'));
    }

    /**
     * Display the status page for updating demographic update request
     */
    public function status($id)
    {
        $demographicUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);
        $rejectReasons = RejectReason::all();

        return view('admin.aadharService.demographicUpdate.status', compact('demographicUpdate', 'rejectReasons'));
    }

    /**
     * Show fingerprint images viewer page
     */
    public function editFinger($id)
    {
        $demographicUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        // Fetch fingerprint text data from storage files
        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $demographicUpdate->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.demographicUpdate.edit_finger', compact('demographicUpdate', 'fingerData'));
    }

    /**
     * Show all fingerprints viewer page
     */
    public function editFingerAll($id)
    {
        $demographicUpdate = AadharAppliedData::with('appliedByUser')->findOrFail($id);

        // Fetch fingerprint text data from storage files
        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $demographicUpdate->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.demographicUpdate.edit_fingerall', compact('demographicUpdate', 'fingerData'));
    }

    /**
     * Stream stored file (poa or photo) for a given demographic request
     */
    public function viewFile(Request $request, $id, $field)
    {
        $allowed = ['poa', 'photo'];
        if (!in_array($field, $allowed, true)) {
            abort(404);
        }

        $demographicUpdate = AadharAppliedData::findOrFail($id);
        $path = $demographicUpdate->{$field};

        if (empty($path) || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        if ($request->boolean('download')) {
            return Storage::disk('public')->download($path, basename($path));
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Update the status of a demographic update request
     */
    public function updateStatus(Request $request, $id)
    {
        // Get service amount
        $serviceStatus = ServiceStatus::where('slug', 'demographic-update')->first();
        $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

        // Use generic service helper for status update with refund
        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: AadharAppliedData::class,
            serviceSlug: 'demographic-update',
            newStatus: $request->status,
            amount: $serviceAmount,
            customReason: "Refund for rejected Aadhar Demographic Update Service"
        );

        return response()->json($result);
    }

    /**
     * Remove the specified demographic update request
     */
    public function destroy($id)
    {
        try {
            // Delete associated files if they exist
            $demographicUpdate = AadharAppliedData::findOrFail($id);

            // Delete invoice if present
            if (!empty($demographicUpdate->invoice) && Storage::disk('public')->exists($demographicUpdate->invoice)) {
                Storage::disk('public')->delete($demographicUpdate->invoice);
            }

            // Delete fingerprint data files from storage
            for ($i = 1; $i <= 5; $i++) {
                $fingerKey = 'finger' . $i;
                $filePath = $demographicUpdate->{$fingerKey} ?? null;
                if (!empty($filePath) && Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // Get service amount
            $serviceStatus = ServiceStatus::where('slug', 'demographic-update')->first();
            $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

            // Use generic service helper for deletion with refund
            $result = GenericServiceHelper::deleteServiceData(
                dataId: $id,
                modelClass: AadharAppliedData::class,
                serviceSlug: 'demographic-update',
                amount: $serviceAmount,
                customReason: "Refund for deleted Aadhar Demographic Update Service"
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete request: ' . $e->getMessage()], 500);
        }
    }
}