<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'admin@local.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'is_super_admin' => true,
            ]
        );

        // Eğer kullanıcı zaten varsa şifresini güncelle
        if ($user->wasRecentlyCreated === false) {
            $user->update([
                'password' => Hash::make('password'),
                'is_super_admin' => true,
            ]);
        }
    }
}
