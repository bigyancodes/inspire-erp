<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_and_csv_exports_enforce_role_restrictions(): void
    {
        $head = User::factory()->head()->create();
        $account = User::factory()->account()->create();
        $reception = User::factory()->reception()->create();
        $pro = User::factory()->pro()->create();

        $this->actingAs($head)->get(route('reports.index'))->assertOk();
        $this->actingAs($account)->get(route('reports.finance'))->assertOk();
        $this->actingAs($head)->get(route('reports.candidates.export-csv'))->assertOk();

        $this->actingAs($reception)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($pro)->get(route('reports.finance.export-csv'))->assertForbidden();
    }
}
