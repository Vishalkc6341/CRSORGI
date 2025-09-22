<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class UserDetails extends Model
{
    protected $fillable = [
        'user_id',
        'state',
        'city',
        'address',
        'pincode',
        'country',
        'date_of_birth',
        'gender',
        'notes'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }

    /**
     * Scope a query to only include inactive users.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', '0');
    }
    public function scopeByUserId($query, $user_id)
    {
        return $query->where('user_id', $user_id);
    }
    /**
     * Scope a query to filter by state.
     */
    public function scopeByState($query, $state)
    {
        return $query->where('state', $state);
    }

    /**
     * Scope a query to filter by city.
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }
}
