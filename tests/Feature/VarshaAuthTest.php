<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VarshaAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_legacy_credentials(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'name' => 'jigar',
            'password' => 'jj@99',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertTrue((bool) session('varsha_logged_in'));
        $this->assertSame(1, session('varsha_role'));
    }
}
