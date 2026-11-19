<?php

namespace Tests\Unit\Services;

use App\Models\Candidate;
use App\Models\ProCommission;
use App\Models\User;
use App\Services\ProPerformanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProPerformanceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculates_pro_conversion_rate_and_commission_totals(): void
    {
        $pro = User::factory()->create(['role' => User::ROLE_PRO]);

        $deployed = Candidate::factory()->create(['pro_id' => $pro->id, 'status' => Candidate::STATUS_DEPLOYED]);
        Candidate::factory()->create(['pro_id' => $pro->id, 'status' => Candidate::STATUS_SELECTED]);

        ProCommission::factory()->create(['pro_id' => $pro->id, 'candidate_id' => $deployed->id, 'amount' => 10000, 'status' => ProCommission::STATUS_PAID]);
        ProCommission::factory()->create(['pro_id' => $pro->id, 'candidate_id' => $deployed->id, 'amount' => 5000, 'status' => ProCommission::STATUS_PENDING]);

        $service = new ProPerformanceService;
        $metrics = $service->summarizeForPro($pro);

        $this->assertSame(2, $metrics['total_candidates']);
        $this->assertSame(1, $metrics['deployed_count']);
        $this->assertSame(1, $metrics['active_pipeline']);
        $this->assertSame(50.0, $metrics['conversion_rate']);
        $this->assertSame(10000.0, $metrics['commission_paid']);
        $this->assertSame(5000.0, $metrics['commission_pending']);
    }
}
