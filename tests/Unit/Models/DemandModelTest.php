<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Demand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaining_quota_and_active_helpers(): void
    {
        $demand = Demand::factory()->create([
            'total_quota' => 10,
            'status' => Demand::STATUS_ACTIVE,
            'expiry_date' => now()->addDays(15),
        ]);

        Candidate::factory()->count(3)->create(['demand_id' => $demand->id]);

        $this->assertTrue($demand->isActive());
        $this->assertFalse($demand->isExpired());
        $this->assertSame(7, $demand->remainingQuota());
    }

    public function test_company_and_expiring_within_scopes(): void
    {
        $companyA = Company::factory()->create();
        $companyB = Company::factory()->create();

        Demand::factory()->create([
            'company_id' => $companyA->id,
            'status' => Demand::STATUS_ACTIVE,
            'expiry_date' => now()->addDays(10),
        ]);
        Demand::factory()->create([
            'company_id' => $companyB->id,
            'status' => Demand::STATUS_ACTIVE,
            'expiry_date' => now()->addDays(90),
        ]);

        $this->assertSame(1, Demand::forCompany($companyA->id)->count());
        $this->assertSame(1, Demand::expiringWithin(30)->count());
    }
}
