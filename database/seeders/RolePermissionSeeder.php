<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Define All Permissions ───────────────────────────────────────────
        $permissions = [
            // Properties
            'properties.view',
            'properties.create',
            'properties.edit',
            'properties.edit-any',
            'properties.delete',
            'properties.publish',
            'properties.archive',

            // Customers
            'customers.view',
            'customers.view-any',
            'customers.create',
            'customers.edit',
            'customers.delete',

            // Property Owners
            'owners.view',
            'owners.create',
            'owners.edit',
            'owners.delete',

            // Employees
            'employees.view',
            'employees.create',
            'employees.edit',
            'employees.delete',

            // Rental Contracts
            'rental-contracts.view',
            'rental-contracts.view-any',
            'rental-contracts.create',
            'rental-contracts.terminate',
            'rental-contracts.renew',

            // Sales Contracts
            'sale-contracts.view',
            'sale-contracts.view-any',
            'sale-contracts.create',
            'sale-contracts.cancel',

            // Payments
            'payments.view',
            'payments.view-any',
            'payments.create',
            'payments.issue-receipt',

            // Reports
            'reports.view',
            'reports.export',

            // Appointments
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.delete',

            // Content Management
            'cms.manage',

            // System
            'system.settings',
            'system.roles-permissions',
            'system.audit-log',
            'system.users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ─── Define Roles & Assign Permissions ────────────────────────────────

        // Super Admin — all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Administrator — almost all, no system settings
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'properties.view', 'properties.create', 'properties.edit', 'properties.edit-any',
            'properties.delete', 'properties.publish', 'properties.archive',
            'customers.view', 'customers.view-any', 'customers.create', 'customers.edit', 'customers.delete',
            'owners.view', 'owners.create', 'owners.edit', 'owners.delete',
            'employees.view', 'employees.create', 'employees.edit',
            'rental-contracts.view', 'rental-contracts.view-any', 'rental-contracts.create',
            'rental-contracts.terminate', 'rental-contracts.renew',
            'sale-contracts.view', 'sale-contracts.view-any', 'sale-contracts.create', 'sale-contracts.cancel',
            'payments.view', 'payments.view-any', 'payments.create', 'payments.issue-receipt',
            'reports.view', 'reports.export',
            'appointments.view', 'appointments.create', 'appointments.edit', 'appointments.delete',
            'cms.manage',
            'system.audit-log', 'system.users',
        ]);

        // Manager
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'properties.view', 'properties.create', 'properties.edit', 'properties.edit-any',
            'properties.publish', 'properties.archive',
            'customers.view', 'customers.view-any', 'customers.create', 'customers.edit',
            'owners.view', 'owners.create', 'owners.edit',
            'employees.view',
            'rental-contracts.view', 'rental-contracts.view-any', 'rental-contracts.create',
            'rental-contracts.terminate', 'rental-contracts.renew',
            'sale-contracts.view', 'sale-contracts.view-any', 'sale-contracts.create', 'sale-contracts.cancel',
            'payments.view', 'payments.view-any',
            'reports.view', 'reports.export',
            'appointments.view', 'appointments.create', 'appointments.edit',
            'cms.manage',
        ]);

        // Property Agent
        $agent = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $agent->syncPermissions([
            'properties.view', 'properties.create', 'properties.edit',
            'customers.view', 'customers.create', 'customers.edit',
            'owners.view',
            'rental-contracts.view', 'rental-contracts.create',
            'sale-contracts.view', 'sale-contracts.create',
            'appointments.view', 'appointments.create', 'appointments.edit',
        ]);

        // Accountant
        $accountant = Role::firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'properties.view',
            'customers.view', 'customers.view-any',
            'rental-contracts.view', 'rental-contracts.view-any',
            'sale-contracts.view', 'sale-contracts.view-any',
            'payments.view', 'payments.view-any', 'payments.create', 'payments.issue-receipt',
            'reports.view', 'reports.export',
        ]);

        // Customer role (portal access)
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // Property Owner role (portal access)
        Role::firstOrCreate(['name' => 'property-owner', 'guard_name' => 'web']);

        // ─── Create Default Super Admin User ──────────────────────────────────
        $superAdminUser = User::firstOrCreate(
            ['email' => 'admin@realestate.so'],
            [
                'name'     => 'Super Admin',
                'phone'    => '+252600000000',
                'password' => Hash::make('Admin@123456'),
                'status'   => 'active',
                'locale'   => 'en',
                'email_verified_at' => now(),
            ]
        );

        $superAdminUser->assignRole('super-admin');

        $this->command->info('✅ Roles, Permissions, and Super Admin user created successfully.');
        $this->command->info('📧 Email: admin@realestate.so');
        $this->command->info('🔑 Password: Admin@123456');
        $this->command->warn('⚠️  Change the Super Admin password after first login!');
    }
}
