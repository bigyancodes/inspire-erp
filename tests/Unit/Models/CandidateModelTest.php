<?php

namespace Tests\Unit\Models;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_pipeline_deployed_pro_and_passport_expiry_scopes(): void
    {
        $pro = User::factory()->create(['role' => User::ROLE_PRO]);

        Candidate::factory()->create([
            'status' => Candidate::STATUS_SELECTED,
            'pro_id' => $pro->id,
            'passport_expiry_date' => now()->addMonths(3),
        ]);

        Candidate::factory()->create([
            'status' => Candidate::STATUS_DEPLOYED,
            'pro_id' => null,
            'passport_expiry_date' => now()->addYears(3),
        ]);

        $this->assertSame(1, Candidate::activePipeline()->count());
        $this->assertSame(1, Candidate::deployed()->count());
        $this->assertSame(1, Candidate::forPro($pro->id)->count());
        $this->assertSame(1, Candidate::passportExpiringWithin(6)->count());
    }
}
