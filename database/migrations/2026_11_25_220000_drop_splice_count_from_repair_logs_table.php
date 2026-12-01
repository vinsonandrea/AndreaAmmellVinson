<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('repair_logs', 'splice_count')) {
            Schema::table('repair_logs', function (Blueprint $table) {
                $table->dropColumn('splice_count');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('repair_logs', 'splice_count')) {
            Schema::table('repair_logs', function (Blueprint $table) {
                $table->integer('splice_count')->default(0);
            });
        }
    }
};
