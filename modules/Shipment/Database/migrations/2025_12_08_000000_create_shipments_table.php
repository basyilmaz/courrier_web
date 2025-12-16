<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('reference', 50)->unique();
            $table->string('external_reference', 100)->nullable();
            $table->string('status', 30)->default('draft');
            $table->boolean('is_return')->default(false);

            $table->string('origin_contact_name', 100);
            $table->string('origin_contact_phone', 30);
            $table->text('origin_address');
            $table->string('destination_contact_name', 100);
            $table->string('destination_contact_phone', 30);
            $table->text('destination_address');

            $table->decimal('estimated_price', 10, 2)->nullable();
            $table->string('currency', 3)->default('TRY');

            $table->unsignedBigInteger('current_courier_id')->nullable();

            $table->timestamp('requested_pickup_at')->nullable();
            $table->timestamp('requested_delivery_at')->nullable();

            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'customer_id']);

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');

            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');

            $table->foreign('current_courier_id')
                ->references('id')
                ->on('couriers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
