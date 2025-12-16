<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tenant_id');
            $table->string('type', 20);
            $table->string('work_type', 20)->default('spot');
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('company_name', 255)->nullable();
            $table->string('contact_name', 255)->nullable();
            $table->string('phone', 30);
            $table->string('phone_alt', 30)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('whatsapp_phone', 30)->nullable();
            $table->string('tax_number', 50)->nullable();
            $table->string('tax_number_type', 10)->nullable();
            $table->string('tax_office', 100)->nullable();
            $table->boolean('e_invoice_enabled')->default(false);
            $table->string('default_payment_method', 20)->nullable();
            $table->integer('payment_term_days')->nullable();
            $table->decimal('credit_limit', 12, 2)->nullable();
            $table->boolean('is_on_account_allowed')->default(false);
            $table->string('status', 20)->default('active');
            $table->string('risk_level', 20)->nullable();
            $table->string('segment', 20)->nullable();
            $table->string('source', 50)->nullable();
            $table->json('tags')->nullable();
            $table->string('contract_code', 50)->nullable();
            $table->timestamp('contract_start_at')->nullable();
            $table->timestamp('contract_end_at')->nullable();
            $table->integer('contract_min_volume')->nullable();
            $table->text('contract_notes')->nullable();
            $table->string('discount_type', 20)->nullable();
            $table->decimal('discount_value', 8, 2)->nullable();
            $table->boolean('allow_global_campaigns')->default(true);
            $table->boolean('allow_custom_campaigns')->default(true);
            $table->string('campaign_group', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('tenant_id');
            $table->unique(['tenant_id', 'phone']);
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'work_type']);

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
