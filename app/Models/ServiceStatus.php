<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceStatus extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'alert',
        'alert_status',
        'hindi_alert',
        'header_slider',
        'header_slider_status',
        'slider',
        'hindi_slider',
        'slider_status',
        'service_status',
        'present_amount',
        'old_amount',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'alert_status' => 'boolean',
        'header_slider_status' => 'boolean',
        'slider_status' => 'boolean',
        'service_status' => 'boolean',
        'present_amount' => 'decimal:2',
        'old_amount' => 'decimal:2',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Scope a query to only include active services.
     */
    public function scopeActive($query)
    {
        return $query->where('service_status', true);
    }

    /**
     * Scope a query to only include services with active alerts.
     */
    public function scopeWithActiveAlerts($query)
    {
        return $query->where('alert_status', true);
    }

    /**
     * Scope a query to only include services with active sliders.
     */
    public function scopeWithActiveSliders($query)
    {
        return $query->where('slider_status', true);
    }

    /**
     * Scope a query to only include services with pricing.
     */
    public function scopeWithPricing($query)
    {
        return $query->where('present_amount', '>', 0);
    }

    /**
     * Update present amount and store old amount
     */
    public function updateAmount($newAmount)
    {
        $this->old_amount = $this->present_amount;
        $this->present_amount = $newAmount;
        $this->save();
    }

    /**
     * Get formatted present amount
     */
    public function getFormattedPresentAmountAttribute()
    {
        return '₹' . number_format($this->present_amount, 2);
    }

    /**
     * Get formatted old amount
     */
    public function getFormattedOldAmountAttribute()
    {
        return $this->old_amount ? '₹' . number_format($this->old_amount, 2) : 'N/A';
    }

    /**
     * Check if amount has changed
     */
    public function hasAmountChanged()
    {
        return $this->old_amount !== null && $this->present_amount != $this->old_amount;
    }
}
