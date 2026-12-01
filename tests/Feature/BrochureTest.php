<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrochureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_brochure_routes_render_successfully(): void
    {
        $routes = [
            '/' => 'cover',
            '/hub' => 'hub',
            '/pricelist' => 'pricelist',
            '/notes' => 'notes',
            '/family' => 'family',
            '/address' => 'address',
        ];

        foreach ($routes as $uri => $expectedPage) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee('Zxhi Bakes');
            $response->assertSee('data-initial-page="' . $expectedPage . '"', false);
        }
    }

    public function test_brochure_data_endpoint_returns_seeded_catalog(): void
    {
        $response = $this->getJson('/brochure/data');

        $response->assertOk()
            ->assertJsonPath('brand.name', 'Zxhi Bakes')
            ->assertJsonCount(6, 'products')
            ->assertJsonCount(5, 'notes')
            ->assertJsonCount(2, 'locations')
            ->assertJsonCount(4, 'reviews');
    }

    public function test_customer_can_submit_live_review(): void
    {
        $response = $this->postJson('/brochure/reviews', [
            'customer_name' => 'Bianca Cruz',
            'location' => 'Pasig',
            'favorite_treat' => 'Classic Choco Chip',
            'rating' => 5,
            'message' => 'Warm, gooey chocolate chunks and super fast delivery!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('review.customer_name', 'Bianca Cruz')
            ->assertJsonPath('review.initials', 'BC');

        $this->assertDatabaseHas('brochure_reviews', [
            'customer_name' => 'Bianca Cruz',
            'rating' => 5,
        ]);
    }

    public function test_customer_can_submit_order_inquiry_with_server_verified_totals(): void
    {
        $response = $this->postJson('/brochure/inquiries', [
            'customer_name' => 'Marco Reyes',
            'contact_info' => '09171234567',
            'delivery_area' => 'Delivery - Quezon City',
            'preferred_date' => '2026-12-05',
            'notes' => 'Birthday ribbon please!',
            'items' => [
                ['slug' => 'classic-choco-chip', 'qty' => 6], // 6 * 65 = 390
                ['slug' => 'chocolate-bento-cake', 'qty' => 1], // 1 * 350 = 350
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('inquiry.estimated_total', 740)
            ->assertJsonPath('inquiry.estimated_total_display', '₱740.00');

        $this->assertDatabaseHas('brochure_inquiries', [
            'customer_name' => 'Marco Reyes',
            'estimated_total' => 740.00,
        ]);
    }
}
