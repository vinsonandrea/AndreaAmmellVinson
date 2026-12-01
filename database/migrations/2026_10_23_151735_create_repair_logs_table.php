<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('repair_logs')) {
            $requiredColumns = ['log_id', 'ticket_id', 'repair_start', 'repair_end', 'repair_cost', 'created_at', 'updated_at'];
            $missingColumns = array_diff($requiredColumns, Schema::getColumnListing('repair_logs'));

            if ($missingColumns !== []) {
                throw new RuntimeException(
                    'The existing repair_logs table is missing required columns: '.implode(', ', $missingColumns)
                );
            }

            return;
        }

        Schema::create('repair_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('ticket_id');
            $table->dateTime('repair_start')->nullable();
            $table->dateTime('repair_end')->nullable(); // Completion timestamp
            $table->decimal('labor_hours', 8, 2)->default(0);
            $table->decimal('repair_cost', 10, 2)->default(0.00); // Calculated based on labor

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_logs');
    }
};