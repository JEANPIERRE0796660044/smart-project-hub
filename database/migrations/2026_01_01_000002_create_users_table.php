<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('tenant_id')->nullable();
            $table->string('name');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->string('national_id')->nullable();
            $table->string('preferred_language', 5)->default('rw');
            $table->enum('verification_status', ['unverified','pending','verified'])->default('unverified');
            $table->boolean('mfa_enabled')->default(false);
            $table->rememberToken();
            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->unique(['tenant_id','email']);
            $table->index(['tenant_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
