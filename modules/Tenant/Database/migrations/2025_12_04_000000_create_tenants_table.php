<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('slug', 100)->unique();
            $table->string('code', 50)->unique()->nullable();
            $table->string('status', 20);
            $table->string('plan', 50)->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->string('domain', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
