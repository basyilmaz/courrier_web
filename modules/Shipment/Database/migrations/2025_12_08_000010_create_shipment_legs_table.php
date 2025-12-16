<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_legs', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedInteger('sequence');
            $table->string('from_type', 30)->default('origin');
            $table->string('to_type', 30)->default('destination');
            $table->text('from_description');
            $table->text('to_description');
            $table->string('status', 30)->default('pending');
            $table->unsignedBigInteger('courier_id')->nullable();
            $table->timestamp('planned_pickup_at')->nullable();
            $table->timestamp('planned_delivery_at')->nullable();
            $table->timestamp('actual_pickup_at')->nullable();
            $table->timestamp('actual_delivery_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'shipment_id']);
            $table->index(['shipment_id', 'sequence']);
            $table->index(['courier_id', 'status']);

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');

            $table->foreign('shipment_id')
                ->references('id')
                ->on('shipments')
                ->onDelete('cascade');

            $table->foreign('courier_id')
                ->references('id')
                ->on('couriers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_legs');
    }
};
