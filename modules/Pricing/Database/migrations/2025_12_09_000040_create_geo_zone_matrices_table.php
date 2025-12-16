<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geo_zone_matrices', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('from_zone_id');
            $table->unsignedBigInteger('to_zone_id');
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('base_price', 10, 2)->nullable();
            $table->decimal('per_km_price', 10, 2)->nullable();
            $table->string('currency', 3)->default('TRY');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'from_zone_id', 'to_zone_id']);
            $table->index(['tenant_id', 'is_active']);

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');

            $table->foreign('from_zone_id')
                ->references('id')
                ->on('geo_zones')
                ->onDelete('cascade');

            $table->foreign('to_zone_id')
                ->references('id')
                ->on('geo_zones')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_zone_matrices');
    }
};
