<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('repair_tickets', 'ticket_type')) {
            Schema::table('repair_tickets', function (Blueprint $table) {
                $table->string('ticket_type', 100)->nullable()->after('ticket_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('repair_tickets', 'ticket_type')) {
            Schema::table('repair_tickets', function (Blueprint $table) {
                $table->dropColumn('ticket_type');
            });
        }
    }
};
