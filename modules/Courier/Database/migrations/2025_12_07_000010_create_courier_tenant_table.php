<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_tenant', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('courier_id');
            $table->unsignedBigInteger('tenant_id');
            $table->string('status', 20)->default('active');
            $table->boolean('is_primary')->default(false);
            $table->string('alias', 100)->nullable();
            $table->timestamps();

            $table->unique(['courier_id', 'tenant_id']);
            $table->index(['tenant_id', 'status']);

            $table->foreign('courier_id')
                ->references('id')
                ->on('couriers')
                ->onDelete('cascade');

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_tenant');
    }
};
