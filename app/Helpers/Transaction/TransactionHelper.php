<?php

namespace App\Helpers\Transaction;

use App\Models\User;
use App\Models\TransactionHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TransactionHelper
{
    /**
     * Record a transaction in the transaction history
     * 
     * @param int $userId The user ID for whom the transaction is being recorded
     * @param string $transactionType 'credit' or 'debit'
     * @param float $amount The transaction amount
     * @param string $description Description/notes for the transaction
     * @param int|null $adminId The admin ID who processed the transaction (optional, defaults to current user)
     * @param string|null $referenceId Custom reference ID (optional, auto-generated if not provided)
     * @param string $status Transaction status (default: 'completed')
     * @param array $metadata Additional metadata (optional)
     * @return array Result array with success status, message, and transaction data
     */


    //  not using anywhre
    public static function recordTransaction(
        int $userId,
        string $transactionType,
        float $amount,
        string $description,
        ?int $adminId = null,
        ?string $referenceId = null,
        string $status = 'completed',
        array $metadata = []
    ): array {
        try {
            DB::beginTransaction();

            // Get the user
            $user = User::findOrFail($userId);
            $balanceBefore = $user->balance ?? 0;

            // Validate transaction type
            if (!in_array($transactionType, ['credit', 'debit'])) {
                throw new \InvalidArgumentException('Transaction type must be either "credit" or "debit"');
            }

            // Calculate new balance
            if ($transactionType === 'credit') {
                $balanceAfter = $balanceBefore + $amount;
            } else {
                // For debit, check if user has sufficient balance
                if ($balanceBefore < $amount) {
                    throw new \Exception('Insufficient balance. User has ₹' . number_format($balanceBefore, 2) . ' but trying to debit ₹' . number_format($amount, 2));
                }
                $balanceAfter = $balanceBefore - $amount;
            }

            // Update user balance
            $user->update(['balance' => $balanceAfter]);

            // Generate reference ID if not provided
            if (!$referenceId) {
                $referenceId = strtoupper($transactionType) . '_' . time() . '_' . $userId;
            }

            // Set admin ID if not provided
            if (!$adminId) {
                $adminId = Auth::id() ?? 1; // Default to admin ID 1 if no authenticated user
            }

            // Create transaction record
            $transaction = TransactionHistory::create([
                'user_id' => $userId,
                'admin_id' => $adminId,
                'transaction_type' => $transactionType,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
                'reference_id' => $referenceId,
                'status' => $status,
                'metadata' => array_merge($metadata, [
                    'processed_at' => now()->toDateTimeString(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ])
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Transaction recorded successfully',
                'transaction' => $transaction,
                'user' => $user->fresh(),
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'amount' => $amount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Transaction failed: ' . $e->getMessage(), [
                'user_id' => $userId,
                'transaction_type' => $transactionType,
                'amount' => $amount,
                'description' => $description
            ]);

            return [
                'success' => false,
                'message' => 'Transaction failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Deduct money from user's balance
     * 
     * @param int $userId The user ID
     * @param float $amount Amount to deduct
     * @param string $reason Reason for deduction (notes)
     * @param int|null $adminId Admin who processed the deduction
     * @param string|null $referenceId Custom reference ID
     * @param array $metadata Additional metadata
     * @return array Result array
     */
    public static function deductMoney(
        int $userId,
        float $amount,
        string $reason,
        ?int $adminId = null,
        ?string $referenceId = null,
        array $metadata = []
    ): array {
        return self::recordTransaction(
            $userId,
            'debit',
            $amount,
            $reason,
            $adminId,
            $referenceId,
            'completed',
            array_merge($metadata, ['action' => 'money_deduction'])
        );
    }

    /**
     * Add money to user's balance
     * 
     * @param int $userId The user ID
     * @param float $amount Amount to add
     * @param string $reason Reason for adding money (notes)
     * @param int|null $adminId Admin who processed the addition
     * @param string|null $referenceId Custom reference ID
     * @param array $metadata Additional metadata
     * @return array Result array
     */
    public static function addMoney(
        int $userId,
        float $amount,
        string $reason,
        ?int $adminId = null,
        ?string $referenceId = null,
        array $metadata = []
    ): array {
        return self::recordTransaction(
            $userId,
            'credit',
            $amount,
            $reason,
            $adminId,
            $referenceId,
            'completed',
            array_merge($metadata, ['action' => 'money_addition'])
        );
    }

    /**
     * Transfer money between users
     * 
     * @param int $fromUserId User ID to deduct from
     * @param int $toUserId User ID to add to
     * @param float $amount Amount to transfer
     * @param string $reason Reason for transfer
     * @param int|null $adminId Admin who processed the transfer
     * @param array $metadata Additional metadata
     * @return array Result array
     */
    public static function transferMoney(
        int $fromUserId,
        int $toUserId,
        float $amount,
        string $reason,
        ?int $adminId = null,
        array $metadata = []
    ): array {
        try {
            DB::beginTransaction();

            $referenceId = 'TRANSFER_' . time() . '_' . $fromUserId . '_' . $toUserId;

            // Deduct from sender
            $deductResult = self::deductMoney(
                $fromUserId,
                $amount,
                "Transfer to User ID: {$toUserId} - {$reason}",
                $adminId,
                $referenceId . '_DEBIT',
                array_merge($metadata, ['transfer_type' => 'outgoing', 'recipient_id' => $toUserId])
            );

            if (!$deductResult['success']) {
                throw new \Exception($deductResult['message']);
            }

            // Add to recipient
            $addResult = self::addMoney(
                $toUserId,
                $amount,
                "Transfer from User ID: {$fromUserId} - {$reason}",
                $adminId,
                $referenceId . '_CREDIT',
                array_merge($metadata, ['transfer_type' => 'incoming', 'sender_id' => $fromUserId])
            );

            if (!$addResult['success']) {
                throw new \Exception($addResult['message']);
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Money transferred successfully',
                'reference_id' => $referenceId,
                'deduct_transaction' => $deductResult['transaction'],
                'add_transaction' => $addResult['transaction'],
                'amount' => $amount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Transfer failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get user's transaction history
     * 
     * @param int $userId User ID
     * @param int $limit Number of records to return (default: 50)
     * @param string|null $transactionType Filter by transaction type
     * @param string|null $status Filter by status
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getUserTransactionHistory(
        int $userId,
        int $limit = 50,
        ?string $transactionType = null,
        ?string $status = null
    ) {
        $query = TransactionHistory::where('user_id', $userId)
            ->with(['user', 'admin'])
            ->orderBy('created_at', 'desc')
            ->limit($limit);

        if ($transactionType) {
            $query->where('transaction_type', $transactionType);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    /**
     * Get user's current balance
     * 
     * @param int $userId User ID
     * @return float Current balance
     */
    public static function getUserBalance(int $userId): float
    {
        $user = User::findOrFail($userId);
        return $user->balance ?? 0;
    }

    /**
     * Get transaction statistics for a user
     * 
     * @param int $userId User ID
     * @param string|null $dateFrom Start date (Y-m-d format)
     * @param string|null $dateTo End date (Y-m-d format)
     * @return array Statistics array
     */
    public static function getUserTransactionStats(
        int $userId,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        $query = TransactionHistory::where('user_id', $userId);

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return [
            'total_credits' => $query->clone()->credits()->sum('amount'),
            'total_debits' => $query->clone()->debits()->sum('amount'),
            'total_transactions' => $query->clone()->count(),
            'completed_transactions' => $query->clone()->completed()->count(),
            'current_balance' => self::getUserBalance($userId)
        ];
    }

    /**
     * Refund a transaction (reverse a previous transaction)
     * 
     * @param int $transactionId Original transaction ID to refund
     * @param string $reason Reason for refund
     * @param int|null $adminId Admin processing the refund
     * @return array Result array
     */
    public static function refundTransaction(
        int $transactionId,
        string $reason,
        ?int $adminId = null
    ): array {
        try {
            $originalTransaction = TransactionHistory::findOrFail($transactionId);
            
            $reverseType = $originalTransaction->transaction_type === 'credit' ? 'debit' : 'credit';
            $referenceId = 'REFUND_' . $originalTransaction->reference_id;

            return self::recordTransaction(
                $originalTransaction->user_id,
                $reverseType,
                $originalTransaction->amount,
                "Refund for Transaction #{$transactionId} - {$reason}",
                $adminId,
                $referenceId,
                'completed',
                [
                    'refund_for_transaction_id' => $transactionId,
                    'original_reference_id' => $originalTransaction->reference_id,
                    'refund_reason' => $reason
                ]
            );

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Refund failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ];
        }
    }
}
