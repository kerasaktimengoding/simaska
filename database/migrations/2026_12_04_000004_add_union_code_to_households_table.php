<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('households', function (Blueprint $table) {
            if (! Schema::hasColumn('households', 'union_code')) {
                $table->string('union_code', 30)->nullable()->after('kk_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('households', function (Blueprint $table) {
            if (Schema::hasColumn('households', 'union_code')) {
                $table->dropColumn('union_code');
            }
        });
    }
};
