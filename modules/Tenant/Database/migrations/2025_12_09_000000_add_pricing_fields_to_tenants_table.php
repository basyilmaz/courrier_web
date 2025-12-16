<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->string('pricing_distance_method', 50)
                ->default('haversine')
                ->comment('haversine, zone_matrix, api_google, api_mapbox vb.')
                ->after('status');

            $table->string('pricing_default_currency', 3)
                ->default('TRY')
                ->after('pricing_distance_method');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropColumn('pricing_distance_method');
            $table->dropColumn('pricing_default_currency');
        });
    }
};
