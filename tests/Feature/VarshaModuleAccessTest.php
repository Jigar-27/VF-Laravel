<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VarshaModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_access_employee_module(): void
    {
        $this->seed();

        $this->withSession([
            'varsha_logged_in' => true,
            'varsha_user_id' => 2,
            'varsha_role' => 2,
            'varsha_name' => 'pavan',
        ]);

        $response = $this->get('/varsha/employee/users');

        $response->assertStatus(200);
    }

    public function test_employee_cannot_access_customer_module(): void
    {
        $this->seed();

        $this->withSession([
            'varsha_logged_in' => true,
            'varsha_user_id' => 2,
            'varsha_role' => 2,
            'varsha_name' => 'pavan',
        ]);

        $response = $this->get('/varsha/customer/users');

        $response->assertStatus(403);
    }
}
