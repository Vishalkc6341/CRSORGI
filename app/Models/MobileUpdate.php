<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileUpdate extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_name',
        'appliedby',
        'full_name',
        'dob',
        'aadhaar_no',
        'mobile_no',
        'email',
        'purpose_id',
        'finger1',
        'finger2',
        'finger3',
        'finger4',
        'finger5',
        'status',
        'poi',
        'poa',
        'pob',
        'reason',
        'status_update_by',
        'status_update_date',
        'eid',
        'invoice',
        'sr_no',
        'price',
    ];

    /**
     * Get the user who applied for this mobile update.
     */
    public function appliedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'appliedby');
    }

    /**
     * Get the user who applied for this mobile update (alias for appliedByUser).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'appliedby');
    }

    /**
     * Get the display name for the purpose ID
     */
    public function getPurposeDisplayNameAttribute(): string
    {
        return match($this->purpose_id) {
            '1' => 'Mobile Number Update',
            '2' => 'Email ID Update', 
            '3' => 'Both Email and Mobile Update',
            default => 'N/A'
        };
    }

    /**
     * Get pending counts by purpose id.
     * If $userId provided, scope to that applicant; otherwise global.
     * Returns array keys 1,2,3
     */
    public static function getPendingCountsByPurpose(?int $userId = null): array
    {
        $base = self::query()->where('status', '0');
        if ($userId !== null) {
            $base->where('appliedby', $userId);
        }

        // Group and count by purpose_id
        $rows = $base->selectRaw('purpose_id, COUNT(*) as cnt')
            ->whereIn('purpose_id', ['1','2','3'])
            ->groupBy('purpose_id')
            ->pluck('cnt', 'purpose_id');

        return [
            1 => (int) ($rows['1'] ?? 0),
            2 => (int) ($rows['2'] ?? 0),
            3 => (int) ($rows['3'] ?? 0),
        ];
    }
}
