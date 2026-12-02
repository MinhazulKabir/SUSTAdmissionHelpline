<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Transportation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransportationModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_formats_cost_labels(): void
    {
        $numeric = new Transportation(['cost' => '20']);
        $descriptive = new Transportation(['cost' => '15-20 BDT (CNG)']);
        $empty = new Transportation(['cost' => null]);

        $this->assertSame('৳20 BDT', $numeric->formattedCost());
        $this->assertSame('15-20 BDT (CNG)', $descriptive->formattedCost());
        $this->assertSame('Fare varies', $empty->formattedCost());
    }

    public function test_it_filters_routes_with_scopes(): void
    {
        Transportation::factory()->create([
            'source' => 'Ambarkhana Point, Sylhet',
            'middle_point' => 'Modina Market',
            'destination' => 'SUST Main Gate',
            'cost' => '20',
        ]);
        Transportation::factory()->create([
            'source' => 'Kadamtali Terminal',
            'middle_point' => 'Bandarbazar',
            'destination' => 'Zindabazar',
            'cost' => '15',
        ]);

        $byRoute = Transportation::query()->matchingRoute('Ambarkhana Point, Sylhet', 'SUST Main Gate')->get();
        $bySearch = Transportation::query()->search('Bandarbazar')->get();

        $this->assertCount(1, $byRoute);
        $this->assertSame('Ambarkhana Point, Sylhet', $byRoute->first()->source);
        $this->assertCount(1, $bySearch);
        $this->assertSame('Kadamtali Terminal', $bySearch->first()->source);
    }
}
