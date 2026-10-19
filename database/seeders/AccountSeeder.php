<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('auth.default_accounts.admin_password');
        $ownerPassword = config('auth.default_accounts.owner_password');

        if (!is_string($adminPassword) || $adminPassword === ''
            || !is_string($ownerPassword) || $ownerPassword === '') {
            throw new RuntimeException(
                'Set ADMIN_DEFAULT_PASSWORD and OWNER_DEFAULT_PASSWORD in .env before seeding staff accounts.'
            );
        }

        $accounts = [
            [
                'username' => 'admin123',
                'name' => 'admin123',
                'email' => 'admin123@kostgo.local',
                'role' => 'admin',
                'password' => $adminPassword,
            ],
        ];

        foreach (['flora', 'adit', 'rasya', 'dewanti'] as $username) {
            $accounts[] = [
                'username' => $username,
                'name' => $username,
                'email' => $username.'@kostgo.local',
                'role' => 'pemilik',
                'password' => $ownerPassword,
            ];
        }

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['username' => $account['username']],
                $account
            );
        }
    }
}
