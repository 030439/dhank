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

            ['name' => 'api.read', 'guard_name' => 'web'],
            ['name' => 'api.write', 'guard_name' => 'web'],
            ['name' => 'api.create', 'guard_name' => 'web'],
            ['name' => 'api.delete', 'guard_name' => 'web'],

            ['name' => 'payroll.read', 'guard_name' => 'web'],
            ['name' => 'payroll.write', 'guard_name' => 'web'],
            ['name' => 'payroll.create', 'guard_name' => 'web'],
            ['name' => 'payroll.delete', 'guard_name' => 'web'],

            ['name' => 'scheme.read', 'guard_name' => 'web'],
            ['name' => 'scheme.write', 'guard_name' => 'web'],
            ['name' => 'scheme.create', 'guard_name' => 'web'],
            ['name' => 'scheme.delete', 'guard_name' => 'web'],

            ['name' => 'plot.read', 'guard_name' => 'web'],
            ['name' => 'plot.write', 'guard_name' => 'web'],
            ['name' => 'plot.create', 'guard_name' => 'web'],
            ['name' => 'plot.delete', 'guard_name' => 'web'],
            ['name' => 'plot.list', 'guard_name' => 'web'],
            ['name' => 'plot.account', 'guard_name' => 'web'],
            

            ['name' => 'allote.read', 'guard_name' => 'web'],
            ['name' => 'allote.write', 'guard_name' => 'web'],
            ['name' => 'allote.create', 'guard_name' => 'web'],
            ['name' => 'allote.delete', 'guard_name' => 'web'],

            ['name' => 'allotment.read', 'guard_name' => 'web'],
            ['name' => 'allotment.write', 'guard_name' => 'web'],
            ['name' => 'allotment.create', 'guard_name' => 'web'],
            ['name' => 'allotment.delete', 'guard_name' => 'web'],

            ['name' => 'schedule.read', 'guard_name' => 'web'],
            ['name' => 'schedule.write', 'guard_name' => 'web'],
            ['name' => 'schedule.create', 'guard_name' => 'web'],
            ['name' => 'schedule.delete', 'guard_name' => 'web'],

            ['name' => 'bank.read', 'guard_name' => 'web'],
            ['name' => 'bank.write', 'guard_name' => 'web'],
            ['name' => 'bank.create', 'guard_name' => 'web'],
            ['name' => 'bank.delete', 'guard_name' => 'web'],

            ['name' => 'payment.read', 'guard_name' => 'web'],
            ['name' => 'payment.write', 'guard_name' => 'web'],
            ['name' => 'payment.create', 'guard_name' => 'web'],
            ['name' => 'payment.delete', 'guard_name' => 'web'],

            ['name' => 'voucher.read', 'guard_name' => 'web'],
            ['name' => 'voucher.write', 'guard_name' => 'web'],
            ['name' => 'voucher.create', 'guard_name' => 'web'],
            ['name' => 'voucher.delete', 'guard_name' => 'web'],

            ['name' => 'ledger.read', 'guard_name' => 'web'],
            ['name' => 'ledger.write', 'guard_name' => 'web'],
            ['name' => 'ledger.create', 'guard_name' => 'web'],
            ['name' => 'ledger.delete', 'guard_name' => 'web'],

            ['name' => 'account-head.read', 'guard_name' => 'web'],
            ['name' => 'account-head.write', 'guard_name' => 'web'],
            ['name' => 'account-head.create', 'guard_name' => 'web'],
            ['name' => 'account-head.delete', 'guard_name' => 'web'],

            ['name' => 'invoice.read', 'guard_name' => 'web'],
            ['name' => 'invoice.write', 'guard_name' => 'web'],
            ['name' => 'invoice.create', 'guard_name' => 'web'],
            ['name' => 'invoice.delete', 'guard_name' => 'web'],

            ['name' => 'permissions.read', 'guard_name' => 'web'],
            ['name' => 'permissions.write', 'guard_name' => 'web'],
            ['name' => 'permissions.create', 'guard_name' => 'web'],
            ['name' => 'permissions.delete', 'guard_name' => 'web'],
            ['name' => 'permissions.list', 'guard_name' => 'web'],

            ['name' => 'cash.read', 'guard_name' => 'web'],
            ['name' => 'cash.write', 'guard_name' => 'web'],
            ['name' => 'cash.create', 'guard_name' => 'web'],
            ['name' => 'cash.delete', 'guard_name' => 'web'],
            ['name' => 'cash.list', 'guard_name' => 'web'],

            
            ['name' => 'karahi.read', 'guard_name' => 'web'],
            ['name' => 'karahi.write', 'guard_name' => 'web'],
            ['name' => 'karahi.create', 'guard_name' => 'web'],
            ['name' => 'karahi.delete', 'guard_name' => 'web'],
            ['name' => 'karahi.list', 'guard_name' => 'web'],

            ['name' => 'issue.read', 'guard_name' => 'web'],
            ['name' => 'issue.material', 'guard_name' => 'web'],
            ['name' => 'issue.write', 'guard_name' => 'web'],
            ['name' => 'issue.create', 'guard_name' => 'web'],
            ['name' => 'issue.delete', 'guard_name' => 'web'],
            ['name' => 'issue.list', 'guard_name' => 'web'],

            ['name' => 'finish-product.read', 'guard_name' => 'web'],
            ['name' => 'finish-product.formula', 'guard_name' => 'web'],
            ['name' => 'finish-product.material', 'guard_name' => 'web'],
            ['name' => 'finish-product.write', 'guard_name' => 'web'],
            ['name' => 'finish-product.create', 'guard_name' => 'web'],
            ['name' => 'finish-product.delete', 'guard_name' => 'web'],
            ['name' => 'finish-product.list', 'guard_name' => 'web'],

            ['name' => 'production.read', 'guard_name' => 'web'],
            ['name' => 'production.index', 'guard_name' => 'web'],
            ['name' => 'production.write', 'guard_name' => 'web'],
            ['name' => 'production.create', 'guard_name' => 'web'],
            ['name' => 'production.delete', 'guard_name' => 'web'],
            ['name' => 'production.list', 'guard_name' => 'web'],

            ['name' => 'charts.read', 'guard_name' => 'web'],
            ['name' => 'charts.index', 'guard_name' => 'web'],
            ['name' => 'charts.write', 'guard_name' => 'web'],
            ['name' => 'charts.create', 'guard_name' => 'web'],
            ['name' => 'charts.delete', 'guard_name' => 'web'],
            ['name' => 'charts.list', 'guard_name' => 'web'],
            
            ['name' => 'sale.read', 'guard_name' => 'web'],
            ['name' => 'sale.index', 'guard_name' => 'web'],
            ['name' => 'sale.write', 'guard_name' => 'web'],
            ['name' => 'sale.create', 'guard_name' => 'web'],
            ['name' => 'sale.delete', 'guard_name' => 'web'],
            ['name' => 'sale.list', 'guard_name' => 'web'],

            ['name' => 'contacts.read', 'guard_name' => 'web'],
            ['name' => 'contacts.index', 'guard_name' => 'web'],
            ['name' => 'contacts.write', 'guard_name' => 'web'],
            ['name' => 'contacts.create', 'guard_name' => 'web'],
            ['name' => 'contacts.delete', 'guard_name' => 'web'],
            ['name' => 'contacts.list', 'guard_name' => 'web'],

            
            ['name' => 'expense.read', 'guard_name' => 'web'],
            ['name' => 'expense.index', 'guard_name' => 'web'],
            ['name' => 'expense.write', 'guard_name' => 'web'],
            ['name' => 'expense.create', 'guard_name' => 'web'],
            ['name' => 'expense.delete', 'guard_name' => 'web'],
            ['name' => 'expense.list', 'guard_name' => 'web'],

            ['name' => 'machine.read', 'guard_name' => 'web'],
            ['name' => 'machine.index', 'guard_name' => 'web'],
            ['name' => 'machine.write', 'guard_name' => 'web'],
            ['name' => 'machine.create', 'guard_name' => 'web'],
            ['name' => 'machine.delete', 'guard_name' => 'web'],
            ['name' => 'machine.list', 'guard_name' => 'web'],

            ['name' => 'other-account.read', 'guard_name' => 'web'],
            ['name' => 'other-account.index', 'guard_name' => 'web'],
            ['name' => 'other-account.write', 'guard_name' => 'web'],
            ['name' => 'other-account.create', 'guard_name' => 'web'],
            ['name' => 'other-account.delete', 'guard_name' => 'web'],
            ['name' => 'other-account.list', 'guard_name' => 'web'],


            ['name' => 'reports.read', 'guard_name' => 'web'],
            ['name' => 'reports.index', 'guard_name' => 'web'],
            ['name' => 'reports.write', 'guard_name' => 'web'],
            ['name' => 'reports.create', 'guard_name' => 'web'],
            ['name' => 'reports.delete', 'guard_name' => 'web'],
            ['name' => 'reports.listing', 'guard_name' => 'web'],
            
        ];

        // Insert permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }

        // DB::table('units')->insert([
        //     'id' => 1,
        //     'name'=>"Pcs",
        //     'conversion'=>1,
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
