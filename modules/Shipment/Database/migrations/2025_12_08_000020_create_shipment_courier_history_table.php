<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_courier_history', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('from_courier_id')->nullable();
            $table->unsignedBigInteger('to_courier_id')->nullable();
            $table->unsignedBigInteger('changed_by_user_id')->nullable();
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'shipment_id']);
            $table->index(['to_courier_id']);

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');

            $table->foreign('shipment_id')
                ->references('id')
                ->on('shipments')
                ->onDelete('cascade');

            $table->foreign('from_courier_id')
                ->references('id')
                ->on('couriers')
                ->nullOnDelete();

            $table->foreign('to_courier_id')
                ->references('id')
                ->on('couriers')
                ->nullOnDelete();

            $table->foreign('changed_by_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_courier_history');
    }
};
