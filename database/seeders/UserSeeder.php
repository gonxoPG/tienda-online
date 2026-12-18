<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@ateliersonoro.test']);
        $admin->forceFill([
            'name' => 'Administrador',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ])->save();

        $customer = User::firstOrNew(['email' => 'cliente@ateliersonoro.test']);
        $customer->forceFill([
            'name' => 'Cliente Demo',
            'password' => 'password',
            'role' => User::ROLE_CUSTOMER,
            'email_verified_at' => now(),
        ])->save();
    }
}
