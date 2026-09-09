<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $accountant;

    protected User $docUser;

    protected User $receptionist;

    protected User $proUser;

    protected Company $company;

    protected Demand $demand;

    protected Candidate $candidate;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->headUser = User::factory()->create([
            'role' => User::ROLE_HEAD,
            'status' => 'active',
        ]);

        $this->accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNT,
            'status' => 'active',
        ]);

        $this->docUser = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->proUser = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
            'name' => 'Agent Bikram Lama',
        ]);

        $this->company = Company::factory()->create([
            'name' => 'Al-Marai Catering LLC',
        ]);

        $this->demand = Demand::factory()->create([
            'company_id' => $this->company->id,
            'demand_code' => 'DEM-2026-001',
            'lot_number' => 'LOT-78901',
            'total_quota' => 50,
            'status' => Demand::STATUS_ACTIVE,
        ]);

        $this->candidate = Candidate::factory()->create([
            'first_name' => 'Kiran',
            'middle_name' => null,
            'last_name' => 'Sharma',
            'passport_number' => 'PASSPORT1234',
            'demand_id' => $this->demand->id,
            'pro_id' => $this->proUser->id,
            'status' => Candidate::STATUS_DEPLOYED,
            'agreed_amount' => 120000.00,
        ]);
    }

    public function test_receptionist_sees_reception_operational_dashboard(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee("Today's Registrations");
        $response->assertSee('Intake &amp; Registration Desk', false);
    }

    public function test_pro_sees_pro_dashboard_with_sourcing_and_commission_metrics(): void
    {
        $response = $this->actingAs($this->proUser)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('My Sourced Candidates');
        $response->assertSee('PRO Portal &amp; Sourcing Desk', false);
    }

    public function test_documentation_officer_sees_processing_queue_dashboard(): void
    {
        $response = $this->actingAs($this->docUser)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Pending Doc Verification');
        $response->assertSee('Operations &amp; Deployment Desk', false);
    }

    public function test_accountant_sees_finance_dashboard(): void
    {
        $response = $this->actingAs($this->accountant)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Gross Collections');
        $response->assertSee('Accounts &amp; Financial Clearance', false);
    }

    public function test_head_and_superuser_see_executive_management_dashboard(): void
    {
        $response = $this->actingAs($this->headUser)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Executive Intelligence &amp; Operations Control', false);
        $response->assertSee('Total Pipeline');
        $response->assertSee('PRO Sourcing Leaderboard');

        $superResponse = $this->actingAs($this->superuser)->get(route('dashboard'));
        $superResponse->assertOk();
        $superResponse->assertSee('Executive Intelligence &amp; Operations Control', false);
    }

    public function test_unauthorized_roles_cannot_access_reports_hub(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('reports.index'));
        $response->assertForbidden();

        $proResponse = $this->actingAs($this->proUser)->get(route('reports.index'));
        $proResponse->assertForbidden();
    }

    public function test_authorized_users_can_access_reports_hub(): void
    {
        $response = $this->actingAs($this->headUser)->get(route('reports.index'));
        $response->assertOk();
        $response->assertSee('Executive Reports &amp; Analytics Hub', false);
        $response->assertSee('Candidate Lifecycle &amp; Deployment Report', false);
        $response->assertSee('Demand Quota Fulfillment Report', false);
        $response->assertSee('PRO Sourcing &amp; Performance Scorecard', false);
        $response->assertSee('Financial Audit &amp; Collections Report', false);
    }

    public function test_candidate_lifecycle_report_filters_and_renders(): void
    {
        $response = $this->actingAs($this->docUser)->get(route('reports.candidates', [
            'q' => 'Kiran',
            'status' => Candidate::STATUS_DEPLOYED,
        ]));

        $response->assertOk();
        $response->assertSee('Kiran Sharma');
        $response->assertSee('PASSPORT1234');
        $response->assertSee('LOT-78901');
    }

    public function test_candidate_lifecycle_report_csv_export(): void
    {
        $response = $this->actingAs($this->docUser)->get(route('reports.candidates.export-csv'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Candidate_Report_', $response->headers->get('content-disposition'));

        // Capture streamed content
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Candidate Code', $content);
        $this->assertStringContainsString('Full Name', $content);
        $this->assertStringContainsString('Passport Number', $content);
        $this->assertStringContainsString('Kiran Sharma', $content);
    }

    public function test_candidate_lifecycle_report_print_view(): void
    {
        $response = $this->actingAs($this->docUser)->get(route('reports.candidates.print'));

        $response->assertOk();
        $response->assertSee('CANDIDATE LIFECYCLE REPORT');
        $response->assertSee('INSPIRE OVERSEAS RECRUITMENT SERVICES');
        $response->assertSee('Kiran Sharma');
    }

    public function test_demand_realization_report_and_csv_export(): void
    {
        $response = $this->actingAs($this->headUser)->get(route('reports.demands', [
            'q' => 'LOT-78901',
            'status' => Demand::STATUS_ACTIVE,
        ]));

        $response->assertOk();
        $response->assertSee('LOT-78901');
        $response->assertSee('Al-Marai Catering LLC');

        // CSV export
        $csvResponse = $this->actingAs($this->headUser)->get(route('reports.demands.export-csv'));
        $csvResponse->assertOk();
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');

        ob_start();
        $csvResponse->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Lot Number', $content);
        $this->assertStringContainsString('LOT-78901', $content);

        // Print view
        $printResponse = $this->actingAs($this->headUser)->get(route('reports.demands.print'));
        $printResponse->assertOk();
        $printResponse->assertSee('DEMAND QUOTA REALIZATION REPORT');
    }

    public function test_pro_performance_report_and_csv_export(): void
    {
        // Add a commission for the pro
        ProCommission::create([
            'pro_id' => $this->proUser->id,
            'candidate_id' => $this->candidate->id,
            'amount' => 15000.00,
            'status' => ProCommission::STATUS_PAID,
            'paid_at' => now(),
            'notes' => 'Full commission cleared',
        ]);

        $response = $this->actingAs($this->headUser)->get(route('reports.pro-performance'));

        $response->assertOk();
        $response->assertSee('Agent Bikram Lama');
        $response->assertSee('15,000.00');

        // CSV export
        $csvResponse = $this->actingAs($this->headUser)->get(route('reports.pro-performance.export-csv'));
        $csvResponse->assertOk();
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');

        ob_start();
        $csvResponse->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('PRO Name', $content);
        $this->assertStringContainsString('Agent Bikram Lama', $content);

        // Print view
        $printResponse = $this->actingAs($this->headUser)->get(route('reports.pro-performance.print'));
        $printResponse->assertOk();
        $printResponse->assertSee('PRO PERFORMANCE AUDIT');
    }

    public function test_finance_report_and_csv_export(): void
    {
        CandidatePayment::create([
            'candidate_id' => $this->candidate->id,
            'amount' => 50000.00,
            'payment_method' => CandidatePayment::METHOD_CASH,
            'payment_type' => CandidatePayment::TYPE_SERVICE_CHARGE,
            'receipt_date' => now()->toDateString(),
            'received_by' => $this->accountant->id,
            'status' => CandidatePayment::STATUS_VALID,
            'remarks' => 'First installment',
        ]);

        $category = ExpenseCategory::factory()->create([
            'name' => 'Embassy Visa Fee',
            'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY,
        ]);

        Expense::create([
            'expense_category_id' => $category->id,
            'title' => 'Embassy Visa Processing Batch 1',
            'amount' => 12000.00,
            'expense_date' => now()->toDateString(),
            'payment_method' => Expense::METHOD_BANK_TRANSFER,
            'recorded_by' => $this->accountant->id,
            'approval_status' => Expense::STATUS_APPROVED,
        ]);

        $response = $this->actingAs($this->accountant)->get(route('reports.finance', [
            'date_from' => now()->startOfMonth()->toDateString(),
            'date_to' => now()->toDateString(),
        ]));

        $response->assertOk();
        $response->assertSee('50,000.00');
        $response->assertSee('12,000.00');
        $response->assertSee('Service Charge');

        // CSV export
        $csvResponse = $this->actingAs($this->accountant)->get(route('reports.finance.export-csv'));
        $csvResponse->assertOk();
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');

        ob_start();
        $csvResponse->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('FINANCIAL REVENUE', $content);
        $this->assertStringContainsString('50,000.00', $content);
        $this->assertStringContainsString('Embassy Visa Fee', $content);

        // Print view
        $printResponse = $this->actingAs($this->accountant)->get(route('reports.finance.print'));
        $printResponse->assertOk();
        $printResponse->assertSee('FINANCIAL AUDIT STATEMENT');
    }
}
