<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        Schema::disableForeignKeyConstraints();
        DB::table('roles')->truncate();
        Schema::enableForeignKeyConstraints();

        // Define all available permissions
        $allPermissions = [
            // Dashboard
            'dashboard.view',
            'dashboard.stats',
            
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.toggle',
            'users.export',
            'users.bulk-actions',
            
            // Role Management
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            
            // Vacancy Management
            'vacancies.view',
            'vacancies.create',
            'vacancies.edit',
            'vacancies.delete',
            'vacancies.publish',
            'vacancies.archive',
            
            // News Management
            'news.view',
            'news.create',
            'news.edit',
            'news.delete',
            'news.publish',
            'news.archive',
            
            // Content Management
            'media.upload',
            'media.delete',
            
            // Reports
            'reports.view',
            'reports.export',
            
            // Settings
            'settings.view',
            'settings.manage',
        ];

        $roles = [
            [
                'name' => 'super-admin',
                'display_name' => 'Super Administrator',
                'permissions' => ['*'], // Full access to everything
                'description' => 'Has complete access to all system features'
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'permissions' => array_diff($allPermissions, [
                    'settings.manage',
                    'roles.create',
                    'roles.edit',
                    'roles.delete',
                ]),
                'description' => 'Administrative access without system settings'
            ],
            [
                'name' => 'hr-manager',
                'display_name' => 'HR Manager',
                'permissions' => [
                    'dashboard.view',
                    'dashboard.stats',
                    'users.view',
                    'users.create',
                    'users.edit',
                    'users.toggle',
                    'users.export',
                    'vacancies.view',
                    'vacancies.create',
                    'vacancies.edit',
                    'vacancies.publish',
                    'reports.view',
                    'reports.export',
                ],
                'description' => 'Manages users, vacancies, and HR activities'
            ],
            [
                'name' => 'department-head',
                'display_name' => 'Department Head',
                'permissions' => [
                    'dashboard.view',
                    'users.view',
                    'vacancies.view',
                    'vacancies.create',
                    'vacancies.edit',
                    'news.view',
                    'news.create',
                    'news.edit',
                    'reports.view',
                ],
                'description' => 'Manages department-specific content'
            ],
            [
                'name' => 'communications-officer',
                'display_name' => 'Communications Officer',
                'permissions' => [
                    'dashboard.view',
                    'news.view',
                    'news.create',
                    'news.edit',
                    'news.publish',
                    'media.upload',
                ],
                'description' => 'Manages news and announcements'
            ],
            [
                'name' => 'recruitment-officer',
                'display_name' => 'Recruitment Officer',
                'permissions' => [
                    'dashboard.view',
                    'vacancies.view',
                    'vacancies.create',
                    'vacancies.edit',
                    'vacancies.publish',
                    'reports.view',
                ],
                'description' => 'Manages job vacancies'
            ],
            [
                'name' => 'staff',
                'display_name' => 'Staff Member',
                'permissions' => [
                    'dashboard.view',
                    'vacancies.view',
                    'news.view',
                ],
                'description' => 'Regular staff access'
            ],
            [
                'name' => 'viewer',
                'display_name' => 'Read-Only Viewer',
                'permissions' => [
                    'vacancies.view',
                    'news.view',
                ],
                'description' => 'Can only view content'
            ],
        ];

        foreach ($roles as $role) {
            Role::create([
                'name' => $role['name'],
                'display_name' => $role['display_name'],
                'permissions' => $role['permissions'],
            ]);
        }

        $this->command->info('Roles seeded successfully!');
        $this->command->info('Total roles: ' . count($roles));
    }
}