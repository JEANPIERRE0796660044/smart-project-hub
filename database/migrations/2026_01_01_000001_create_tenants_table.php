<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country', 2)->default('RW');
            $table->string('default_language', 5)->default('rw');
            $table->string('default_currency', 3)->default('RWF');
            $table->string('industry')->nullable();
            $table->enum('status', ['trial','active','suspended','cancelled'])->default('trial');
            $table->jsonb('settings')->default('{}');
            $table->boolean('is_sme')->default(true);
            $table->string('national_id')->nullable();
            $table->string('tin_number')->nullable();
            $table->string('mobile_money_provider')->nullable();
            $table->string('mobile_money_number')->nullable();
            $table->decimal('carbon_budget_kg', 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('tenants'); }
};
