<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table): void {
            $table->decimal('final_price', 10, 2)->nullable()->after('estimated_price');
            $table->json('pricing_breakdown')->nullable()->after('final_price');
            $table->timestamp('last_priced_at')->nullable()->after('pricing_breakdown');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table): void {
            $table->dropColumn('final_price');
            $table->dropColumn('pricing_breakdown');
            $table->dropColumn('last_priced_at');
        });
    }
};
