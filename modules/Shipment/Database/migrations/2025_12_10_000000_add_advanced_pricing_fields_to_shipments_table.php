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
            if (!Schema::hasColumn('shipments', 'weight_kg')) {
                $table->decimal('weight_kg', 8, 3)->nullable()->after('estimated_price');
            }
            if (!Schema::hasColumn('shipments', 'volume_dm3')) {
                $table->decimal('volume_dm3', 8, 3)->nullable()->after('weight_kg');
            }
            if (!Schema::hasColumn('shipments', 'item_count')) {
                $table->unsignedInteger('item_count')->nullable()->after('volume_dm3');
            }
            if (!Schema::hasColumn('shipments', 'campaign_code')) {
                $table->string('campaign_code', 50)->nullable()->after('item_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table): void {
            if (Schema::hasColumn('shipments', 'campaign_code')) {
                $table->dropColumn('campaign_code');
            }
            if (Schema::hasColumn('shipments', 'item_count')) {
                $table->dropColumn('item_count');
            }
            if (Schema::hasColumn('shipments', 'volume_dm3')) {
                $table->dropColumn('volume_dm3');
            }
            if (Schema::hasColumn('shipments', 'weight_kg')) {
                $table->dropColumn('weight_kg');
            }
        });
    }
};
