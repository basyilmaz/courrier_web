<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Pricing\Models\GeoZone;
use Modules\Pricing\Models\GeoZoneMatrix;
use Modules\Tenant\Models\Tenant;

class GeoZoneMatrixSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::query()->where('slug', 'istanbul-demo')->first();

        if (!$tenant) {
            $tenant = Tenant::query()->create([
                'name' => 'İstanbul Demo Tenant',
                'slug' => 'istanbul-demo',
                'status' => 'active',
                'pricing_distance_method' => 'zone_matrix',
                'pricing_default_currency' => 'TRY',
            ]);
        } else {
            $tenant->update([
                'pricing_distance_method' => 'zone_matrix',
                'pricing_default_currency' => 'TRY',
            ]);
        }

        $zones = GeoZone::query()
            ->whereNull('tenant_id')
            ->where('country_code', 'TR')
            ->where('city', 'İstanbul')
            ->where('is_active', true)
            ->get()
            ->keyBy('code');

        foreach ($zones as $fromCode => $fromZone) {
            foreach ($zones as $toCode => $toZone) {
                GeoZoneMatrix::updateOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'from_zone_id' => $fromZone->id,
                        'to_zone_id' => $toZone->id,
                    ],
                    [
                        'distance_km' => $fromZone->id === $toZone->id ? 3.0 : 10.0,
                        'base_price' => 30.0,
                        'per_km_price' => $fromZone->id === $toZone->id ? 0.0 : 2.0,
                        'currency' => 'TRY',
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
