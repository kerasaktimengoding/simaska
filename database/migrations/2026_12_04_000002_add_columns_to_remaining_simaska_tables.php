<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Keanggotaan
        Schema::table('households', function (Blueprint $table) {
            if (! Schema::hasColumn('households', 'kk_number')) {
                $table->string('kk_number')->unique()->after('id');
                $table->string('head_of_family')->after('kk_number');
                $table->text('address')->nullable()->after('head_of_family');
                $table->string('rt')->nullable()->after('address');
                $table->string('rw')->nullable()->after('rt');
                $table->string('phone')->nullable()->after('rw');
                $table->boolean('is_active')->default(true)->after('phone');
            }
        });

        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'household_id')) {
                $table->foreignId('household_id')->after('id')->constrained('households')->cascadeOnDelete();
                $table->string('nik')->unique()->after('household_id');
                $table->string('name')->after('nik');
                $table->string('gender')->default('L')->after('name');
                $table->date('birth_date')->nullable()->after('gender');
                $table->string('relationship')->nullable()->after('birth_date');
                $table->string('phone')->nullable()->after('relationship');
                $table->string('status')->default('aktif')->after('phone');
            }
        });

        Schema::table('memberships', function (Blueprint $table) {
            if (! Schema::hasColumn('memberships', 'household_id')) {
                $table->foreignId('household_id')->after('id')->constrained('households')->cascadeOnDelete();
                $table->string('membership_number')->unique()->after('household_id');
                $table->date('joined_at')->nullable()->after('membership_number');
                $table->string('status')->default('aktif')->after('joined_at');
                $table->text('notes')->nullable()->after('status');
            }
        });

        // Iuran & Pembayaran
        Schema::table('contribution_types', function (Blueprint $table) {
            if (! Schema::hasColumn('contribution_types', 'name')) {
                $table->string('name')->after('id');
                $table->decimal('amount', 15, 2)->default(0)->after('name');
                $table->string('period')->default('bulanan')->after('amount');
                $table->text('description')->nullable()->after('period');
                $table->boolean('is_active')->default(true)->after('description');
            }
        });

        Schema::table('contribution_invoices', function (Blueprint $table) {
            if (! Schema::hasColumn('contribution_invoices', 'household_id')) {
                $table->foreignId('household_id')->after('id')->constrained('households')->cascadeOnDelete();
                $table->foreignId('contribution_type_id')->after('household_id')->constrained('contribution_types')->cascadeOnDelete();
                $table->string('invoice_number')->unique()->after('contribution_type_id');
                $table->string('period_label')->nullable()->after('invoice_number');
                $table->decimal('amount', 15, 2)->default(0)->after('period_label');
                $table->date('due_date')->nullable()->after('amount');
                $table->string('status')->default('unpaid')->after('due_date');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'household_id')) {
                $table->foreignId('household_id')->after('id')->constrained('households')->cascadeOnDelete();
                $table->foreignId('contribution_invoice_id')->nullable()->after('household_id')->constrained('contribution_invoices')->nullOnDelete();
                $table->string('payment_number')->unique()->after('contribution_invoice_id');
                $table->date('payment_date')->after('payment_number');
                $table->decimal('amount', 15, 2)->default(0)->after('payment_date');
                $table->string('method')->default('tunai')->after('amount');
                $table->string('status')->default('verified')->after('method');
                $table->text('notes')->nullable()->after('status');
            }
        });

        // Kematian & Santunan
        Schema::table('death_reports', function (Blueprint $table) {
            if (! Schema::hasColumn('death_reports', 'member_id')) {
                $table->foreignId('member_id')->after('id')->constrained('members')->cascadeOnDelete();
                $table->date('death_date')->after('member_id');
                $table->string('place_of_death')->nullable()->after('death_date');
                $table->string('cause_of_death')->nullable()->after('place_of_death');
                $table->string('reporter_name')->nullable()->after('cause_of_death');
                $table->string('status')->default('reported')->after('reporter_name');
                $table->text('notes')->nullable()->after('status');
            }
        });

        Schema::table('compensation_claims', function (Blueprint $table) {
            if (! Schema::hasColumn('compensation_claims', 'death_report_id')) {
                $table->foreignId('death_report_id')->after('id')->constrained('death_reports')->cascadeOnDelete();
                $table->string('claim_number')->unique()->after('death_report_id');
                $table->date('claim_date')->after('claim_number');
                $table->decimal('amount', 15, 2)->default(0)->after('claim_date');
                $table->string('status')->default('pending')->after('amount');
                $table->text('notes')->nullable()->after('status');
            }
        });

        Schema::table('compensation_disbursements', function (Blueprint $table) {
            if (! Schema::hasColumn('compensation_disbursements', 'compensation_claim_id')) {
                $table->foreignId('compensation_claim_id')->after('id')->constrained('compensation_claims')->cascadeOnDelete();
                $table->date('disbursement_date')->after('compensation_claim_id');
                $table->decimal('amount', 15, 2)->default(0)->after('disbursement_date');
                $table->string('recipient_name')->after('amount');
                $table->string('method')->default('tunai')->after('recipient_name');
                $table->text('notes')->nullable()->after('method');
            }
        });

        // Pengaturan
        Schema::table('roles', function (Blueprint $table) {
            if (! Schema::hasColumn('roles', 'name')) {
                $table->string('name')->unique()->after('id');
                $table->string('description')->nullable()->after('name');
            }
        });

        Schema::table('village_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('village_settings', 'key')) {
                $table->string('key')->unique()->after('id');
                $table->text('value')->nullable()->after('key');
                $table->string('description')->nullable()->after('value');
            }
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('activity_logs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
                $table->string('action')->after('user_id');
                $table->text('description')->nullable()->after('action');
            }
        });
    }

    public function down(): void
    {
        //
    }
};
