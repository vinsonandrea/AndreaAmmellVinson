<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $foreignKeyExists = collect(Schema::getForeignKeys('repair_logs'))->contains(
            fn (array $foreignKey) => $foreignKey['columns'] === ['ticket_id']
                && $foreignKey['foreign_table'] === 'repair_tickets'
                && $foreignKey['foreign_columns'] === ['ticket_id']
        );

        if ($foreignKeyExists) {
            return;
        }

        Schema::table('repair_logs', function (Blueprint $table) {
            $table->foreign('ticket_id')->references('ticket_id')->on('repair_tickets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $foreignKey = collect(Schema::getForeignKeys('repair_logs'))->first(
            fn (array $foreignKey) => $foreignKey['columns'] === ['ticket_id']
                && $foreignKey['foreign_table'] === 'repair_tickets'
                && $foreignKey['foreign_columns'] === ['ticket_id']
        );

        if ($foreignKey !== null) {
            Schema::table('repair_logs', function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey['name']);
            });
        }
    }
};
