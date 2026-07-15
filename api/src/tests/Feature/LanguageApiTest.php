<?php

namespace Tests\Feature;
use Database\Seeders\LanguageTestSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_can_get_languages_list(): void
    {
        $this->seed(LanguageTestSeeder::class);

        $response = $this->getJson('/api/v1/languages',['X-API-Key' => env('API_KEY'),]);

        $response->assertStatus(200);
    }
}
