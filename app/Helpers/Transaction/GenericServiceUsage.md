# Generic Service Helper Usage Guide

## Overview
The `GenericServiceHelper` provides a single, reusable solution for handling any service with automatic payment deduction and refunds. No need to repeat code for different services!

## How to Use for Any Service

### 1. For Mobile Update Service (Already Implemented)

```php
// Store method - just 1 function call!
$result = GenericServiceHelper::submitServiceData(
    serviceSlug: 'mobile-update',
    userId: auth()->id(),
    requestData: $requestData,
    modelClass: MobileUpdate::class,
    additionalFields: $additionalFields
);

// Destroy method - just 1 function call!
$result = GenericServiceHelper::deleteServiceData(
    dataId: $id,
    modelClass: MobileUpdate::class,
    serviceSlug: 'mobile-update'
);

// Update status method - just 1 function call!
$result = GenericServiceHelper::updateServiceStatus(
    dataId: $id,
    modelClass: MobileUpdate::class,
    serviceSlug: 'mobile-update',
    newStatus: $request->status
);
```

### 2. For PAN Card Service (Future Example)

```php
// In your PanCardController
use App\Helpers\Transaction\GenericServiceHelper;
use App\Models\PanCard;

class PanCardController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'pan_number' => 'required',
            'dob' => 'required',
            // ... other validation rules
        ]);

        try {
            DB::beginTransaction();

            // Prepare data
            $requestData = [
                'full_name' => $request->full_name,
                'pan_number' => $request->pan_number,
                'dob' => $request->dob,
                'father_name' => $request->father_name,
                // ... other fields
            ];

            // Just call the generic helper - that's it!
            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: 'pan-card',  // Your service slug
                userId: auth()->id(),
                requestData: $requestData,
                modelClass: PanCard::class,  // Your model class
                customReason: "PAN Card Service - {$request->service_type}"
            );

            if (!$result['success']) {
                DB::rollBack();
                return redirect()->back()->with('error', $result['message']);
            }

            DB::commit();
            return redirect()->route('pan.index')->with('success', $result['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // Just call the generic helper - that's it!
        $result = GenericServiceHelper::deleteServiceData(
            dataId: $id,
            modelClass: PanCard::class,
            serviceSlug: 'pan-card'
        );

        return response()->json($result);
    }

    public function updateStatus(Request $request, $id)
    {
        // Just call the generic helper - that's it!
        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: PanCard::class,
            serviceSlug: 'pan-card',
            newStatus: $request->status
        );

        return response()->json($result);
    }
}
```

### 3. For Voter ID Service (Future Example)

```php
// In your VoterIdController
use App\Helpers\Transaction\GenericServiceHelper;
use App\Models\VoterId;

class VoterIdController extends Controller
{
    public function store(Request $request)
    {
        // Validation...
        
        try {
            DB::beginTransaction();

            $requestData = [
                'full_name' => $request->full_name,
                'voter_id' => $request->voter_id,
                'address' => $request->address,
                // ... other fields
            ];

            // Just call the generic helper - that's it!
            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: 'voter-id',
                userId: auth()->id(),
                requestData: $requestData,
                modelClass: VoterId::class
            );

            if (!$result['success']) {
                DB::rollBack();
                return redirect()->back()->with('error', $result['message']);
            }

            DB::commit();
            return redirect()->route('voter.index')->with('success', $result['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $result = GenericServiceHelper::deleteServiceData(
            dataId: $id,
            modelClass: VoterId::class,
            serviceSlug: 'voter-id'
        );

        return response()->json($result);
    }

    public function updateStatus(Request $request, $id)
    {
        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: VoterId::class,
            serviceSlug: 'voter-id',
            newStatus: $request->status
        );

        return response()->json($result);
    }
}
```

## Generic Helper Methods

### 1. `submitServiceData()` - For Adding Data
```php
GenericServiceHelper::submitServiceData(
    serviceSlug: 'your-service-slug',     // Required: Service slug
    userId: auth()->id(),                  // Required: User ID
    requestData: $requestData,             // Required: Array of data
    modelClass: YourModel::class,          // Required: Model class
    additionalFields: $additionalFields,   // Optional: Extra fields
    customReason: 'Custom reason'          // Optional: Custom transaction reason
);
```

### 2. `deleteServiceData()` - For Deleting Data
```php
GenericServiceHelper::deleteServiceData(
    dataId: $id,                           // Required: Data ID
    modelClass: YourModel::class,          // Required: Model class
    serviceSlug: 'your-service-slug',     // Required: Service slug
    userIdField: 'appliedby',              // Optional: User ID field (default: 'appliedby')
    statusField: 'status',                 // Optional: Status field (default: 'status')
    customReason: 'Custom reason'          // Optional: Custom refund reason
);
```

### 3. `updateServiceStatus()` - For Status Updates
```php
GenericServiceHelper::updateServiceStatus(
    dataId: $id,                           // Required: Data ID
    modelClass: YourModel::class,          // Required: Model class
    serviceSlug: 'your-service-slug',     // Required: Service slug
    newStatus: $newStatus,                 // Required: New status
    userIdField: 'appliedby',              // Optional: User ID field
    statusField: 'status',                 // Optional: Status field
    customReason: 'Custom reason'          // Optional: Custom refund reason
);
```

## Setup for New Services

### 1. Create Service Status in Admin Panel
- Go to Admin → Service Status Management
- Create new service with slug (e.g., 'pan-card', 'voter-id')
- Set pricing and enable service

### 2. Create Model (if not exists)
```php
// app/Models/PanCard.php
class PanCard extends Model
{
    protected $fillable = [
        'full_name',
        'pan_number',
        'dob',
        'father_name',
        'appliedby',
        'status',
        // ... other fields
    ];
}
```

### 3. Create Controller
```php
// app/Http/Controllers/PanCardController.php
class PanCardController extends Controller
{
    // Use the generic helper methods as shown above
}
```

### 4. Add Routes
```php
// routes/web.php
Route::resource('pan', PanCardController::class);
Route::post('/pan/{id}/status', [PanCardController::class, 'updateStatus']);
```

## What the Generic Helper Does Automatically

### For `submitServiceData()`:
- ✅ Validates service exists and is active
- ✅ Checks if service has pricing
- ✅ Deducts money from user account
- ✅ Records transaction with metadata
- ✅ Creates the data record
- ✅ Handles all errors and rollbacks

### For `deleteServiceData()`:
- ✅ Checks user authorization
- ✅ Checks if status allows refund (pending only)
- ✅ Refunds money if applicable
- ✅ Records refund transaction
- ✅ Deletes the data record
- ✅ Handles all errors and rollbacks

### For `updateServiceStatus()`:
- ✅ Updates the status
- ✅ Refunds money if changing from pending to rejected
- ✅ Records status change transaction
- ✅ Handles all errors and rollbacks

## Response Format

All methods return:
```php
[
    'success' => true/false,
    'message' => 'Human readable message',
    'data' => $createdData,        // Only for submitServiceData
    'amount' => 100.00,            // Amount processed
    'transaction' => $transaction  // Transaction object
]
```

## Benefits

1. **No Code Repetition** - Write once, use everywhere
2. **Consistent Behavior** - All services work the same way
3. **Automatic Payment Processing** - No need to write payment logic
4. **Automatic Refunds** - Handles refunds automatically
5. **Transaction Safety** - All operations are wrapped in database transactions
6. **Error Handling** - Comprehensive error handling built-in
7. **Easy to Maintain** - Changes in one place affect all services

## Example: Complete Controller for Any Service

```php
<?php

namespace App\Http\Controllers;

use App\Helpers\Transaction\GenericServiceHelper;
use App\Models\YourModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YourServiceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'field1' => 'required',
            'field2' => 'required',
            // ... validation rules
        ]);

        try {
            DB::beginTransaction();

            $result = GenericServiceHelper::submitServiceData(
                serviceSlug: 'your-service-slug',
                userId: auth()->id(),
                requestData: $request->all(),
                modelClass: YourModel::class
            );

            if (!$result['success']) {
                DB::rollBack();
                return redirect()->back()->with('error', $result['message']);
            }

            DB::commit();
            return redirect()->route('your.route')->with('success', $result['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $result = GenericServiceHelper::deleteServiceData(
            dataId: $id,
            modelClass: YourModel::class,
            serviceSlug: 'your-service-slug'
        );

        return response()->json($result);
    }

    public function updateStatus(Request $request, $id)
    {
        $result = GenericServiceHelper::updateServiceStatus(
            dataId: $id,
            modelClass: YourModel::class,
            serviceSlug: 'your-service-slug',
            newStatus: $request->status
        );

        return response()->json($result);
    }
}
```

That's it! Just 3 function calls and you have a complete service with automatic payment processing!
