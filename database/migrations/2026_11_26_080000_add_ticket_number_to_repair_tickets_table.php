<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('repair_tickets', 'ticket_number')) {
            Schema::table('repair_tickets', function (Blueprint $table) {
                $table->string('ticket_number', 100)->nullable()->unique()->after('ticket_id');
            });
        }

        $tickets = DB::table('repair_tickets')
            ->whereNull('ticket_number')
            ->orderBy('ticket_id')
            ->get(['ticket_id']);

        foreach ($tickets as $ticket) {
            DB::table('repair_tickets')
                ->where('ticket_id', $ticket->ticket_id)
                ->update(['ticket_number' => 'RT-'.$ticket->ticket_id]);
        }
    }

    public function down(): void
    {
        Schema::table('repair_tickets', function (Blueprint $table) {
            $table->dropUnique(['ticket_number']);
            $table->dropColumn('ticket_number');
        });
    }
};
