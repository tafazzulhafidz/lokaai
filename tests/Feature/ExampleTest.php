<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_authenticated_users_see_the_dashboard_and_guests_are_redirected(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $user = User::factory()->make(['id' => 7, 'name' => 'Pencinta Budaya']);
        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, Pencinta Budaya.');
    }

    public function test_public_and_authenticated_screens_render(): void
    {
        foreach (['/login', '/register', '/lupa-password', '/tentang', '/kebijakan-privasi', '/syarat-ketentuan'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->actingAs(User::factory()->make(['id' => 8]))
            ->get('/dashboard/budaya')->assertOk();
        $this->get('/dashboard/budaya/sangkuriang')->assertOk();
        $this->get('/dashboard/tanya')->assertOk();
        $this->get('/dashboard/kontribusi')->assertOk();
        $this->get('/dashboard/profil')->assertOk();
    }
}
