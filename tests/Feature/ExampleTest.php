<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guests_are_redirected_to_login_before_viewing_reports(): void
    {
        $response = $this->get('/reports');

        $response->assertRedirect(route('login'));
    }
}
