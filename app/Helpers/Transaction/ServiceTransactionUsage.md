# Service Transaction Helper Usage Guide

## Overview
The `ServiceTransactionHelper` provides easy-to-use methods for handling automatic money deduction and refunds when users add/delete data in your application.

## Basic Usage

### 1. When User Adds Data (Store Method)

```php
use App\Helpers\Transaction\ServiceTransactionHelper;

public function store(Request $request)
{
    try {
        DB::beginTransaction();

        // Your existing data creation logic
        $data = YourModel::create([
            'field1' => $request->field1,
            'field2' => $request->field2,
            // ... other fields
        ]);

        // Process payment for the service
        $paymentResult = ServiceTransactionHelper::processServicePayment(
            serviceSlug: 'mobile-update', // or your service slug
            userId: auth()->id(),
            requestData: [
                'request_id' => $data->id,
                'aadhaar_no' => $request->aadhaar_no,
                'full_name' => $request->full_name,
                'purpose' => $request->purpose
            ],
            customReason: "Aadhar Mobile Update Service - {$request->purpose}"
        );

        if (!$paymentResult['success']) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', $paymentResult['message']);
        }

        DB::commit();

        return redirect()->route('your.route')
            ->with('success', 'Data submitted successfully! ' . $paymentResult['message']);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to submit: ' . $e->getMessage());
    }
}
```

### 2. When User Deletes Data (Destroy Method)

```php
public function destroy($id)
{
    try {
        DB::beginTransaction();
        
        $data = YourModel::findOrFail($id);

        // Check if user can delete this record
        if (auth()->user()->role_id !== 1 && $data->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Process refund only if status is pending
        if (ServiceTransactionHelper::canRefund($data->status)) {
            $refundResult = ServiceTransactionHelper::processServiceRefund(
                serviceSlug: 'mobile-update',
                userId: $data->user_id,
                requestData: [
                    'original_request_id' => $data->id,
                    'aadhaar_no' => $data->aadhaar_no,
                    'full_name' => $data->full_name,
                    'purpose' => $data->purpose
                ],
                customReason: "Refund for cancelled Aadhar Mobile Update Service"
            );

            if (!$refundResult['success']) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => $refundResult['message']], 500);
            }
        }

        // Delete the record
        $data->delete();

        DB::commit();

        $message = 'Data deleted successfully';
        if (ServiceTransactionHelper::canRefund($data->status)) {
            $message .= ' and amount refunded to your account';
        }

        return response()->json(['success' => true, 'message' => $message]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Failed to delete: ' . $e->getMessage()], 500);
    }
}
```

### 3. When Admin Changes Status (Update Status Method)

```php
public function updateStatus(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $data = YourModel::findOrFail($id);
        $oldStatus = $data->status;
        $newStatus = $request->status;

        // Update the status
        $data->update(['status' => $newStatus]);

        // Handle refund if status changed from pending to rejected
        if ($oldStatus == '0' && $newStatus == '2') { // 0=pending, 2=rejected
            $refundResult = ServiceTransactionHelper::processServiceRefund(
                serviceSlug: 'mobile-update',
                userId: $data->user_id,
                requestData: [
                    'original_request_id' => $data->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus
                ],
                customReason: "Refund for rejected Aadhar Mobile Update Service"
            );

            if (!$refundResult['success']) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => $refundResult['message']], 500);
            }
        }

        DB::commit();

        $statusText = ['0' => 'Pending', '1' => 'Approved', '2' => 'Rejected'][$newStatus] ?? 'Unknown';
        $message = "Status updated to {$statusText} successfully";
        
        if ($oldStatus == '0' && $newStatus == '2') {
            $message .= ' and amount refunded to user account';
        }

        return response()->json(['success' => true, 'message' => $message]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Failed to update status: ' . $e->getMessage()], 500);
    }
}
```

## Available Methods

### `processServicePayment($serviceSlug, $userId, $requestData, $customReason)`
- Processes payment when user adds data
- Automatically deducts money from user account
- Records transaction history
- Returns success/error response

### `processServiceRefund($serviceSlug, $userId, $requestData, $customReason)`
- Processes refund when user deletes pending data
- Automatically adds money back to user account
- Records transaction history
- Returns success/error response

### `canRefund($currentStatus)`
- Checks if refund is allowed based on current status
- Returns true only for pending requests (status = '0' or 0)

### `getServicePricing($serviceSlug)`
- Gets service pricing information
- Returns service details and pricing

## Service Slugs

Make sure to create service statuses with these slugs in your admin panel:

- `mobile-update` - For Aadhar mobile update service
- `aadhar-service` - For general Aadhar services
- `pan-service` - For PAN card services
- `voter-id-service` - For Voter ID services
- etc.

## Status Codes

- `0` or `'0'` - Pending (allows refund)
- `1` or `'1'` - Approved (no refund)
- `2` or `'2'` - Rejected (allows refund)

## Error Handling

All methods return an array with:
- `success` - Boolean indicating success/failure
- `message` - Human-readable message
- `amount` - Amount processed (if applicable)
- `transaction` - Transaction object (if applicable)
- `new_balance` - User's new balance (if applicable)

## Database Transactions

Always wrap your controller methods with database transactions to ensure data consistency:

```php
try {
    DB::beginTransaction();
    
    // Your logic here
    // ServiceTransactionHelper calls
    
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    // Handle error
}
```

## Integration with Existing Code

The helper is designed to work with your existing controllers. Simply add the payment/refund logic to your existing store/destroy methods without changing the core functionality.

## Example: Complete Controller Method

```php
<?php

namespace App\Http\Controllers;

use App\Helpers\Transaction\ServiceTransactionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YourController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'field1' => 'required',
            'field2' => 'required',
            // ... other validation rules
        ]);

        try {
            DB::beginTransaction();

            // Create your data
            $data = YourModel::create($request->all());

            // Process payment
            $paymentResult = ServiceTransactionHelper::processServicePayment(
                serviceSlug: 'your-service-slug',
                userId: auth()->id(),
                requestData: [
                    'request_id' => $data->id,
                    'field1' => $request->field1,
                    'field2' => $request->field2
                ]
            );

            if (!$paymentResult['success']) {
                DB::rollBack();
                return redirect()->back()
                    ->withInput()
                    ->with('error', $paymentResult['message']);
            }

            DB::commit();

            return redirect()->route('your.route')
                ->with('success', 'Data submitted successfully! Payment: ' . $paymentResult['formatted_amount']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit: ' . $e->getMessage());
        }
    }
}
```

This helper makes it easy to integrate automatic payment processing into any controller in your application!
