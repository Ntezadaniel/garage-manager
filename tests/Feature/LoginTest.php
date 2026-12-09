<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_access_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'danntezaki@gmail.com',
            'password' => bcrypt('password'),
        ]);

        // Create team and membership
        $team = $user->currentTeam ?? $user->ownedTeams()->first();

        if (!$team) {
            $team = \App\Models\Team::factory()->create([
                'name' => 'Test Workshop',
                'is_personal' => false,
            ]);
            $team->members()->attach($user, ['role' => 'owner']);
            $user->update(['current_team_id' => $team->id]);
        }

        $response = $this->post('/login', [
            'email' => 'danntezaki@gmail.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/' . $team->slug . '/dashboard');

        // Follow redirect
        $response = $this->get('/' . $team->slug . '/dashboard');
        $response->assertOk();
    }
}