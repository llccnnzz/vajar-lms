<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddPayBookFinesPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create permission if it doesn't exist
        $permission = Permission::firstOrCreate([
            'name' => 'pay-book-fines',
            'guard_name' => 'web'
        ]);

        // Give permission to Developer role
        $developerRole = Role::where('name', 'Developer')->first();
        if ($developerRole && !$developerRole->hasPermissionTo('pay-book-fines')) {
            $developerRole->givePermissionTo('pay-book-fines');
            $this->command->info('Permission pay-book-fines added to Developer role');
        }

        // Give permission to Administrator role
        $administratorRole = Role::where('name', 'Administrator')->first();
        if ($administratorRole && !$administratorRole->hasPermissionTo('pay-book-fines')) {
            $administratorRole->givePermissionTo('pay-book-fines');
            $this->command->info('Permission pay-book-fines added to Administrator role');
        }

        $this->command->info('Pay book fines permission setup completed');
    }
}
