<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Create Roles
        $roles = [
            ['name' => 'super_admin', 'display_name' => 'Super Administrator', 'permissions' => json_encode(['*'])],
            ['name' => 'editor', 'display_name' => 'Editor', 'permissions' => json_encode(['create', 'edit', 'publish'])],
            ['name' => 'publisher', 'display_name' => 'Publisher', 'permissions' => json_encode(['publish', 'edit'])],
            ['name' => 'viewer', 'display_name' => 'Viewer', 'permissions' => json_encode(['view'])],
        ];
        
        foreach ($roles as $role) {
            Role::create($role);
        }
        
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@oba.gov.et',
            'password' => Hash::make('Admin@123'),
            'role_id' => 1,
            'is_active' => true,
        ]);
        
        // Create Sample Employees
        $employees = [
            [
                'first_name' => 'Abebe',
                'last_name' => 'Kebede',
                'email' => 'abebe.kebede@oba.gov.et',
                'phone' => '0911123456',
                'gender' => 'male',
                'position' => 'Director',
                'department' => 'Agriculture Extension',
                'hire_date' => '2020-01-15',
                'salary' => 25000,
                'status' => 'active',
            ],
            [
                'first_name' => 'Tigist',
                'last_name' => 'Haile',
                'email' => 'tigist.haile@oba.gov.et',
                'phone' => '0911234567',
                'gender' => 'female',
                'position' => 'Senior Expert',
                'department' => 'Crop Development',
                'hire_date' => '2021-03-20',
                'salary' => 18000,
                'status' => 'active',
            ],
        ];
        
        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
