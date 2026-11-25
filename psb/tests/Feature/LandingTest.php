<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    /**
     * Test status landing page apakah 200 ok atau tidak.
     *
     * @return void
     */
    public function test_status_landing_page()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
