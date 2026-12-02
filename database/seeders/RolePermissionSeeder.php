<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Schema::disableForeignKeyConstraints();

        DB::table('role_has_permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('model_has_permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('permissions')->truncate();

        Schema::enableForeignKeyConstraints();

        // Create Role
        $roleSuperAdmin = Role::create([
            'name'       => 'Super Admin',
            'guard_name' => 'web',
        ]);

        // Sidebar menu gula (group_name hishebe)
        $modules = [
            // Authentications
            'user',
            'role',
            'resource',

            // Healthcare Package
            'card-registration-charge',
            'doctor-consultation-charge',
            'test-name',
            'package-category',
            'package',
            'package-order',

            // Customer / Visitors
            'customer',
            'visitor',

            // Contents
            'home-content',
            'about-us-content',
            'health-package-content',
            'principle',

            // Website
            'popup-image',
            'website-banner',
            'home-slider',
            'service-content',
            'healthcare-service',
            'disease-specific-medicare',
            'timeline',
            'newsletter',

            // Story
            'story-category',
            'story',
            'story-comment',

            // People / Organization
            'member',
            'people',
            'health-center',
            'cultural-priority',
            'donate',
            'news-event',
            'locator',
            'schedule',
            'designation',
            'department',
            'career',            // Applicants List
            'contact-request',   // Contact Request List

            // Gallery
            'photo-album',
            'photo-sub-album',
            'photo-gallery',
            'video-gallery',

            // Reports / Settings
            'summary-report-setting',
            'setting',
        ];

        $abilities = ['view', 'create', 'edit', 'delete'];

        // Permission List In Array
        $permissions = [
            // Dashboard (shudhu view)
            ['group_name' => 'dashboard', 'permissions' => ['dashboard.view']],
        ];

        foreach ($modules as $module) {
            $permissions[] = [
                'group_name'  => $module,
                'permissions' => array_map(fn($a) => "{$module}.{$a}", $abilities),
            ];
        }

        // Assign Permission
        foreach ($permissions as $group) {
            foreach ($group['permissions'] as $name) {
                $permission = Permission::create([
                    'guard_name' => 'web',
                    'name'       => $name,
                    'group_name' => $group['group_name'],
                ]);

                $roleSuperAdmin->givePermissionTo($permission);
            }
        }

        // Super Admin user
        $user = User::find(1);
        if ($user) {
            $user->assignRole($roleSuperAdmin);
        }
    }
}
