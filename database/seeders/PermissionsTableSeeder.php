<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // Ensure the User model is imported

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        // Define permissions
        $permissions = [

            ['name' => 'user.read', 'guard_name' => 'web'],
            ['name' => 'user.write', 'guard_name' => 'web'],
            ['name' => 'user.create', 'guard_name' => 'web'],
            ['name' => 'user.delete', 'guard_name' => 'web'],

            ['name' => 'roles.read', 'guard_name' => 'web'],
            ['name' => 'roles.write', 'guard_name' => 'web'],
            ['name' => 'roles.create', 'guard_name' => 'web'],
            ['name' => 'roles.delete', 'guard_name' => 'web'],

            ['name' => 'unit.read', 'guard_name' => 'web'],
            ['name' => 'unit.write', 'guard_name' => 'web'],
            ['name' => 'unit.create', 'guard_name' => 'web'],
            ['name' => 'unit.delete', 'guard_name' => 'web'],

            ['name' => 'expense-category.read', 'guard_name' => 'web'],
            ['name' => 'expense-category.write', 'guard_name' => 'web'],
            ['name' => 'expense-category.create', 'guard_name' => 'web'],
            ['name' => 'expense-category.delete', 'guard_name' => 'web'],

         

            
            ['name' => 'contactsType.index', 'guard_name' => 'web'],
            ['name' => 'contactsType.read', 'guard_name' => 'web'],
            ['name' => 'contactsType.write', 'guard_name' => 'web'],
            ['name' => 'contactsType.create', 'guard_name' => 'web'],
            ['name' => 'contactsType.delete', 'guard_name' => 'web'],

            ['name' => 'permissions.read', 'guard_name' => 'web'],
            ['name' => 'permissions.write', 'guard_name' => 'web'],
            ['name' => 'permissions.create', 'guard_name' => 'web'],
            ['name' => 'permissions.delete', 'guard_name' => 'web'],
            ['name' => 'permissions.list', 'guard_name' => 'web'],

            ['name' => 'contacts.index', 'guard_name' => 'web'],
            ['name' => 'contacts.read', 'guard_name' => 'web'],
            ['name' => 'contacts.write', 'guard_name' => 'web'],
            ['name' => 'contacts.create', 'guard_name' => 'web'],
            ['name' => 'contacts.delete', 'guard_name' => 'web'],
            ['name' => 'contacts.list', 'guard_name' => 'web'],
            //charts of account
            ['name' => 'charts.read', 'guard_name' => 'web'],
            ['name' => 'charts.write', 'guard_name' => 'web'],
            ['name' => 'charts.create', 'guard_name' => 'web'],
            ['name' => 'charts.delete', 'guard_name' => 'web'],
            ['name' => 'charts.index', 'guard_name' => 'web'],

            ['name' => 'machine.read', 'guard_name' => 'web'],
            ['name' => 'machine.write', 'guard_name' => 'web'],
            ['name' => 'machine.create', 'guard_name' => 'web'],
            ['name' => 'machine.delete', 'guard_name' => 'web'],
            ['name' => 'machine.list', 'guard_name' => 'web'],

            ['name' => 'inventory.read', 'guard_name' => 'web'],
            ['name' => 'inventory.write', 'guard_name' => 'web'],
            ['name' => 'inventory.create', 'guard_name' => 'web'],
            ['name' => 'inventory.delete', 'guard_name' => 'web'],
            ['name' => 'inventory.list', 'guard_name' => 'web'],
            
            ['name' => 'finish-products.read', 'guard_name' => 'web'],
            ['name' => 'finish-products.write', 'guard_name' => 'web'],
            ['name' => 'finish-products.create', 'guard_name' => 'web'],
            ['name' => 'finish-products.delete', 'guard_name' => 'web'],
            ['name' => 'finish-products.list', 'guard_name' => 'web'],
            
            ['name' => 'designs.read', 'guard_name' => 'web'],
            ['name' => 'designs.write', 'guard_name' => 'web'],
            ['name' => 'designs.create', 'guard_name' => 'web'],
            ['name' => 'designs.delete', 'guard_name' => 'web'],
            ['name' => 'designs.list', 'guard_name' => 'web'],

            ['name' => 'purchase.read', 'guard_name' => 'web'],
            ['name' => 'purchase.write', 'guard_name' => 'web'],
            ['name' => 'purchase.create', 'guard_name' => 'web'],
            ['name' => 'purchase.delete', 'guard_name' => 'web'],
            ['name' => 'purchase.list', 'guard_name' => 'web'],
        ];

        // Insert permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }

        // DB::table('plot_categories')->insert([
        //     'id' => 1,
        //     'category_name'=>"Commercial"
        // ]);
        // DB::table('plot_categories')->insert([
        //     'id' => 2,
        //     'category_name'=>"Residentail"
        // ]);

        // Create admin role and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        // Create a new admin user and assign the admin role

      


        $user = User::firstOrCreate(
            ['email' => 'info@admin.com'],
            [
                'fname' => 'admin',
                'lname'=>"admin",
                'status'=>true,
                'username' => 'admin',
                'password' => bcrypt('info123'), // Encrypt password
            ]
        );

        // Attach the role to the user
        $user->assignRole($adminRole);
    }
}
