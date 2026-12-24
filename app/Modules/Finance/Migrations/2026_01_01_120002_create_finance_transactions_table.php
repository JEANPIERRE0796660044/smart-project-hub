<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('category_id')->index();
            $table->enum('type', ['income', 'expense']);
            $table->string('code');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('RWF');
            $table->string('description')->nullable();
            $table->date('transaction_date');
            $table->string('reference')->nullable();
            $table->string('payment_method')->nullable();
            $table->uuid('project_id')->nullable()->index();
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'transaction_date']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('category_id')->references('id')->on('finance_categories')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_transactions');
    }
};
