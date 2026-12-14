<?php

namespace Tests\Feature;

<<<<<<< HEAD
=======
// use Illuminate\Foundation\Testing\RefreshDatabase;
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
use Tests\TestCase;

class ExampleTest extends TestCase
{
<<<<<<< HEAD
    public function test_home_redirects_guest_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
=======
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    }
}
