<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('code', 50)->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 30)->unique();
            $table->string('phone_alt', 30)->nullable();
            $table->string('email', 255)->nullable();

            $table->string('vehicle_type', 30);
            $table->string('vehicle_plate', 20)->nullable();
            $table->string('employment_type', 30)->default('freelance');
            $table->string('contract_type', 30)->nullable();

            $table->string('status', 20)->default('active');
            $table->string('workflow_state', 50)->default('idle');
            $table->boolean('is_online')->default(false);
            $table->timestamp('last_online_at')->nullable();
            $table->integer('active_task_count')->default(0);

            $table->decimal('rating', 3, 2)->nullable();
            $table->integer('total_deliveries')->default(0);
            $table->decimal('total_distance_km', 8, 2)->nullable();

            $table->decimal('base_fee', 10, 2)->nullable();
            $table->decimal('per_delivery_fee', 10, 2)->nullable();
            $table->decimal('per_km_fee', 10, 2)->nullable();
            $table->json('payment_config')->nullable();

            $table->decimal('last_latitude', 10, 7)->nullable();
            $table->decimal('last_longitude', 10, 7)->nullable();
            $table->timestamp('last_location_at')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('workflow_state');
            $table->index('is_online');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
