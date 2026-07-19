<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MiddlewareTest extends TestCase
{
    public function test_request_without_api_key_returns_unauthorized(): void
    {
        $response = $this->getJson('/api/v1/contacts');
        $response->assertUnauthorized();
    }
}
