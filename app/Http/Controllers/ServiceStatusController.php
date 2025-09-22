<?php

namespace App\Http\Controllers;

use App\Models\ServiceStatus;
use App\Helpers\Transaction\TransactionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviceStatuses = ServiceStatus::orderBy('created_at', 'asc')->get();
        return view('admin.serviceStatus.index', compact('serviceStatuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.serviceStatus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'alert' => 'nullable|string',
            'hindi_alert' => 'nullable|string',
            'header_slider' => 'nullable|string',
            'slider' => 'nullable|string',
            'hindi_slider' => 'nullable|string',
            'alert_status' => 'boolean',
            'header_slider_status' => 'boolean',
            'slider_status' => 'boolean',
            'service_status' => 'boolean',
            'present_amount' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        ServiceStatus::create($data);

        return redirect()->route('admin.serviceStatus.index')
            ->with('success', 'Service status created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceStatus $serviceStatus)
    {
        return view('admin.serviceStatus.show', compact('serviceStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceStatus $serviceStatus)
    {
        return view('admin.serviceStatus.edit', compact('serviceStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceStatus $serviceStatus)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'alert' => 'nullable|string',
            'hindi_alert' => 'nullable|string',
            'header_slider' => 'nullable|string',
            'slider' => 'nullable|string',
            'hindi_slider' => 'nullable|string',
            'alert_status' => 'boolean',
            'header_slider_status' => 'boolean',
            'slider_status' => 'boolean',
            'service_status' => 'boolean',
            'present_amount' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        // Check if present_amount is being updated
        if (isset($data['present_amount']) && $data['present_amount'] != $serviceStatus->present_amount) {
            // Store old amount before updating
            $data['old_amount'] = $serviceStatus->present_amount;
        }

        $serviceStatus->update($data);

        return redirect()->route('admin.serviceStatus.index')
            ->with('success', 'Service status updated successfully!');
    }

    /**
     * Update service status via AJAX
     */
    public function updateStatus(Request $request, ServiceStatus $serviceStatus)
    {
        $request->validate([
            'field' => 'required|string|in:alert_status,header_slider_status,slider_status,service_status',
            'value' => 'required|boolean'
        ]);

        $serviceStatus->update([
            $request->field => $request->value
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
            'data' => $serviceStatus
        ]);
    }

    /**
     * Use service and deduct money from user
     */
    public function useService(Request $request, ServiceStatus $serviceStatus)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:255'
        ]);

        if (!$serviceStatus->service_status) {
            return response()->json([
                'success' => false,
                'message' => 'This service is currently inactive'
            ], 400);
        }

        if ($serviceStatus->present_amount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Service amount not set'
            ], 400);
        }

        // Use TransactionHelper to deduct money
        $result = TransactionHelper::deductMoney(
            userId: $request->user_id,
            amount: $serviceStatus->present_amount,
            reason: "Service: {$serviceStatus->title} - " . ($request->notes ?: 'Service usage'),
            adminId: auth()->id(),
            referenceId: 'SERVICE_' . $serviceStatus->id . '_' . time(),
            metadata: [
                'service_id' => $serviceStatus->id,
                'service_title' => $serviceStatus->title,
                'service_slug' => $serviceStatus->slug,
                'usage_notes' => $request->notes
            ]
        );

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Service used successfully! Money deducted from user account.',
                'transaction' => $result['transaction'],
                'new_balance' => $result['balance_after']
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 400);
        }
    }

    /**
     * Get service pricing information
     */
    public function getPricing(ServiceStatus $serviceStatus)
    {
        return response()->json([
            'service_id' => $serviceStatus->id,
            'service_title' => $serviceStatus->title,
            'present_amount' => $serviceStatus->present_amount,
            'old_amount' => $serviceStatus->old_amount,
            'formatted_present_amount' => $serviceStatus->formatted_present_amount,
            'formatted_old_amount' => $serviceStatus->formatted_old_amount,
            'has_amount_changed' => $serviceStatus->hasAmountChanged(),
            'service_active' => $serviceStatus->service_status
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceStatus $serviceStatus)
    {
        $serviceStatus->delete();

        return redirect()->route('admin.serviceStatus.index')
            ->with('success', 'Service status deleted successfully!');
    }
}
