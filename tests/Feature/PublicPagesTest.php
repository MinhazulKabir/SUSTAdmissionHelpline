<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Association;
use App\Models\EmergencyInfo;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Transportation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_render_successfully(): void
    {
        $this->seed();

        $routes = [
            '/',
            '/transportation',
            '/association',
            '/hotel-information',
            '/restaurant-information',
            '/emergency-information',
            '/guide',
            '/up',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_public_search_filters_associations_hotels_and_restaurants(): void
    {
        Association::factory()->create(['name' => 'Dhaka Association', 'district' => 'Dhaka']);
        Association::factory()->create(['name' => 'Rajshahi Association', 'district' => 'Rajshahi']);

        Hotel::factory()->create(['name' => 'Hotel Noorjahan Grand', 'address' => 'Dargah Gate']);
        Hotel::factory()->create(['name' => 'All Season Lodge', 'address' => 'Zindabazar']);

        Restaurant::factory()->create(['name' => 'Panshi Restaurant', 'address' => 'Zindabazar']);
        Restaurant::factory()->create(['name' => 'Palki Restaurant', 'address' => 'East Zindabazar']);

        $this->get('/association?q=Dhaka')
            ->assertOk()
            ->assertSee('Dhaka Association')
            ->assertDontSee('Rajshahi Association');

        $this->get('/hotel-information?search_hotel=Noorjahan')
            ->assertOk()
            ->assertSee('Hotel Noorjahan Grand')
            ->assertDontSee('All Season Lodge');

        $this->get('/restaurant-information?q=Panshi')
            ->assertOk()
            ->assertSee('Panshi Restaurant')
            ->assertDontSee('Palki Restaurant');
    }

    public function test_pagination_preserves_search_query_string(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Association::factory()->create([
                'name' => "Sylhet Chapter {$i}",
                'district' => 'Sylhet',
            ]);
        }

        $this->get('/association?q=Sylhet')
            ->assertOk()
            ->assertSee('q=Sylhet&amp;page=2', false);
    }

    public function test_transportation_filter_shows_matching_routes_and_fare(): void
    {
        Transportation::factory()->create([
            'source' => 'Ambarkhana Point',
            'middle_point' => 'Modina Market',
            'destination' => 'SUST Main Gate',
            'cost' => '20',
        ]);
        Transportation::factory()->create([
            'source' => 'Railway Station',
            'middle_point' => 'Chauhatta',
            'destination' => 'Bandarbazar',
            'cost' => '15',
        ]);

        $this->get('/transportation?source=Ambarkhana+Point&destination=SUST+Main+Gate')
            ->assertOk()
            ->assertSee('৳20 BDT')
            ->assertSee('Modina Market')
            ->assertDontSee('৳15 BDT');
    }

    public function test_emergency_page_renders_sanitized_content(): void
    {
        EmergencyInfo::factory()->create([
            'title' => 'Campus Medical',
            'phone' => '16263',
            'description' => '<p>Call 16263</p><script>alert(1)</script>',
        ]);

        $this->get('/emergency-information')
            ->assertOk()
            ->assertSee('Campus Medical')
            ->assertDontSee('<script>', false);
    }
}
