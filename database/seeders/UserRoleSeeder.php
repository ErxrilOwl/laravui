<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = config('constants.roles');

        foreach($roles as $role) {
            $role = Role::create(['name' => $role, 'guard_name' => 'web']);

            $user = User::create([
                'first_name' => 'Laravel',
                'last_name' => $role->name,
                'email' => "{$role->name}@laravel.test",
                'password' => Hash::make("{$role->name}@laravel"),
            ]);

            $user->assignRole($role);
        }
    }
}
