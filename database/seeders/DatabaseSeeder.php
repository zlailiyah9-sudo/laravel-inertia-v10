<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // Menyediakan atau memperbarui akun demo hanya pada lingkungan lokal.
    public function run(): void
    {
        if (! $this->command?->getLaravel()->environment('local')) {
            return;
        }

        $credentials = config('auth.demo');

        User::updateOrCreate(
            ['email' => $credentials['email']],
            [
                'name' => 'RuangKata Demo',
                'password' => Hash::make($credentials['password']),
            ]
        );
    }
}
