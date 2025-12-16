<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            if (!Schema::hasColumn('customers', 'pricing_tier')) {
                $table->string('pricing_tier', 50)->nullable()->after('discount_value');
            }
            if (!Schema::hasColumn('customers', 'pricing_segment')) {
                $table->string('pricing_segment', 50)->nullable()->after('pricing_tier');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            if (Schema::hasColumn('customers', 'pricing_segment')) {
                $table->dropColumn('pricing_segment');
            }
            if (Schema::hasColumn('customers', 'pricing_tier')) {
                $table->dropColumn('pricing_tier');
            }
        });
    }
};
