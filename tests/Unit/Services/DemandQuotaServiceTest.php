<?php

namespace Tests\Unit\Services;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Services\DemandQuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandQuotaServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_summarizes_demand_and_job_quota_fill_rates(): void
    {
        $demand = Demand::factory()->create(['total_quota' => 10]);
        $job = DemandJob::factory()->create(['demand_id' => $demand->id, 'quota' => 4]);

        Candidate::factory()->count(4)->create([
            'demand_id' => $demand->id,
            'demand_job_id' => $job->id,
        ]);

        $service = new DemandQuotaService;

        $demandSummary = $service->summarizeDemand($demand);
        $this->assertSame(10, $demandSummary['total_quota']);
        $this->assertSame(4, $demandSummary['filled']);
        $this->assertSame(6, $demandSummary['remaining']);
        $this->assertSame(40.0, $demandSummary['fill_rate']);
        $this->assertFalse($demandSummary['is_full']);

        $jobSummary = $service->summarizeJob($job);
        $this->assertSame(100.0, $jobSummary['fill_rate']);
        $this->assertTrue($jobSummary['is_full']);
    }
}
