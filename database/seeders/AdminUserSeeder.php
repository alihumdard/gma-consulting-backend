<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** The single admin account. Set ADMIN_EMAIL / ADMIN_PASSWORD in .env; a strong password is set at handover. */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@gmaconsulting.com');
        $password = env('ADMIN_PASSWORD');

        if (User::where('email', $email)->exists()) {
            return;
        }

        if (! $password) {
            $password = Str::password(16);
            $this->command?->warn("ADMIN_PASSWORD not set. Generated password for {$email}: {$password}");
        }

        User::create(['name' => 'Admin', 'email' => $email, 'password' => $password]);
    }
}
