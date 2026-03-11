<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_varsha_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/varsha/login');
    }
}
