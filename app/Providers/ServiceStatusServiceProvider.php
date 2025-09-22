<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ServiceStatus;

class ServiceStatusServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share service status data with all views
        View::composer('*', function ($view) {
            try {
                // Get all active service statuses
                $serviceStatuses = ServiceStatus::where('service_status', true)->get();
                
                // Get active alerts
                $activeAlerts = $serviceStatuses->where('alert_status', true);
                
                // Get active header sliders
                $activeHeaderSliders = $serviceStatuses->where('header_slider_status', true);
                
                // Get active main sliders
                $activeMainSliders = $serviceStatuses->where('slider_status', true);
                
                // Share data with all views
                $view->with([
                    'globalServiceStatuses' => $serviceStatuses,
                    'globalActiveAlerts' => $activeAlerts,
                    'globalActiveHeaderSliders' => $activeHeaderSliders,
                    'globalActiveMainSliders' => $activeMainSliders,
                ]);
            } catch (\Exception $e) {
                // If there's an error, provide empty collections
                $view->with([
                    'globalServiceStatuses' => collect(),
                    'globalActiveAlerts' => collect(),
                    'globalActiveHeaderSliders' => collect(),
                    'globalActiveMainSliders' => collect(),
                ]);
            }
        });
    }
}
