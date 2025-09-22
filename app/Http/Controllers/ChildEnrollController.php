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
use App\Enums\UserRole;
use App\Helpers\Transaction\GenericServiceHelper;
use App\Helpers\Transaction\ServiceTransactionHelper;

class ChildEnrollController extends Controller
{
    /**
     * Save fingerprint data to file
     */
    private function saveFingerData($fileName, $data)
    {
        if ($fileName == '') return false;

        $savePath = 'aadhar_applied_datas/child_enroll/finger/' . $fileName;

        try {
            $saved = Storage::disk('public')->put($savePath, $data);

            if ($saved) {
                return $savePath;
            } else {
                throw new \Exception("Failed to save file to storage: " . $savePath);
            }
        } catch (\Exception $e) {
            throw new \Exception("Storage error: " . $e->getMessage());
        }
    }

    /**
     * Display a listing of child enrollment requests
     */
    public function index(Request $request)
    {
        $query = AadharAppliedData::with('appliedByUser')
            ->where('purpose_id', '8'); // Filter for child enrollment purposes

        if (Auth::user()->role_id !== UserRole::ADMIN->id()) {
            $query->where('appliedby', Auth::id());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('aadhaar_no', 'like', "%{$search}%")
                    ->orWhere('mobile_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('guardian_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('guardian_type')) {
            $query->where('guardian', $request->guardian_type);
        }

        $childEnrollments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics based on user role
        $baseStatsQuery = AadharAppliedData::where('purpose_id', '8');
        if (Auth::user()->role_id !== UserRole::ADMIN->id()) {
            $baseStatsQuery->where('appliedby', Auth::id());
        }

        $totalRequests = (clone $baseStatsQuery)->count();
        $pendingRequests = (clone $baseStatsQuery)->where('status', '0')->count();
        $approvedRequests = (clone $baseStatsQuery)->where('status', '1')->count();
        $rejectedRequests = (clone $baseStatsQuery)->where('status', '2')->count();

        return view('admin.aadharService.childEnroll.index', compact(
            'childEnrollments',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests'
        ));
    }

    /**
     * Store a new child enrollment request
     */
    public function store(Request $request)
    {
        Log::info('Child Enrollment Store Request:', $request->all());

        // Normalize inputs
        if ($request->has('aadhaar_no')) {
            $request->merge(['aadhaar_no' => preg_replace('/\s+/', '', (string) $request->aadhaar_no)]);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'full_name_in_local' => 'required|string|max:255',
            'gender' => 'required|string|in:Male,Female,Transgender',
            'birthdate' => 'required|date_format:d/m/Y',
            'parent_type' => 'required|integer|in:1,2,3',
            'parent_name' => 'required|string|max:255',
            'aadhaar_no' => 'required|string|max:12',
            'address' => 'required|string',
            'service_amount' => 'required|numeric|min:0',
            'mobile_no' => 'required|digits:10',
            'email' => 'nullable|email|max:255',
            'purpose_id' => 'required|integer',
            'photo' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'pob' => 'required|file|mimes:pdf|max:2048',
            'finger1' => 'required',
            'finger2' => 'required',
            'finger3' => 'required',
            'finger4' => 'required',
            'finger5' => 'required',
        ]);

        try {
            // Handle file uploads
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('aadhar_applied_datas/child_enroll/photos', 'public');
            }

            $pobPath = null;
            if ($request->hasFile('pob')) {
                $pobPath = $request->file('pob')->store('aadhar_applied_datas/child_enroll/documents', 'public');
            }

            // Convert birthdate format
            $birthdate = null;
            if ($request->birthdate) {
                try {
                    $birthdate = \Carbon\Carbon::createFromFormat('d/m/Y', $request->birthdate)->format('Y-m-d');
                } catch (\Exception $e) {
                    try {
                        $birthdate = \Carbon\Carbon::parse($request->birthdate)->format('Y-m-d');
                    } catch (\Exception $e2) {
                        $birthdate = null;
                    }
                }
            }

            // Handle fingerprint data
            $fingerPaths = [];
            for ($i = 1; $i <= 5; $i++) {
                $key = 'finger' . $i;
                $data = $request->input($key);
                $fileName = null;

                if ($data) {
                    $fileName = time() . '-' . $i . '.txt';
                    $saved = $this->saveFingerData($fileName, $data);
                    if ($saved) {
                        $fingerPaths[$key] = $saved;
                    }
                }
            }

            $requestData = [
                'full_name' => $request->full_name,
                'full_name_in_local' => $request->full_name_in_local,
                'gender' => $request->gender,
                'dob' => $birthdate,
                'parent_type_id' => $request->parent_type,
                'parent_name' => $request->parent_name,
                'aadhaar_no' => $request->aadhaar_no,
                'address' => $request->address,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'photo' => $photoPath,
                'pob' => $pobPath,
                'finger1' => $fingerPaths['finger1'] ?? null,
                'finger2' => $fingerPaths['finger2'] ?? null,
                'finger3' => $fingerPaths['finger3'] ?? null,
                'finger4' => $fingerPaths['finger4'] ?? null,
                'finger5' => $fingerPaths['finger5'] ?? null,
                'price' => $request->service_amount,
                'status' => '0',
                'appliedby' => Auth::id(),
                
            ];

            // Determine service slug
            $serviceSlug = 'child-enroll';
            $customReason = "Aadhar Child Enrollment Service";

            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: $serviceSlug,
                userId: Auth::id(),
                amount: $request->service_amount,
                requestData: $requestData,
                modelClass: AadharAppliedData::class,
                customReason: $customReason
            );

            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $result['message']);
            }

            return redirect()->route('admin.childEnroll')
                ->with('success', $result['message']);
        } catch (\Exception $e) {
            Log::error('Child Enrollment Store Error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit request: ' . $e->getMessage());
        }
    }

    /**
     * Display the child enrollment form
     */
    public function create()
    {
        $serviceStatus = ServiceStatus::where('slug', 'child-enroll')->first();
        $userBalance = Auth::user()->balance;

        return view('admin.aadharService.childEnroll.create', compact('serviceStatus', 'userBalance'));
    }

    /**
     * Display the specified child enrollment request
     */
    public function show($id)
    {
        $childEnrollment = AadharAppliedData::with('appliedByUser')
            ->where('purpose_id', '8')
            ->findOrFail($id);

        return view('admin.aadharService.childEnroll.show', compact('childEnrollment'));
    }

    /**
     * Show the form for editing the specified child enrollment request
     */
    public function edit($id)
    {
        $childEnrollment = AadharAppliedData::with('appliedByUser')
            ->where('purpose_id', '8')
            ->findOrFail($id);

        $rejectReasons = RejectReason::all();

        return view('admin.aadharService.childEnroll.edit', compact('childEnrollment', 'rejectReasons'));
    }

    /**
     * Update the specified child enrollment request
     */
    public function update(Request $request, $id)
    {
        // Normalize inputs
        if ($request->has('aadhaar_no')) {
            $request->merge(['aadhaar_no' => preg_replace('/\s+/', '', (string) $request->aadhaar_no)]);
        }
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
                'full_name' => 'required|string|max:255',
                'full_name_in_local' => 'required|string|max:255',
                'gender' => 'required|string|in:Male,Female,Transgender',
                'birthdate' => 'nullable|date',
                'parent_type' => 'required|integer|in:1,2,3',
                'parent_name' => 'required|string|max:255',
                'aadhaar_no' => 'required|string|max:12',
                'address' => 'required|string',
                'mobile_no' => 'required|digits:10',
                'email' => 'nullable|email|max:191',
                'purpose_id' => 'required|integer',
                'status' => 'required|in:0,1,2',
                'reason' => 'nullable|string',
                'eid_no' => 'nullable|string|max:255',
                'sr_no' => 'nullable|string|max:255',
                'invoice' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
                'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
                'pob' => 'nullable|file|mimes:pdf|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors())
                ->with('error', 'Validation failed. Please check the form and try again.');
        }

        try {
            DB::beginTransaction();

            $childEnrollment = AadharAppliedData::where('purpose_id', '8')->findOrFail($id);
            $oldStatus = (string) $childEnrollment->status;

            $updateData = [
                'full_name' => $request->full_name,
                'full_name_in_local' => $request->full_name_in_local,
                'gender' => $request->gender,
                'dob' => $request->birthdate,
                'parent_type_id' => $request->parent_type,
                'parent_name' => $request->parent_name,
                'aadhaar_no' => $request->aadhaar_no,
                'address' => $request->address,
                'mobile_no' => $request->mobile_no,
                'email' => $request->email,
                'purpose_id' => $request->purpose_id,
                'status' => $request->status,
                'reason' => $request->reason,
                'eid_no' => $request->eid_no,
                'sr_no' => $request->sr_no,
            ];

            if ($oldStatus !== $request->status) {
                $updateData['status_update_date'] = now();
                $updateData['status_update_by'] = Auth::id();
            }

            // Handle file uploads
            if ($request->hasFile('photo')) {
                if ($childEnrollment->photo && Storage::disk('public')->exists($childEnrollment->photo)) {
                    Storage::disk('public')->delete($childEnrollment->photo);
                }
                $updateData['photo'] = $request->file('photo')->store('aadhar_applied_datas/child_enroll/photos', 'public');
            }

            if ($request->hasFile('pob')) {
                if ($childEnrollment->pob && Storage::disk('public')->exists($childEnrollment->pob)) {
                    Storage::disk('public')->delete($childEnrollment->pob);
                }
                $updateData['pob'] = $request->file('pob')->store('aadhar_applied_datas/child_enroll/documents', 'public');
            }

            if ($request->hasFile('invoice')) {
                if ($childEnrollment->invoice && Storage::disk('public')->exists($childEnrollment->invoice)) {
                    Storage::disk('public')->delete($childEnrollment->invoice);
                }
                $updateData['invoice'] = $request->file('invoice')->store('aadhar_applied_datas/child_enroll/invoices', 'public');
            }

            // Handle fingerprint updates (intentionally skipped here)

            // Refund on 0->2; Deduct on 2->0 or 2->1 (mirror mobile update behavior)
            $newStatus = (string) $request->status;
            if ($oldStatus === '0' && $newStatus === '2') {
                $serviceStatus = ServiceStatus::where('slug', 'child-enroll')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $refundResult = ServiceTransactionHelper::processServiceRefund(
                    serviceSlug: 'child-enroll',
                    userId: $childEnrollment->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $childEnrollment->id,
                        'aadhaar_no' => $childEnrollment->aadhaar_no,
                        'full_name' => $childEnrollment->full_name,
                        'purpose_id' => $childEnrollment->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Refund for rejected Aadhar Child Enrollment Service'
                );

                if (!$refundResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $refundResult['message']);
                }
            } elseif ($oldStatus === '2' && ($newStatus === '0' || $newStatus === '1')) {
                $serviceStatus = ServiceStatus::where('slug', 'child-enroll')->first();
                $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 0;

                $paymentResult = ServiceTransactionHelper::processServicePayment(
                    serviceSlug: 'child-enroll',
                    userId: $childEnrollment->appliedby,
                    amount: $serviceAmount,
                    requestData: [
                        'original_request_id' => $childEnrollment->id,
                        'aadhaar_no' => $childEnrollment->aadhaar_no,
                        'full_name' => $childEnrollment->full_name,
                        'purpose_id' => $childEnrollment->purpose_id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus
                    ],
                    customReason: 'Reprocessing charge for Aadhar Child Enrollment Service'
                );

                if (!$paymentResult['success']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', $paymentResult['message']);
                }
            }

            $childEnrollment->update($updateData);

            DB::commit();

            return redirect()->route('admin.childEnroll')
                ->with('success', 'Child enrollment request updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Child Enrollment Update Error', [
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
     * Show fingerprint images viewer page
     */
    public function editFinger($id)
    {
        $childEnrollment = AadharAppliedData::with('appliedByUser')
            ->where('purpose_id', '8')
            ->findOrFail($id);

        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $childEnrollment->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.childEnroll.edit_finger', compact('childEnrollment', 'fingerData'));
    }

    public function editFingerAll($id)
    {
        $childEnrollment = AadharAppliedData::with('appliedByUser')
            ->where('purpose_id', '8')
            ->findOrFail($id);

        $fingerData = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'finger' . $i;
            $filePath = $childEnrollment->{$key};

            if ($filePath && Storage::disk('public')->exists($filePath)) {
                $fingerData[$key] = Storage::disk('public')->get($filePath);
            } else {
                $fingerData[$key] = null;
            }
        }

        return view('admin.aadharService.childEnroll.edit_fingerall', compact('childEnrollment', 'fingerData'));
    }

    // Removed dedicated status page; status controls are on the edit page

    /**
     * Stream stored file (photo or pob) for a given record
     */
    public function viewFile(Request $request, $id, $field)
    {
        $allowed = ['photo', 'pob'];
        if (!in_array($field, $allowed, true)) {
            abort(404);
        }

        $childEnrollment = AadharAppliedData::where('purpose_id', '8')->findOrFail($id);
        $path = $childEnrollment->{$field};

        if (empty($path) || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        // Force download when ?download=1
        if ($request->boolean('download')) {
            return Storage::disk('public')->download($path, basename($path));
        }

        // Inline response with correct content-type
        $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    /**
     * Update the status of a child enrollment request
     */
    public function updateStatus(Request $request, $id)
    {
        $childEnrollment = AadharAppliedData::where('purpose_id', '8')->findOrFail($id);
        $serviceSlug = 'child-enroll';
        $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
        $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 100;

        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: AadharAppliedData::class,
            serviceSlug: $serviceSlug,
            newStatus: $request->status,
            amount: $serviceAmount,
            customReason: "Refund for rejected Aadhar Child Enrollment Service"
        );

        return response()->json($result);
    }

    /**
     * Remove the specified child enrollment request
     */
    public function destroy($id)
    {
        try {
            $childEnrollment = AadharAppliedData::where('purpose_id', '8')->findOrFail($id);

            // Delete files
            if (!empty($childEnrollment->photo) && Storage::disk('public')->exists($childEnrollment->photo)) {
                Storage::disk('public')->delete($childEnrollment->photo);
            }
            if (!empty($childEnrollment->pob) && Storage::disk('public')->exists($childEnrollment->pob)) {
                Storage::disk('public')->delete($childEnrollment->pob);
            }

            for ($i = 1; $i <= 5; $i++) {
                $fingerKey = 'finger' . $i;
                $path = $childEnrollment->{$fingerKey} ?? null;
                if (!empty($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            $serviceSlug = 'child-enroll';
            $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
            $serviceAmount = $serviceStatus ? $serviceStatus->present_amount : 100;

            $result = GenericServiceHelper::deleteServiceData(
                dataId: $id,
                modelClass: AadharAppliedData::class,
                serviceSlug: $serviceSlug,
                amount: $serviceAmount,
                customReason: "Refund for deleted Aadhar Child Enrollment Service"
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete request: ' . $e->getMessage()], 500);
        }
    }
}
