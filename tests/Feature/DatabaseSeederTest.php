<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_expected_demo_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('stores', 3);
        $this->assertDatabaseCount('articles', 8);
        $this->assertDatabaseCount('sellers', 6);
        $this->assertDatabaseCount('stocks', 24);
        $this->assertDatabaseCount('stock_thresholds', 24);

        $this->assertDatabaseHas('stock_thresholds', [
            'threshold' => 10,
        ]);
    }
}
