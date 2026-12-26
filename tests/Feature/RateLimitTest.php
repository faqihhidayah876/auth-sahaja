<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_endpoint_returns_429_on_21st_request(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->get('/login')->assertOk();
        }

        $this->get('/login')->assertTooManyRequests();
    }
}

