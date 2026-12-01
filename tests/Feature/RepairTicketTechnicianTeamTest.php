<?php

namespace Tests\Feature;

use App\Models\FiberCabinet;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepairTicketTechnicianTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_creation_rejects_a_technician_team_that_is_not_registered(): void
    {
        $this->actingAs(User::factory()->create());

        Subscriber::create([
            'subscriber_account' => 'SUB-100',
            'subscriber_name' => 'Test Subscriber',
        ]);
        FiberCabinet::create([
            'cabinet_code' => 'CAB-100',
            'fault_location' => 'Test location',
        ]);

        $this->post('/repair-tickets', [
            'ticket_number' => 'RT-100',
            'subscriber_account' => 'SUB-100',
            'cabinet_code' => 'CAB-100',
            'technician_team' => 'Unregistered Team',
            'reported_issue' => 'Test issue',
            'ticket_status' => 'Open',
        ])
            ->assertSessionHasErrors('team_id');

        $this->assertDatabaseCount('technician_teams', 0);
        $this->assertDatabaseCount('repair_tickets', 0);
    }
}
