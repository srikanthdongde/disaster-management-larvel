<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            'name' => 'Admin', 'email' => 'admin@disastermgmt.in',
            'phone' => '9999999999', 'region' => 'National',
            'email_verified_at' => now(), 'password' => Hash::make('password'),
            'is_admin' => true, 'alerts_email' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->command->info('✅ Admin user seeded. Login: admin@disastermgmt.in / password');
    }
}