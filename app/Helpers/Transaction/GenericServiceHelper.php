<?php

namespace App\Helpers\Transaction;

use App\Models\ServiceStatus;
use App\Helpers\Transaction\TransactionHelper;
use Illuminate\Support\Facades\DB;

class GenericServiceHelper
{
    /**
     * Generic method to handle any service data submission with automatic payment
     * 
     * @param string $serviceSlug The service slug (e.g., 'mobile-update', 'pan-card', 'voter-id')
     * @param int $userId User ID who is using the service
     * @param float $amount The amount to deduct
     * @param array $requestData The validated request data
     * @param string $modelClass The model class name (e.g., 'App\Models\MobileUpdate')
     * @param array $additionalFields Additional fields to store in the model
     * @param string $customReason Custom reason for the transaction (optional)
     * @return array Result array with success status, message, and created data
     */
    public static function submitServiceData(
        string $serviceSlug,
        int $userId,
        float $amount,
        array $requestData,
        string $modelClass,
        array $additionalFields = [],
        string $customReason = null
    ): array {
        try {
            DB::beginTransaction();

            // Get service status for validation
            $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
            
            if (!$serviceStatus) {
                return [
                    'success' => false,
                    'message' => 'Service not found'
                ];
            }

            if (!$serviceStatus->service_status) {
                return [
                    'success' => false,
                    'message' => 'Service is currently inactive'
                ];
            }

            // Process payment if service has pricing
            if ($amount > 0) {
                $paymentResult = TransactionHelper::deductMoney(
                    userId: $userId,
                    amount: $amount,
                    reason: $customReason ?: "Service: {$serviceStatus->title}",
                    adminId: auth()->id(),
                    referenceId: strtoupper($serviceSlug) . '_' . time(),
                    metadata: array_merge($requestData, [
                        'service_id' => $serviceStatus->id,
                        'service_title' => $serviceStatus->title,
                        'service_slug' => $serviceSlug
                    ])
                );
                
                if (!$paymentResult['success']) {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'message' => 'Payment failed: ' . $paymentResult['message']
                    ];
                }
            }

            // Prepare data for model creation
            $modelData = array_merge($requestData, $additionalFields, [
                'appliedby' => $userId,
                'status' => '0' // Default to pending
            ]);

            // Create the data using the specified model
            $createdData = $modelClass::create($modelData);

            DB::commit();

            $message = 'Data submitted successfully!';
            if ($amount > 0) {
                $message .= ' Payment of ₹' . number_format($amount, 2) . ' deducted from your account.';
            }

            return [
                'success' => true,
                'message' => $message,
                'data' => $createdData,
                'amount' => $amount,
                'transaction' => $paymentResult['transaction'] ?? null
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to submit data: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generic method to handle data deletion with automatic refund
     * 
     * @param int $dataId The ID of the data to delete
     * @param string $modelClass The model class name
     * @param string $serviceSlug The service slug
     * @param float $amount The amount to refund
     * @param string $userIdField The field name that contains user ID (default: 'appliedby')
     * @param string $statusField The field name that contains status (default: 'status')
     * @param string $customReason Custom reason for the refund (optional)
     * @return array Result array with success status and message
     */
    public static function deleteServiceData(
        int $dataId,
        string $modelClass,
        string $serviceSlug,
        float $amount,
        string $userIdField = 'appliedby',
        string $statusField = 'status',
        string $customReason = null
    ): array {
        try {
            DB::beginTransaction();
            
            $data = $modelClass::findOrFail($dataId);

            // Check if user can delete this record
            if (auth()->user()->role_id !== 1 && $data->$userIdField !== auth()->id()) {
                return [
                    'success' => false,
                    'message' => 'Unauthorized to delete this request'
                ];
            }

            // Process refund only if status is pending
            if ($data->$statusField == '0' || $data->$statusField == 0) {
                $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
                
                if ($serviceStatus && $amount > 0) {
                    $refundResult = TransactionHelper::addMoney(
                        userId: $data->$userIdField,
                        amount: $amount,
                        reason: $customReason ?: "Refund for cancelled {$serviceStatus->title}",
                        adminId: auth()->id(),
                        referenceId: strtoupper($serviceSlug) . '_REFUND_' . time(),
                        metadata: [
                            'service_id' => $serviceStatus->id,
                            'service_title' => $serviceStatus->title,
                            'service_slug' => $serviceSlug,
                            'original_request_id' => $dataId,
                            'refund_reason' => 'Request cancelled by user'
                        ]
                    );
                    
                    if (!$refundResult['success']) {
                        DB::rollBack();
                        return [
                            'success' => false,
                            'message' => 'Refund failed: ' . $refundResult['message']
                        ];
                    }
                }
            }

            // Delete the record
            $data->delete();

            DB::commit();

            $message = 'Data deleted successfully';
            if (($data->$statusField == '0' || $data->$statusField == 0) && $amount > 0) {
                $message .= ' and amount refunded to your account';
            }

            return [
                'success' => true,
                'message' => $message
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to delete data: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generic method to handle status updates with automatic refund for rejections
     * 
     * @param int $dataId The ID of the data to update
     * @param string $modelClass The model class name
     * @param string $serviceSlug The service slug
     * @param string $newStatus The new status
     * @param float $amount The amount to refund if rejected
     * @param string $userIdField The field name that contains user ID (default: 'appliedby')
     * @param string $statusField The field name that contains status (default: 'status')
     * @param string $customReason Custom reason for the refund (optional)
     * @return array Result array with success status and message
     */
    public static function updateServiceStatus(
        int $dataId,
        string $modelClass,
        string $serviceSlug,
        string $newStatus,
        float $amount,
        string $userIdField = 'appliedby',
        string $statusField = 'status',
        string $customReason = null
    ): array {
        try {
            DB::beginTransaction();
            
            $data = $modelClass::findOrFail($dataId);
            $oldStatus = $data->$statusField;

            // Update the status with tracking information
            $data->update([
                $statusField => $newStatus,
                'status_update_by' => auth()->id(),
                'status_update_date' => now()
            ]);

            // Handle refund if status changed from pending to rejected
            if (($oldStatus == '0' || $oldStatus == 0) && ($newStatus == '2' || $newStatus == 2)) {
                $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
                
                if ($serviceStatus && $amount > 0) {
                    $refundResult = TransactionHelper::addMoney(
                        userId: $data->$userIdField,
                        amount: $amount,
                        reason: $customReason ?: "Refund for rejected {$serviceStatus->title}",
                        adminId: auth()->id(),
                        referenceId: strtoupper($serviceSlug) . '_REJECT_REFUND_' . time(),
                        metadata: [
                            'service_id' => $serviceStatus->id,
                            'service_title' => $serviceStatus->title,
                            'service_slug' => $serviceSlug,
                            'original_request_id' => $dataId,
                            'old_status' => $oldStatus,
                            'new_status' => $newStatus,
                            'refund_reason' => 'Request rejected by admin'
                        ]
                    );
                    
                    if (!$refundResult['success']) {
                        DB::rollBack();
                        return [
                            'success' => false,
                            'message' => 'Refund failed: ' . $refundResult['message']
                        ];
                    }
                }
            }

            DB::commit();

            $statusText = ['0' => 'Pending', '1' => 'Approved', '2' => 'Rejected'][$newStatus] ?? 'Unknown';
            $message = "Status updated to {$statusText} successfully";
            
            if (($oldStatus == '0' || $oldStatus == 0) && ($newStatus == '2' || $newStatus == 2) && $amount > 0) {
                $message .= ' and amount refunded to user account';
            }

            return [
                'success' => true,
                'message' => $message
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get service information by slug
     * 
     * @param string $serviceSlug The service slug
     * @return array Service information
     */
    public static function getServiceInfo(string $serviceSlug): array
    {
        $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
        
        if (!$serviceStatus) {
            return [
                'success' => false,
                'message' => 'Service not found'
            ];
        }

        return [
            'success' => true,
            'service' => $serviceStatus,
            'amount' => $serviceStatus->present_amount,
            'formatted_amount' => $serviceStatus->formatted_present_amount,
            'is_free' => $serviceStatus->present_amount <= 0,
            'is_active' => $serviceStatus->service_status
        ];
    }

    /**
     * Check if refund is allowed based on status
     * 
     * @param mixed $status Current status
     * @return bool True if refund is allowed
     */
    public static function canRefund($status): bool
    {
        return $status === '0' || $status === 0;
    }
}
