<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_locations', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('courier_id');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('heading', 5, 2)->nullable();
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->string('source', 30)->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['courier_id', 'recorded_at']);

            $table->foreign('courier_id')
                ->references('id')
                ->on('couriers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_locations');
    }
};
