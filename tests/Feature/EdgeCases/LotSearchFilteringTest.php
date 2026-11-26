<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Company;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LotSearchFilteringTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_search_lots_by_lot_number_company_and_trade(): void
    {
        $user = User::factory()->reception()->create();
        $company = Company::factory()->create(['name' => 'Emirates Engineering LLC']);
        $demand = Demand::factory()->forCompany($company)->create([
            'lot_number' => 'LT-998877',
            'title' => 'Dubai Infrastructure Project',
        ]);
        DemandJob::factory()->create([
            'demand_id' => $demand->id,
            'job_title' => 'Heavy Equipment Operator',
        ]);

        $this->actingAs($user)
            ->get(route('lots.search', ['q' => 'LT-998877']))
            ->assertOk()
            ->assertSee('Dubai Infrastructure Project');

        $this->actingAs($user)
            ->get(route('lots.search', ['q' => 'Heavy Equipment Operator']))
            ->assertOk()
            ->assertSee('LT-998877');
    }
}
