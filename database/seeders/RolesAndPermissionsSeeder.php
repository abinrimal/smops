<?php

namespace Database\Seeders;

use FontLib\Table\Type\name;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $modules = ['client', 'invoice'];
        $actions = ['create', 'view', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "$action $module"]);
            }
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $account = Role::firstOrCreate(['name' => 'account']);
        $staff = Role::firstOrCreate(['name'=>'staff']);

        $admin->givePermissionTo(Permission::all());
        $account->givePermissionTo(['view invoice', 'view client']);
        $staff->givePermissionTo(['create invoice', 'edit invoice', 'delete invoice', 'view invoice']);
    }

}
