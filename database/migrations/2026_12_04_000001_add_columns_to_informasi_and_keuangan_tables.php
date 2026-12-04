<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            if (! Schema::hasColumn('announcements', 'title')) {
                $table->string('title')->after('id');
                $table->string('category')->nullable()->after('title');
                $table->text('content')->after('category');
                $table->boolean('is_published')->default(true)->after('content');
                $table->timestamp('published_at')->nullable()->after('is_published');
            }
        });

        Schema::table('documents', function (Blueprint $table) {
            if (! Schema::hasColumn('documents', 'title')) {
                $table->string('title')->after('id');
                $table->string('category')->nullable()->after('title');
                $table->string('file_path')->after('category');
                $table->text('description')->nullable()->after('file_path');
                $table->boolean('is_public')->default(true)->after('description');
            }
        });

        Schema::table('cash_accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('cash_accounts', 'name')) {
                $table->string('name')->after('id');
                $table->string('type')->default('tunai')->after('name');
                $table->string('account_number')->nullable()->after('type');
                $table->decimal('balance', 15, 2)->default(0)->after('account_number');
                $table->text('description')->nullable()->after('balance');
                $table->boolean('is_active')->default(true)->after('description');
            }
        });

        Schema::table('financial_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('financial_transactions', 'cash_account_id')) {
                $table->foreignId('cash_account_id')->after('id')->constrained('cash_accounts')->cascadeOnDelete();
                $table->date('transaction_date')->after('cash_account_id');
                $table->string('type')->after('transaction_date'); // income | expense
                $table->string('category')->nullable()->after('type');
                $table->decimal('amount', 15, 2)->after('category');
                $table->text('description')->nullable()->after('amount');
                $table->string('reference_number')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('financial_transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cash_account_id');
            $table->dropColumn(['transaction_date', 'type', 'category', 'amount', 'description', 'reference_number']);
        });

        Schema::table('cash_accounts', function (Blueprint $table) {
            $table->dropColumn(['name', 'type', 'account_number', 'balance', 'description', 'is_active']);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['title', 'category', 'file_path', 'description', 'is_public']);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['title', 'category', 'content', 'is_published', 'published_at']);
        });
    }
};
