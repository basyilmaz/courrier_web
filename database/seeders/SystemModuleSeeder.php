<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Master\Models\SystemModule;

class SystemModuleSeeder extends Seeder
{
    public function run(): void
    {
        $defaultModules = [
            ['slug' => 'master', 'name' => 'Master', 'description' => 'Core management module', 'is_enabled' => true, 'version' => '1.0.0'],
            ['slug' => 'musteri', 'name' => 'Müşteri', 'description' => 'Customer management module', 'is_enabled' => true, 'version' => '1.0.0'],
            ['slug' => 'kurye', 'name' => 'Kurye', 'description' => 'Courier management module', 'is_enabled' => false, 'version' => '1.0.0'],
        ];

        foreach ($defaultModules as $module) {
            SystemModule::query()->firstOrCreate(
                ['slug' => $module['slug']],
                $module
            );
        }
    }
}
