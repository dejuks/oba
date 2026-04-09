<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class PermissionHelper
{
    /**
     * Check if current user has permission
     */
    public static function can($permission)
    {
        if (!Auth::check()) {
            return false;
        }

        return Auth::user()->hasPermission($permission);
    }
    
    /**
     * Check if current user is super admin
     */
    public static function isSuperAdmin()
    {
        if (!Auth::check()) {
            return false;
        }

        return Auth::user()->isSuperAdmin();
    }
    
    /**
     * Get all permissions for current user
     */
    public static function getUserPermissions()
    {
        if (!Auth::check() || !Auth::user()->role) {
            return [];
        }

        return Auth::user()->role->permissions ?? [];
    }
}