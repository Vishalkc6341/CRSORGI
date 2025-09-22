<?php

namespace App\Traits;

use App\Enums\UserRole;

trait HasRoles
{
    /**
     * Check if user has a specific role
     */
    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role->value;
    }

    /**
     * Check by numeric role id
     */
    public function hasRoleId(int $roleId): bool
    {
        return UserRole::from($this->role)->id() === $roleId;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            // support passing enum or numeric ids
            if ($role instanceof UserRole && $this->hasRole($role)) {
                return true;
            }
            if (is_int($role) && $this->hasRoleId($role)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given roles
     */
    public function hasAllRoles(array $roles): bool
    {
        foreach ($roles as $role) {
            $has = $role instanceof UserRole ? $this->hasRole($role) : (is_int($role) ? $this->hasRoleId($role) : false);
            if (!$has) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if user is admin level
     */
    public function isAdminLevel(): bool
    {
        return UserRole::from($this->role)->isAdminLevel();
    }

    /**
     * Check if user is operator level
     */
    public function isOperatorLevel(): bool
    {
        return UserRole::from($this->role)->isOperatorLevel();
    }

    /**
     * Check if user is distributor level
     */
    public function isDistributorLevel(): bool
    {
        return UserRole::from($this->role)->isDistributorLevel();
    }

    /**
     * Get user role enum
     */
    public function getRoleEnum(): UserRole
    {
        return UserRole::from($this->role);
    }

    /**
     * Get user role display name
     */
    public function getRoleDisplayName(): string
    {
        return $this->getRoleEnum()->getDisplayName();
    }
}
