# Service Status Global System Usage

## Overview
The Service Status system now provides global alerts and sliders that appear on all pages based on backend configuration. This system automatically displays:

1. **Global Alerts** - Fixed at the top of all pages (red banner)
2. **Header Sliders** - Below alerts (blue gradient banner)  
3. **Main Sliders** - After main content (white cards with service info)

## How It Works

### 1. Service Status Data
The system automatically fetches service status data from the database and makes it available to all views through the `ServiceStatusServiceProvider`.

### 2. Global Variables Available in All Views
- `$globalServiceStatuses` - All active service statuses
- `$globalActiveAlerts` - Service statuses with alert_status = true
- `$globalActiveHeaderSliders` - Service statuses with header_slider_status = true
- `$globalActiveMainSliders` - Service statuses with slider_status = true

### 3. Display Logic
- **Alerts**: Show only if `alert_status = 1` and `service_status = 1`
- **Header Sliders**: Show only if `header_slider_status = 1` and `service_status = 1`
- **Main Sliders**: Show only if `slider_status = 1` and `service_status = 1`

## Admin Control

### Creating/Managing Service Status
1. Go to Admin → Service Status Management
2. Create new service or edit existing
3. Set the desired status flags:
   - ✅ **Alert Status** - Shows red banner at top
   - ✅ **Header Slider Status** - Shows blue banner below alerts
   - ✅ **Main Slider Status** - Shows white cards after content
   - ✅ **Service Status** - Must be active for any display

### Setting Prices
- **Present Amount** - Current service price (required)
- **Old Amount** - Previous price (auto-updated when you change present amount)

### Using Services
- Click "Use Service" button on any service card
- Select user and add notes
- Money will be automatically deducted using TransactionHelper
- Transaction history will be recorded

## Components Structure

### Global Alerts (`components/global-alerts.blade.php`)
- Fixed position at top of page
- Red background with white text
- Shows service title, English alert, and Hindi alert
- Auto-hides after 10 seconds
- Close button available

### Header Sliders (`components/global-header-slider.blade.php`)
- Blue gradient background
- Centered text
- Shows service title and header slider content
- Appears below alerts

### Main Sliders (`components/global-main-slider.blade.php`)
- White cards with shadow
- Grid layout (responsive)
- Shows service title, English slider, Hindi slider
- Displays pricing information
- Shows price change history if applicable

## Usage in Custom Views

If you need to access service status data in custom views:

```php
// In your controller
public function index()
{
    // Service status data is automatically available
    return view('your-view');
}
```

```blade
{{-- In your blade template --}}
@if($globalActiveAlerts->count() > 0)
    <p>There are {{ $globalActiveAlerts->count() }} active alerts</p>
@endif

@foreach($globalActiveMainSliders as $slider)
    <div>
        <h3>{{ $slider->title }}</h3>
        <p>Price: {{ $slider->formatted_present_amount }}</p>
    </div>
@endforeach
```

## API Endpoints

### Service Usage
```
POST /admin/serviceStatus/{serviceStatus}/use
```
- Deducts money from user account
- Records transaction history
- Returns success/error response

### Get Service Pricing
```
GET /admin/serviceStatus/{serviceStatus}/pricing
```
- Returns service pricing information
- Includes formatted amounts and change history

### Get Users List
```
GET /admin/users-list
```
- Returns list of users for service usage modal
- Excludes admin users

## Database Schema

The service_statuses table now includes:
- `present_amount` (decimal) - Current service price
- `old_amount` (decimal) - Previous service price
- All existing fields (title, slug, alerts, sliders, etc.)

## Transaction Integration

When a service is used:
1. Validates user has sufficient balance
2. Deducts `present_amount` from user balance
3. Records transaction with:
   - Service details in metadata
   - Admin who processed it
   - User notes
   - Reference ID for tracking

## Styling

All components use Tailwind CSS classes and are fully responsive:
- Mobile-first design
- Responsive grid layouts
- Consistent color scheme
- Smooth animations and transitions

## Error Handling

- Service provider includes try-catch for database errors
- Empty collections provided if database is unavailable
- Graceful degradation if service status data is missing
