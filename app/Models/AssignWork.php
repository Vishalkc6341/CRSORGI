<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'assign_by',
        'assign_to',
        'mobile_update_ids',
        'email_update_ids',
        'mobile_email_update_ids',
        'manual_aadhar_ids',
        'status',
        'notes'
    ];

    protected $casts = [
        'mobile_update_ids' => 'array',
        'email_update_ids' => 'array',
        'mobile_email_update_ids' => 'array',
        'manual_aadhar_ids' => 'array',
    ];

    /**
     * Get the user who assigned the work
     */
    public function assignBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assign_by');
    }

    /**
     * Get the user who was assigned the work
     */
    public function assignTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assign_to');
    }

    /**
     * Get mobile update records
     */
    public function mobileUpdates()
    {
        if (!$this->mobile_update_ids) return collect();
        
        return AadharAppliedData::whereIn('id', $this->mobile_update_ids)->get();
    }

    /**
     * Get email update records
     */
    public function emailUpdates()
    {
        if (!$this->email_update_ids) return collect();
        
        return AadharAppliedData::whereIn('id', $this->email_update_ids)->get();
    }

    /**
     * Get mobile & email update records
     */
    public function mobileEmailUpdates()
    {
        if (!$this->mobile_email_update_ids) return collect();
        
        return AadharAppliedData::whereIn('id', $this->mobile_email_update_ids)->get();
    }

    /**
     * Get manual aadhar records
     */
    public function manualAadhar()
    {
        if (!$this->manual_aadhar_ids) return collect();
        
        return AadharAppliedData::whereIn('id', $this->manual_aadhar_ids)->get();
    }

    /**
     * Get total assigned items count
     */
    public function getTotalItemsAttribute()
    {
        $count = 0;
        if ($this->mobile_update_ids) $count += count($this->mobile_update_ids);
        if ($this->email_update_ids) $count += count($this->email_update_ids);
        if ($this->mobile_email_update_ids) $count += count($this->mobile_email_update_ids);
        if ($this->manual_aadhar_ids) $count += count($this->manual_aadhar_ids);
        
        return $count;
    }

    /**
     * Get total items count across all records for a specific user
     */
    public static function getTotalItemsForUser($userId = null, $status = null)
    {
        $query = self::query();
        
        if ($userId) {
            $query->where('assign_to', $userId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $assignments = $query->get();
        $totalItems = 0;
        
        foreach ($assignments as $assignment) {
            $totalItems += $assignment->total_items;
        }
        
        return $totalItems;
    }

    /**
     * Get total items count across all records (admin view)
     */
    public static function getTotalItemsForAdmin($status = null)
    {
        $query = self::query();
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $assignments = $query->get();
        $totalItems = 0;
        
        foreach ($assignments as $assignment) {
            $totalItems += $assignment->total_items;
        }
        
        return $totalItems;
    }

    /**
     * Get all assigned mobile update IDs across all assignments
     */
    public static function getAllAssignedAadharAppliedDataIds()
    {
        $assignments = self::whereNotNull('mobile_update_ids')->get();
        $assignedIds = [];
        
        foreach ($assignments as $assignment) {
            if ($assignment->mobile_update_ids) {
                $assignedIds = array_merge($assignedIds, $assignment->mobile_update_ids);
            }
        }
        
        return array_unique($assignedIds);
    }

    /**
     * Get all assigned email update IDs across all assignments
     */
    public static function getAllAssignedEmailUpdateIds()
    {
        $assignments = self::whereNotNull('email_update_ids')->get();
        $assignedIds = [];
        
        foreach ($assignments as $assignment) {
            if ($assignment->email_update_ids) {
                $assignedIds = array_merge($assignedIds, $assignment->email_update_ids);
            }
        }
        
        return array_unique($assignedIds);
    }

    /**
     * Get all assigned mobile & email update IDs across all assignments
     */
    public static function getAllAssignedMobileEmailUpdateIds()
    {
        $assignments = self::whereNotNull('mobile_email_update_ids')->get();
        $assignedIds = [];
        
        foreach ($assignments as $assignment) {
            if ($assignment->mobile_email_update_ids) {
                $assignedIds = array_merge($assignedIds, $assignment->mobile_email_update_ids);
            }
        }
        
        return array_unique($assignedIds);
    }

    /**
     * Get all assigned manual aadhar IDs across all assignments
     */
    public static function getAllAssignedManualAadharIds()
    {
        $assignments = self::whereNotNull('manual_aadhar_ids')->get();
        $assignedIds = [];
        
        foreach ($assignments as $assignment) {
            if ($assignment->manual_aadhar_ids) {
                $assignedIds = array_merge($assignedIds, $assignment->manual_aadhar_ids);
            }
        }
        
        return array_unique($assignedIds);
    }

    /**
     * Get total items count for a specific user by type
     */
    public static function getTotalItemsForUserByType($userId, $type)
    {
        $assignments = self::where('assign_to', $userId)->get();
        $totalItems = 0;
        
        foreach ($assignments as $assignment) {
            switch ($type) {
                case 'mobile':
                    if ($assignment->mobile_update_ids) {
                        $totalItems += count($assignment->mobile_update_ids);
                    }
                    break;
                case 'email':
                    if ($assignment->email_update_ids) {
                        $totalItems += count($assignment->email_update_ids);
                    }
                    break;
                case 'mobile_email':
                    if ($assignment->mobile_email_update_ids) {
                        $totalItems += count($assignment->mobile_email_update_ids);
                    }
                    break;
                case 'manual':
                    if ($assignment->manual_aadhar_ids) {
                        $totalItems += count($assignment->manual_aadhar_ids);
                    }
                    break;
            }
        }
        
        return $totalItems;
    }

    /**
     * Approve or reject a specific item
     */
    public function processItem($itemId, $type, $action, $operatorId)
    {
        $status = $action === 'approve' ? '1' : '2'; // 1 = approved, 2 = rejected
        
        // Update the mobile_update record
        $mobileUpdate = AadharAppliedData::find($itemId);
        if ($mobileUpdate) {
            $mobileUpdate->update([
                'status' => $status,
                'status_update_by' => $operatorId,
                'status_update_date' => now()
            ]);
        }
        
        // Remove the item from the assignment's JSON array
        $this->removeItemFromAssignment($itemId, $type);
        
        return $mobileUpdate;
    }

    /**
     * Remove an item from the assignment's JSON array
     */
    private function removeItemFromAssignment($itemId, $type)
    {
        $field = match($type) {
            'mobile' => 'mobile_update_ids',
            'email' => 'email_update_ids', 
            'mobile_email' => 'mobile_email_update_ids',
            'manual' => 'manual_aadhar_ids',
            default => null
        };
        
        if ($field && $this->$field) {
            $ids = $this->$field;
            $ids = array_values(array_filter($ids, fn($id) => $id != $itemId));
            $this->update([$field => $ids]);
        }
    }
    public static function removeFromAllAssignmentsByPurpose(int $itemId, $purposeId): int
    {
        $field = match ((string)$purposeId) {
            '1' => 'mobile_update_ids',
            '2' => 'email_update_ids',
            '3' => 'mobile_email_update_ids',
            '4' => 'manual_aadhar_ids',
            default => null,
        };
        if (!$field) {
            return 0;
        }
        $count = 0;
    
        $assignments = self::all();
        foreach ($assignments as $assignment) {
            $arr = $assignment->$field ?: [];
            if (!is_array($arr)) {
                continue;
            }
            $arrStr = array_map('strval', $arr);
            if (in_array((string)$itemId, $arrStr, true)) {
                $filtered = array_values(array_filter($arr, fn ($id) => (string)$id !== (string)$itemId));
                $assignment->update([$field => $filtered]);
            }
        }
        return 1;
    }
}