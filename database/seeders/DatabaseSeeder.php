<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user2 = [
          'name' => 'user',
          'email' => 'user2@mail.ru',
          'password' => Hash::make(123123123),
        ];

        $user2 = User::firstOrCreate([
            'email' => $user2['email']]
            , $user2);

        $user = [
            'name' => 'admin',
            'email' => 'user@mail.ru',
            'password' => Hash::make(123123123)
        ];

        $user = User::firstOrCreate([
            'email' => $user['email']
        ], $user);

        $role = Role::firstOrCreate(['title' => RoleEnum::ADMIN->value]);

        $user->roles()->sync($role->id);
        $user2->roles()->sync($role->id);
    }
}
