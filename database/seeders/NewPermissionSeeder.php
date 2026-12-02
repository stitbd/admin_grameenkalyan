<?php

namespace Database\Seeders;

use Alfaj\Acl\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class NewPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Notun module gula ekhane add korben
        $modules = [
            'health-force-contents',
        ];

        $abilities = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($abilities as $ability) {
                // Age thakle notun kore create hobe na
                Permission::firstOrCreate(
                    ['name' => "{$module}.{$ability}", 'guard_name' => 'web'],
                    ['group_name' => $module]
                );
            }
        }
    }
}
