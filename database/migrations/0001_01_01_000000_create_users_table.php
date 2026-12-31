<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('city');
            $table->string('manager')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 64)->nullable();
            $table->boolean('is_headquarters')->default(false);
            $table->decimal('initial_cash_balance', 18, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('name');
            $table->string('username', 100)->unique();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role', 40)->default('Admin Staff')->index();
            $table->string('branch_id', 64)->nullable()->index();
            $table->string('status', 20)->default('Aktif');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->nullOnDelete();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('user_id', 64)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('branches');
    }
};
