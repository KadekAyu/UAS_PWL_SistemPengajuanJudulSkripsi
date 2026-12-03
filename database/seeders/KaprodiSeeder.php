<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class KaprodiSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('sista.kaprodi.name');
        $email = config('sista.kaprodi.email');
        $password = config('sista.kaprodi.password');

        if (blank($name) || blank($email) || blank($password)) {
            throw new RuntimeException('Set KAPRODI_NAME, KAPRODI_EMAIL, and KAPRODI_PASSWORD in .env before seeding.');
        }

        $kaprodi = User::where('email', $email)->first();

        if ($kaprodi && $kaprodi->role !== 'kaprodi') {
            throw new RuntimeException("The email {$email} is already assigned to a non-Kaprodi account.");
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Dr. I Made Sudarma, S.Kom., M.Cs.',
                'nip' => '197905102005011003',
                'password' => $password,
                'role' => 'kaprodi',
            ]
        );
    }
}
