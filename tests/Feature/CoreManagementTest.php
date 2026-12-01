<?php

namespace Tests\Feature;

use App\Models\FiberCabinet;
use App\Models\Subscriber;
use App\Models\TechnicianTeam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_manage_subscriber_cabinet_and_team_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/subscribers', [
            'subscriber_account' => 'sub-200',
            'subscriber_name' => 'Test Subscriber',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('subscribers', [
            'subscriber_account' => 'SUB-200',
            'subscriber_name' => 'Test Subscriber',
        ]);

        $this->post('/fiber-cabinets', [
            'cabinet_code' => 'cab-200',
            'cabinet_type' => 'Distribution Frame',
            'fault_location' => 'Main Street',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fiber_cabinets', [
            'cabinet_code' => 'CAB-200',
            'cabinet_type' => 'Distribution Frame',
        ]);

        $this->post('/technician-teams', [
            'technician_team' => 'Response Team',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('technician_teams', [
            'technician_team' => 'Response Team',
        ]);
    }

    public function test_repair_ticket_creation_saves_ticket_type_and_automated_repair_log(): void
    {
        $this->actingAs(User::factory()->create());

        Subscriber::create([
            'subscriber_account' => 'SUB-300',
            'subscriber_name' => 'Test Subscriber',
        ]);

        FiberCabinet::create([
            'cabinet_code' => 'CAB-300',
            'cabinet_type' => 'Fiber Terminal',
            'fault_location' => 'Test location',
        ]);

        $team = TechnicianTeam::create([
            'technician_team' => 'Test Team',
        ]);

        $this->post('/repair-tickets', [
            'ticket_number' => 'RT-300',
            'ticket_type' => 'Fiber outage',
            'subscriber_account' => 'SUB-300',
            'cabinet_code' => 'CAB-300',
            'team_id' => $team->team_id,
            'reported_issue' => 'No internet connection',
            'ticket_status' => 'Resolved',
            'labor_hours' => 2.5,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('repair_tickets', [
            'ticket_number' => 'RT-300',
            'ticket_type' => 'Fiber outage',
            'ticket_status' => 'Resolved',
        ]);

        $this->assertDatabaseHas('repair_logs', [
            'labor_hours' => 2.5,
        ]);
    }

    public function test_repair_log_ticket_foreign_key_migration_is_idempotent(): void
    {
        $migration = require database_path('migrations/2026_12_01_230000_add_ticket_foreign_key_to_repair_logs_table.php');
        $migration->up();

        $ticketForeignKeys = array_filter(
            Schema::getForeignKeys('repair_logs'),
            fn (array $foreignKey) => $foreignKey['columns'] === ['ticket_id']
                && $foreignKey['foreign_table'] === 'repair_tickets'
                && $foreignKey['foreign_columns'] === ['ticket_id']
        );

        $this->assertCount(1, $ticketForeignKeys);
    }

    public function test_repair_log_table_migration_recovers_when_table_already_exists(): void
    {
        $migration = require database_path('migrations/2026_10_23_151735_create_repair_logs_table.php');

        $migration->up();

        $this->assertTrue(Schema::hasTable('repair_logs'));
        $this->assertTrue(Schema::hasColumn('repair_logs', 'ticket_id'));
    }
}
