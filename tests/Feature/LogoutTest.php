<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    public function test_logout_control_submits_a_post_request(): void
    {
        $response = $this->actingAs(User::factory()->make())
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('<form action="' . route('logout') . '" method="POST">', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_authenticated_user_can_log_out_with_a_post_request(): void
    {
        $response = $this->actingAs(User::factory()->make(['remember_token' => null]))
            ->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
