<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AadharAppliedData extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'aadhar_applied_datas';

    protected $fillable = [
        'parent_name',
        'appliedby',
        'full_name',
        'old_name',
        'full_name_in_local',
        'gender',
        'dob',
        'aadhaar_no',
        'father_aadhar',
        'mobile_no',
        'email',
        'address',
        'purpose_id',
        'domestic_update_purpose_id',
        'parent_type_id',
        'document_name',
        'finger1',
        'finger2',
        'finger3',
        'finger4',
        'finger5',
        'status',
        'poi',
        'poa',
        'pob',
        'poe',
        'photo',
        'new_data',
        'old_data',
        'local_language_id',
        'reason',
        'status_update_by',
        'status_update_date',
        'eid_no',
        'invoice',
        'sr_no',
        'price',
    ];

    protected $casts = [
        'dob' => 'date',
        'status_update_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'purpose_display_name'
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
     * Get the user who updated the status of this request.
     */
    public function statusUpdateBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_update_by');
    }

    /**
     * Get the display name for the purpose ID
     */
    public function getPurposeDisplayNameAttribute(): string
    {
        return match($this->purpose_id) {
            '1', 1 => 'Mobile Number Update',
            '2', 2 => 'Email ID Update', 
            '3', 3 => 'Both Email and Mobile Update',
            '8', 8 => 'Child Enrollment',
            default => 'N/A'
        };
    }
    public function getDemographicPurposeDisplayNameAttribute(): string
    {
        return match($this->purpose_id) {
            '4', 4 => 'Name Update',
            '5', 5 => 'DOB Update', 
            '6', 6 => 'Gender Update',
            '7', 7 => 'Address Update',
            '8', 8 => 'Child Enrollment',
            default => 'N/A'
        };
    }

    // public function getPurposeDisplayNameAttribute(): string
    // {
    //     return match($this->purpose_id) {
    //         '1' => 'Mobile Number Update',
    //         '2'=> 'Email ID Update', 
    //         '3' => 'Both Email and Mobile Update',
    //         default => 'N/A'
    //     };
    // }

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
