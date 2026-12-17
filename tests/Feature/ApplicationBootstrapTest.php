<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationBootstrapTest extends TestCase
{
    public function test_admin_routes_redirect_guests_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_api_routes_are_registered(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertExactJson(['message' => 'API is working!']);
    }

    public function test_console_routes_are_registered(): void
    {
        $this->artisan('inspire')->assertSuccessful();
    }
}
