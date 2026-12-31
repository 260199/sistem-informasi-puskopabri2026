<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('head_offices', function (Blueprint $table) {
            $table->id();
            $table->string('app_name')->default('PuskoPabri');
            $table->string('app_tagline')->nullable();
            $table->string('name');
            $table->string('location')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 64)->nullable();
            $table->string('email')->nullable();
            $table->string('leader')->nullable();
            $table->string('established', 16)->nullable();
            $table->timestamps();
        });

        Schema::create('resorts', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('branch_id', 64)->index();
            $table->unsignedInteger('number')->default(1);
            $table->string('name');
            $table->string('officer')->nullable();
            $table->decimal('initial_balance', 18, 2)->default(0);
            $table->string('status', 20)->default('Aktif')->index();
            $table->char('na', 1)->default('N');
            $table->timestamp('deactivated_at')->nullable();
            $table->string('deactivated_by')->nullable();
            $table->text('deactivated_reason')->nullable();
            $table->string('transferred_to_resort_id', 64)->nullable();
            $table->decimal('transferred_amount', 18, 2)->default(0);
            $table->timestamp('transferred_at')->nullable();
            $table->boolean('balance_locked')->default(false);
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            $table->index(['branch_id', 'number']);
        });

        Schema::create('rekap_records', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('user_id', 64)->nullable()->index();
            $table->string('branch_id', 64)->index();
            $table->string('resort_id', 64)->index();
            $table->date('tanggal')->index();
            $table->unsignedInteger('anggota_lama')->default(0);
            $table->unsignedInteger('anggota_baru')->default(0);
            $table->unsignedInteger('total_auth')->default(0);
            $table->decimal('target', 18, 2)->default(0);
            $table->decimal('stort', 18, 2)->default(0);
            $table->decimal('drop', 18, 2)->default(0);
            $table->decimal('casbon', 18, 2)->default(0);
            $table->decimal('aut', 18, 2)->default(0);
            $table->decimal('transp', 18, 2)->default(0);
            $table->decimal('kendaraan', 18, 2)->default(0);
            $table->longText('foto_casbon')->nullable();
            $table->string('foto_casbon_name')->nullable();
            $table->decimal('reported_saldo_akhir', 18, 2)->nullable();
            $table->text('pakai_note')->nullable();
            $table->boolean('final')->default(false)->index();

            // Server-computed formula outputs (cached for reporting & audit)
            $table->decimal('simp', 18, 2)->default(0);
            $table->decimal('adm', 18, 2)->default(0);
            $table->decimal('drop_120', 18, 2)->default(0);
            $table->decimal('jml', 18, 2)->default(0);
            $table->decimal('jml2', 18, 2)->default(0);
            $table->decimal('tunai', 18, 2)->default(0);
            $table->decimal('saldo_harian', 18, 2)->default(0);
            $table->decimal('persen', 10, 4)->default(0);
            $table->decimal('drop_berjalan', 18, 2)->default(0);
            $table->decimal('storting_berjalan', 18, 2)->default(0);
            $table->decimal('persen_2', 10, 4)->default(0);
            $table->decimal('casbon_pakai', 18, 2)->default(0);
            $table->decimal('saldo_akhir', 18, 2)->default(0);
            $table->decimal('saldo_akhir_pimpinan', 18, 2)->default(0);
            $table->json('calc_values')->nullable();
            $table->timestamps();

            $table->unique(['resort_id', 'tanggal']);
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            $table->foreign('resort_id')->references('id')->on('resorts')->cascadeOnDelete();
        });

        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('source_rekap_id', 64)->nullable()->index();
            $table->string('source_type', 40)->default('manual')->index();
            $table->string('branch_id', 64)->index();
            $table->date('tanggal')->index();
            $table->string('type', 16)->index(); // masuk | keluar
            $table->string('category', 120);
            $table->decimal('amount', 18, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('created_by')->nullable();
            $table->string('user_id', 64)->nullable()->index();
            $table->timestamps();

            $table->foreign('source_rekap_id')->references('id')->on('rekap_records')->nullOnDelete();
            $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('balance_transfers', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('branch_id', 64)->index();
            $table->string('from_resort_id', 64)->index();
            $table->string('to_resort_id', 64)->index();
            $table->decimal('amount', 18, 2)->default(0);
            $table->text('reason')->nullable();
            $table->string('transferred_by')->nullable();
            $table->timestamp('transferred_at')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnDelete();
            $table->foreign('from_resort_id')->references('id')->on('resorts')->cascadeOnDelete();
            $table->foreign('to_resort_id')->references('id')->on('resorts')->cascadeOnDelete();
        });

        Schema::create('formulas', function (Blueprint $table) {
            $table->string('key', 64)->primary();
            $table->unsignedInteger('no')->default(1);
            $table->string('label', 120);
            $table->string('expr', 500);
            $table->string('format', 20)->default('rupiah');
            $table->text('desc')->nullable();
            $table->timestamps();
        });

        Schema::create('saldo_configs', function (Blueprint $table) {
            $table->id();
            $table->string('fiscal_year', 10)->default('2025');
            $table->date('cutoff_date')->nullable();
            $table->boolean('allow_staff_edit')->default(false);
            $table->unsignedInteger('formula_version')->default(4);
            $table->timestamps();
        });

        Schema::create('saldo_audit_logs', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('target');
            $table->decimal('from_value', 18, 2)->default(0);
            $table->decimal('to_value', 18, 2)->default(0);
            $table->string('by_name');
            $table->timestamp('logged_at')->index();
            $table->timestamps();
        });

        Schema::create('email_configs', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(true);
            $table->string('mode', 30)->default('simulation');
            $table->text('recipients')->nullable();
            $table->string('subject_template')->nullable();
            $table->boolean('trigger_on_save')->default(true);
            $table->boolean('trigger_on_import')->default(true);
            $table->string('emailjs_service_id')->nullable();
            $table->string('emailjs_template_id')->nullable();
            $table->string('emailjs_public_key')->nullable();
            $table->string('webhook_url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('event_type', 40)->nullable();
            $table->string('mode', 30)->nullable();
            $table->text('recipients')->nullable();
            $table->string('subject')->nullable();
            $table->text('summary_text')->nullable();
            $table->string('status', 30)->default('simulated');
            $table->json('payload')->nullable();
            $table->timestamp('sent_at')->index();
            $table->timestamps();
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('action', 60);
            $table->string('filename')->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('by_name')->nullable();
            $table->timestamp('logged_at')->index();
            $table->timestamps();
        });

        Schema::create('app_settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('email_configs');
        Schema::dropIfExists('saldo_audit_logs');
        Schema::dropIfExists('saldo_configs');
        Schema::dropIfExists('formulas');
        Schema::dropIfExists('balance_transfers');
        Schema::dropIfExists('cash_transactions');
        Schema::dropIfExists('rekap_records');
        Schema::dropIfExists('resorts');
        Schema::dropIfExists('head_offices');
    }
};
