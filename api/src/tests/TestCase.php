<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        abort_unless(app()->environment('testing'), 500, 'Тесты нельзя гонять вне testing!');

        $dbName = config('database.connections.' . config('database.default') . '.database');
        abort_unless(str_contains($dbName, 'test'), 500, "Похоже, это не тестовая БД: {$dbName}");
    }

    protected function apiGet(string $uri)
    {
        return $this->getJson('/api/v1/'.ltrim($uri, '/'), ['X-API-Key' => config('services.api_key')]);
    }
}
