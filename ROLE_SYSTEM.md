# User Role System Documentation

## Overview
This Laravel project now uses a centralized role management system with PHP enums for better type safety and maintainability.

## Available Roles

### Admin Level Roles
- `super_admin` - Super Admin
- `admin` - Admin  
- `manager` - Manager

### Distributor Level Roles
- `SuperDistributor` - Super Distributor
- `Distributor` - Distributor

### Operator Level Roles
- `OPERATOR` - Retailer
- `CHILDOP` - Child Enrollment
- `MobileEmail` - All Mobile & Email Pending
- `Demographic` - Demographic Update
- `LLTestPass` - LL Test Pass
- `dataManagerOP` - Data Manager Operator
- `panOperator` - Pan Card Operator

### Standard Roles
- `sales` - Sales
- `agent` - Agent
- `user` - User
- `customer` - Customer

## Files Structure

### Core Files
- `app/Enums/UserRole.php` - Role enum with all role definitions
- `app/Traits/HasRoles.php` - Trait for role checking methods
- `app/Http/Middleware/RoleMiddleware.php` - Role-based access control middleware

### Updated Files
- `app/Models/User.php` - User model with HasRoles trait
- `app/Http/Controllers/UserController.php` - Updated validation to use enum
- `resources/views/admin/users/create.blade.php` - Dynamic role dropdown
- `resources/views/admin/users/edit.blade.php` - Dynamic role dropdown

## Usage Examples

### In Controllers
```php
use App\Enums\UserRole;

// Check if user has specific role
if ($user->hasRole(UserRole::ADMIN)) {
    // Admin logic
}

// Check if user has any of multiple roles
if ($user->hasAnyRole([UserRole::ADMIN, UserRole::MANAGER])) {
    // Admin or Manager logic
}

// Check role level
if ($user->isAdminLevel()) {
    // Admin level access
}
```

### In Blade Templates
```php
@if($user->hasRole(\App\Enums\UserRole::ADMIN))
    <!-- Admin content -->
@endif

@if($user->isOperatorLevel())
    <!-- Operator content -->
@endif
```

### In Routes
```php
Route::middleware(['role:admin,manager'])->group(function () {
    // Routes for admin and manager only
});

Route::middleware(['role:OPERATOR,CHILDOP'])->group(function () {
    // Routes for operators only
});
```

### Getting Role Information
```php
// Get role display name
$displayName = $user->getRoleDisplayName();

// Get role enum
$roleEnum = $user->getRoleEnum();

// Check role level
$isAdmin = $user->isAdminLevel();
$isOperator = $user->isOperatorLevel();
$isDistributor = $user->isDistributorLevel();
```

## Adding New Roles

1. Add the new role to `app/Enums/UserRole.php`:
```php
case NEW_ROLE = 'new_role';
```

2. Add the display name in the `getDisplayName()` method:
```php
self::NEW_ROLE => 'New Role Display Name',
```

3. Add any level checks if needed in the appropriate methods (`isAdminLevel()`, `isOperatorLevel()`, etc.)

4. Update validation rules in controllers if needed

## Benefits

1. **Type Safety** - PHP enums prevent invalid role values
2. **Centralized Management** - All roles defined in one place
3. **Easy Maintenance** - Add/remove roles without touching multiple files
4. **Better IDE Support** - Autocomplete and type hints
5. **Consistent Display Names** - Centralized role display logic
6. **Role Level Checking** - Easy categorization of roles

## Migration Notes

- Existing users with old role values will continue to work
- New role validation will only accept enum values
- Update existing role values in database if needed:
```sql
UPDATE users SET role = 'OPERATOR' WHERE role = 'retailer';
```

## Testing

You can test the role system with:

```php
// In tinker or tests
$user = User::find(1);
$user->hasRole(UserRole::ADMIN);
$user->isAdminLevel();
$user->getRoleDisplayName();
```
