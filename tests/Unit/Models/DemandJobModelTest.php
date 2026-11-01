<?php

namespace Tests\Unit\Models;

use App\Models\Demand;
use App\Models\DemandJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandJobModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_compensation_and_formatted_salary(): void
    {
        $job = DemandJob::factory()->create([
            'basic_salary' => 1500.00,
            'food_allowance_amount' => 300.50,
            'currency' => 'AED',
            'status' => DemandJob::STATUS_ACTIVE,
        ]);

        $this->assertTrue($job->isActive());
        $this->assertSame(1800.5, $job->totalCompensation());
        $this->assertSame('AED 1,500.00', $job->formattedSalary());
    }

    public function test_for_demand_and_active_scopes(): void
    {
        $demandA = Demand::factory()->create();
        $demandB = Demand::factory()->create();

        DemandJob::factory()->create(['demand_id' => $demandA->id, 'status' => DemandJob::STATUS_ACTIVE]);
        DemandJob::factory()->create(['demand_id' => $demandB->id, 'status' => DemandJob::STATUS_CANCELLED]);

        $this->assertSame(1, DemandJob::forDemand($demandA->id)->count());
        $this->assertSame(1, DemandJob::active()->count());
    }
}
