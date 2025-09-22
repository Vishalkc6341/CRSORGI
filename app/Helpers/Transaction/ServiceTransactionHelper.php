<?php

namespace App\Helpers\Transaction;

use App\Models\ServiceStatus;
use App\Helpers\Transaction\TransactionHelper;
use Illuminate\Support\Facades\DB;

class ServiceTransactionHelper
{
    /**
     * Process service payment when user adds data
     * 
     * @param string $serviceSlug The service slug (e.g., 'mobile-update', 'aadhar-service')
     * @param int $userId User ID who is using the service
     * @param float $amount The amount to deduct
     * @param array $requestData Additional data to include in transaction metadata
     * @param string $customReason Custom reason for the transaction (optional)
     * @return array Result array with success status and message
     */
    public static function processServicePayment(
        string $serviceSlug,
        int $userId,
        float $amount,
        array $requestData = [],
        string $customReason = null
    ): array {
        try {
            DB::beginTransaction();

            // Get the service status for validation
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

            if ($amount <= 0) {
                // Service is free, no payment needed
                DB::commit();
                return [
                    'success' => true,
                    'message' => 'Service is free, no payment required',
                    'amount' => 0
                ];
            }

            // Deduct money
            $reason = $customReason ?: "Service: {$serviceStatus->title}";
            $transactionResult = TransactionHelper::deductMoney(
                userId: $userId,
                amount: $amount,
                reason: $reason,
                adminId: auth()->id(),
                referenceId: strtoupper($serviceSlug) . '_' . time(),
                metadata: array_merge($requestData, [
                    'service_id' => $serviceStatus->id,
                    'service_title' => $serviceStatus->title,
                    'service_slug' => $serviceSlug
                ])
            );
            
            if (!$transactionResult['success']) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'Payment failed: ' . $transactionResult['message']
                ];
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Payment processed successfully',
                'amount' => $amount,
                'transaction' => $transactionResult['transaction'],
                'new_balance' => $transactionResult['balance_after']
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process service refund when user deletes pending data
     * 
     * @param string $serviceSlug The service slug
     * @param int $userId User ID to refund
     * @param float $amount The amount to refund
     * @param array $requestData Additional data to include in transaction metadata
     * @param string $customReason Custom reason for the refund (optional)
     * @return array Result array with success status and message
     */
    public static function processServiceRefund(
        string $serviceSlug,
        int $userId,
        float $amount,
        array $requestData = [],
        string $customReason = null
    ): array {
        try {
            DB::beginTransaction();

            // Get the service status for validation
            $serviceStatus = ServiceStatus::where('slug', $serviceSlug)->first();
            
            if (!$serviceStatus) {
                return [
                    'success' => false,
                    'message' => 'Service not found'
                ];
            }

            if ($amount <= 0) {
                // Service was free, no refund needed
                DB::commit();
                return [
                    'success' => true,
                    'message' => 'Service was free, no refund needed',
                    'amount' => 0
                ];
            }

            // Add money back
            $reason = $customReason ?: "Refund for cancelled {$serviceStatus->title}";
            $refundResult = TransactionHelper::addMoney(
                userId: $userId,
                amount: $amount,
                reason: $reason,
                adminId: auth()->id(),
                referenceId: strtoupper($serviceSlug) . '_REFUND_' . time(),
                metadata: array_merge($requestData, [
                    'service_id' => $serviceStatus->id,
                    'service_title' => $serviceStatus->title,
                    'service_slug' => $serviceSlug,
                    'refund_type' => 'cancellation'
                ])
            );
            
            if (!$refundResult['success']) {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'Refund failed: ' . $refundResult['message']
                ];
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Refund processed successfully',
                'amount' => $amount,
                'transaction' => $refundResult['transaction'],
                'new_balance' => $refundResult['balance_after']
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Refund processing failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if user can delete/refund based on status
     * 
     * @param string $currentStatus Current status of the request
     * @return bool True if refund is allowed
     */
    public static function canRefund(string $currentStatus): bool
    {
        // Only allow refund for pending requests
        return $currentStatus === '0' || $currentStatus === 0;
    }

    /**
     * Get service pricing information
     * 
     * @param string $serviceSlug The service slug
     * @return array Service pricing info
     */
    public static function getServicePricing(string $serviceSlug): array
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
}
