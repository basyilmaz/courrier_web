<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Pricing\Models\GeoZone;

class GeoZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'code' => 'IST-Z1',
                'name' => 'Bölge 1 - Merkez Avrupa Yakası',
                'definition' => [
                    'description' => 'Beşiktaş, Şişli, Beyoğlu, Kağıthane ve yakın çevresi',
                    'districts' => ['Beşiktaş', 'Şişli', 'Beyoğlu', 'Kağıthane'],
                ],
            ],
            [
                'code' => 'IST-Z2',
                'name' => 'Bölge 2 - Batı Avrupa Yakası',
                'definition' => [
                    'description' => 'Avcılar, Beylikdüzü, Esenyurt, Büyükçekmece çevresi',
                    'districts' => ['Avcılar', 'Beylikdüzü', 'Esenyurt', 'Büyükçekmece'],
                ],
            ],
            [
                'code' => 'IST-Z3',
                'name' => 'Bölge 3 - Kuzey Avrupa Yakası',
                'definition' => [
                    'description' => 'Sarıyer ve çevresi',
                    'districts' => ['Sarıyer', 'Eyüpsultan'],
                ],
            ],
            [
                'code' => 'IST-Z4',
                'name' => 'Bölge 4 - Doğu Avrupa Yakası',
                'definition' => [
                    'description' => 'Fatih, Zeytinburnu, Bakırköy hattı',
                    'districts' => ['Fatih', 'Zeytinburnu', 'Bakırköy', 'Bahçelievler'],
                ],
            ],
            [
                'code' => 'IST-Z5',
                'name' => 'Bölge 5 - Anadolu Yakası Merkez',
                'definition' => [
                    'description' => 'Kadıköy, Üsküdar, Ataşehir çevresi',
                    'districts' => ['Kadıköy', 'Üsküdar', 'Ataşehir'],
                ],
            ],
            [
                'code' => 'IST-Z6',
                'name' => 'Bölge 6 - Anadolu Yakası Doğu',
                'definition' => [
                    'description' => 'Pendik, Tuzla hattı',
                    'districts' => ['Pendik', 'Tuzla'],
                ],
            ],
            [
                'code' => 'IST-Z7',
                'name' => 'Bölge 7 - Kuzey Anadolu Yakası',
                'definition' => [
                    'description' => 'Beykoz ve çevresi',
                    'districts' => ['Beykoz', 'Çekmeköy'],
                ],
            ],
            [
                'code' => 'IST-Z8',
                'name' => 'Bölge 8 - Güney Anadolu Yakası',
                'definition' => [
                    'description' => 'Maltepe, Kartal hattı',
                    'districts' => ['Maltepe', 'Kartal', 'Sancaktepe'],
                ],
            ],
            [
                'code' => 'IST-Z9',
                'name' => 'Bölge 9 - Anadolu Yakası Dış Çevre',
                'definition' => [
                    'description' => 'Şile ve çevresi',
                    'districts' => ['Şile'],
                ],
            ],
        ];

        foreach ($zones as $zone) {
            GeoZone::updateOrCreate(
                [
                    'tenant_id' => null,
                    'code' => $zone['code'],
                ],
                [
                    'country_code' => 'TR',
                    'city' => 'İstanbul',
                    'name' => $zone['name'],
                    'definition' => $zone['definition'],
                    'is_active' => true,
                ]
            );
        }
    }
}
