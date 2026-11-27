<?php

namespace Tests\Feature\EdgeCases;

use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProCommissionIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pro_sees_only_own_commissions_and_cannot_create_or_approve(): void
    {
        $proA = User::factory()->pro()->create();
        $proB = User::factory()->pro()->create();

        $ownCommission = ProCommission::factory()->forPro($proA)->create(['commission_number' => 'COM-2026-1111']);
        $otherCommission = ProCommission::factory()->forPro($proB)->create(['commission_number' => 'COM-2026-2222']);

        $this->actingAs($proA)
            ->get(route('accounts.commissions.index'))
            ->assertOk()
            ->assertSee($ownCommission->commission_number)
            ->assertDontSee($otherCommission->commission_number);

        $this->actingAs($proA)->get(route('accounts.commissions.create'))->assertForbidden();
        $this->actingAs($proA)->post(route('accounts.commissions.approve', $ownCommission))->assertForbidden();
    }
}
