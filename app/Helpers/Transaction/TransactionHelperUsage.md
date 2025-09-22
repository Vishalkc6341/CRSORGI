# TransactionHelper Usage Guide

The `TransactionHelper` class provides a comprehensive set of functions to manage user transactions, track money deductions, credits, and maintain transaction history. You can use these functions anywhere in your Laravel application.

## Available Functions

### 1. `recordTransaction()` - Main Transaction Function
Records any type of transaction with full tracking.

```php
use App\Helpers\Transaction\TransactionHelper;

// Basic usage
$result = TransactionHelper::recordTransaction(
    userId: 1,                    // User ID
    transactionType: 'debit',     // 'credit' or 'debit'
    amount: 100.50,              // Amount
    description: 'Service fee payment', // Notes/Reason
    adminId: 2,                  // Admin who processed (optional)
    referenceId: 'SERVICE_001',  // Custom reference (optional)
    status: 'completed',         // Transaction status (optional)
    metadata: ['service' => 'Aadhar'] // Additional data (optional)
);

if ($result['success']) {
    echo "Transaction successful! New balance: ₹" . $result['balance_after'];
} else {
    echo "Transaction failed: " . $result['message'];
}
```

### 2. `deductMoney()` - Deduct Money from User
Convenient function to deduct money from a user's balance.

```php
// Deduct money with reason
$result = TransactionHelper::deductMoney(
    userId: 1,
    amount: 50.00,
    reason: 'Aadhar verification service fee',
    adminId: 2, // Optional - defaults to current authenticated user
    referenceId: 'AADHAR_FEE_001', // Optional - auto-generated if not provided
    metadata: ['service_type' => 'aadhar', 'verification_id' => '12345']
);

if ($result['success']) {
    echo "Money deducted successfully!";
    echo "Balance before: ₹" . $result['balance_before'];
    echo "Balance after: ₹" . $result['balance_after'];
}
```

### 3. `addMoney()` - Add Money to User
Convenient function to add money to a user's balance.

```php
// Add money with reason
$result = TransactionHelper::addMoney(
    userId: 1,
    amount: 200.00,
    reason: 'Refund for failed service',
    adminId: 2,
    referenceId: 'REFUND_001',
    metadata: ['original_transaction_id' => 123, 'refund_type' => 'service_failure']
);

if ($result['success']) {
    echo "Money added successfully!";
}
```

### 4. `transferMoney()` - Transfer Between Users
Transfer money from one user to another.

```php
// Transfer money between users
$result = TransactionHelper::transferMoney(
    fromUserId: 1,    // User to deduct from
    toUserId: 2,      // User to add to
    amount: 100.00,
    reason: 'Commission payment',
    adminId: 3,       // Admin processing the transfer
    metadata: ['transfer_type' => 'commission', 'order_id' => 'ORD_123']
);

if ($result['success']) {
    echo "Transfer completed successfully!";
    echo "Reference ID: " . $result['reference_id'];
}
```

### 5. `getUserTransactionHistory()` - Get User's Transaction History
Retrieve transaction history for a specific user.

```php
// Get all transactions for a user
$transactions = TransactionHelper::getUserTransactionHistory(
    userId: 1,
    limit: 20,                    // Number of records (default: 50)
    transactionType: 'debit',    // Filter by type (optional)
    status: 'completed'          // Filter by status (optional)
);

foreach ($transactions as $transaction) {
    echo "Amount: ₹" . $transaction->amount;
    echo "Type: " . $transaction->transaction_type;
    echo "Description: " . $transaction->description;
    echo "Date: " . $transaction->created_at->format('Y-m-d H:i:s');
    echo "---";
}
```

### 6. `getUserBalance()` - Get Current Balance
Get the current balance of a user.

```php
$balance = TransactionHelper::getUserBalance(userId: 1);
echo "Current balance: ₹" . number_format($balance, 2);
```

### 7. `getUserTransactionStats()` - Get Transaction Statistics
Get comprehensive statistics for a user's transactions.

```php
$stats = TransactionHelper::getUserTransactionStats(
    userId: 1,
    dateFrom: '2024-01-01',  // Optional: Start date
    dateTo: '2024-12-31'     // Optional: End date
);

echo "Total Credits: ₹" . $stats['total_credits'];
echo "Total Debits: ₹" . $stats['total_debits'];
echo "Total Transactions: " . $stats['total_transactions'];
echo "Completed Transactions: " . $stats['completed_transactions'];
echo "Current Balance: ₹" . $stats['current_balance'];
```

### 8. `refundTransaction()` - Refund a Previous Transaction
Reverse a previous transaction by creating an opposite transaction.

```php
$result = TransactionHelper::refundTransaction(
    transactionId: 123,  // Original transaction ID
    reason: 'Service not provided as promised',
    adminId: 2
);

if ($result['success']) {
    echo "Refund processed successfully!";
}
```

## Real-World Usage Examples

### Example 1: Service Fee Deduction
```php
// When a user uses a service, deduct the fee
public function processAadharService($userId, $serviceData) {
    $result = TransactionHelper::deductMoney(
        userId: $userId,
        amount: 25.00,
        reason: 'Aadhar verification service fee',
        metadata: [
            'service_type' => 'aadhar_verification',
            'aadhar_number' => $serviceData['aadhar_number'],
            'request_id' => $serviceData['request_id']
        ]
    );
    
    if ($result['success']) {
        // Proceed with service processing
        $this->processAadharVerification($serviceData);
        return response()->json(['success' => true, 'message' => 'Service processed successfully']);
    } else {
        return response()->json(['success' => false, 'message' => $result['message']]);
    }
}
```

### Example 2: Commission Payment
```php
// When paying commission to a user
public function payCommission($userId, $amount, $orderId) {
    $result = TransactionHelper::addMoney(
        userId: $userId,
        amount: $amount,
        reason: "Commission for order #{$orderId}",
        metadata: [
            'order_id' => $orderId,
            'commission_type' => 'sales',
            'percentage' => 5.0
        ]
    );
    
    return $result;
}
```

### Example 3: Admin Balance Management
```php
// In your admin controller
public function adjustUserBalance(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'amount' => 'required|numeric',
        'type' => 'required|in:add,deduct',
        'reason' => 'required|string|max:255'
    ]);
    
    if ($request->type === 'add') {
        $result = TransactionHelper::addMoney(
            userId: $request->user_id,
            amount: $request->amount,
            reason: $request->reason,
            adminId: auth()->id()
        );
    } else {
        $result = TransactionHelper::deductMoney(
            userId: $request->user_id,
            amount: $request->amount,
            reason: $request->reason,
            adminId: auth()->id()
        );
    }
    
    return response()->json($result);
}
```

### Example 4: Transaction History Display
```php
// In your user dashboard
public function userDashboard($userId) {
    $balance = TransactionHelper::getUserBalance($userId);
    $recentTransactions = TransactionHelper::getUserTransactionHistory($userId, 10);
    $stats = TransactionHelper::getUserTransactionStats($userId);
    
    return view('user.dashboard', compact('balance', 'recentTransactions', 'stats'));
}
```

## Error Handling

All functions return an array with the following structure:

```php
// Success response
[
    'success' => true,
    'message' => 'Transaction recorded successfully',
    'transaction' => TransactionHistory object,
    'user' => User object,
    'balance_before' => 100.00,
    'balance_after' => 150.00,
    'amount' => 50.00
]

// Error response
[
    'success' => false,
    'message' => 'Transaction failed: Insufficient balance',
    'error' => 'Insufficient balance. User has ₹100.00 but trying to debit ₹150.00'
]
```

## Important Notes

1. **Database Transactions**: All functions use database transactions to ensure data consistency
2. **Balance Validation**: Debit transactions automatically check for sufficient balance
3. **Automatic Logging**: All transactions are logged with IP address and user agent
4. **Reference IDs**: Auto-generated if not provided, format: `TYPE_TIMESTAMP_USERID`
5. **Metadata**: Additional data is stored as JSON for future reference
6. **Admin Tracking**: All transactions track which admin processed them

## Integration with Existing Code

You can easily integrate this helper into your existing controllers:

```php
// In any controller
use App\Helpers\Transaction\TransactionHelper;

class YourController extends Controller {
    public function someAction() {
        // Use the helper functions here
        $result = TransactionHelper::deductMoney(1, 50.00, 'Service fee');
    }
}
```

The helper is automatically loaded by Laravel's autoloader, so you can use it anywhere in your application without additional configuration.
