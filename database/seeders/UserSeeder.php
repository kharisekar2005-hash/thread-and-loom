<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('app.admin_seed_password');

        if (config('app.env') === 'production' && (blank($adminPassword) || strlen($adminPassword) < 16)) {
            throw new RuntimeException('Set ADMIN_PASSWORD to a unique secret of at least 16 characters before seeding production.');
        }

        $adminPassword = filled($adminPassword) ? $adminPassword : 'password';

        $admin = User::firstOrCreate(
            ['email' => 'admin@textilestore.local'],
            [
                'name' => 'Aarav Loomworks Admin',
                'password' => Hash::make($adminPassword),
                'phone' => '+91 98200 11001',
                'email_verified_at' => now(),
            ]
        );

        if ($admin->role !== User::ROLE_ADMIN) {
            $admin->role = User::ROLE_ADMIN;
            $admin->save();
        }

        if (config('app.env') === 'production') {
            if (! Hash::check($adminPassword, $admin->password)) {
                $admin->forceFill(['password' => Hash::make($adminPassword)])->save();
            }

            return;
        }

        $customer = User::firstOrCreate(
            ['email' => 'customer@textilestore.local'],
            [
                'name' => 'Meera Iyer',
                'password' => Hash::make('password'),
                'phone' => '+91 98450 22002',
                'email_verified_at' => now(),
            ]
        );

        Address::firstOrCreate(
            [
                'user_id' => $customer->id,
                'label' => 'Home',
            ],
            [
                'full_name' => 'Meera Iyer',
                'phone' => '+91 98450 22002',
                'address_line_1' => '42 Weaver Lane, Indiranagar',
                'address_line_2' => 'Near Heritage Loom Collective',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'postal_code' => '560038',
                'country' => 'India',
                'is_default' => true,
            ]
        );
    }
}
