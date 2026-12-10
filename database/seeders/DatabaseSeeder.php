<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = strtolower((string) config('auth.admin.email'));
        $adminPassword = (string) config('auth.admin.password');

        if ($adminEmail !== '' && $adminPassword !== '') {
            $administrator = User::query()->firstOrNew(['email' => $adminEmail]);
            $administrator->forceFill([
                'name' => $administrator->exists ? $administrator->name : 'Administrator',
                'password' => $adminPassword,
                'role' => 'admin',
            ])->save();
        }

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password', 'role' => 'user'],
        );
    }
}
