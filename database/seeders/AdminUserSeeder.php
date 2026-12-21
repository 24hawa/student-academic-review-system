<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Development accounts so the team can log in. Password for both: "password". Not for production.
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Test Administrator', 'admin@sars.test', 'administrator'],
            ['Test Student', 'student@sars.test', 'student'],
        ] as [$name, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill(['name' => $name, 'password' => 'password', 'role' => $role])->save();
        }
    }
}
