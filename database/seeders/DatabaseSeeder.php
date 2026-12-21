<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       

         // Create Roles
            // $superadmin = Role::create(['name' => 'superadmin']);
            $adminRole = Role::create(['name' => 'admin']);
            $userRole = Role::create(['name' => 'learner']);

            // Create Permissions
            Permission::create(['name' => 'add learner']);
            Permission::create(['name' => 'edit learner']);
            Permission::create(['name' => 'delete learner']);

           $main_admin =  User::factory()->create([
                'name' => 'Main admin',
                'email' => 'mainadmin@gmail.com',
                'password' => Hash::make('123456789'),
            ]);
            $main_admin->assignRole('admin');

            $admin = User::factory()->create([
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456789'),
            ]);
            $admin->assignRole('admin');
            $learner = User::factory()->create([
                'name' => 'Learner',
                'email' => 'learner@gmail.com',
                'password' => Hash::make('123456789'),
            ]);
            $learner->assignRole('learner');
            

            // // Assign Permissions to Roles
            // $adminRole->givePermissionTo(['add learner', 'edit learner', 'delete learner']);
            // $user = User::find(1); // Example: Find the first user
            // $user->assignRole('superadmin');
            // $user = User::find(2); // Example: Find the first user
            // $user->assignRole('learner');
            // $user = User::find(3); // Example: Find the first user
            // $user->assignRole('admin');
    }
}
