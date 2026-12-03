<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_guests_to_login()
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_home_redirects_authenticated_users_to_dashboard()
    {
        $this->actingAs(User::factory()->create());

        $this->get('/')->assertRedirect('/dashboard');
    }

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')
            ->where('counts', [
                'fiberCabinets' => 0,
                'repairTickets' => 0,
                'repairLogs' => 0,
                'subscribers' => 0,
                'technicianTeams' => 0,
            ]));
    }
}
