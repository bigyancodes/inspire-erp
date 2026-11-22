<?php

namespace Tests\Unit;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\CandidatePayment;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\DocumentType;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\JobCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryStatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_and_domain_factory_states_produce_expected_attributes(): void
    {
        $head = User::factory()->head()->create();
        $pro = User::factory()->pro()->create();
        $inactiveUser = User::factory()->reception()->inactive()->create();

        $this->assertTrue($head->isHead());
        $this->assertTrue($pro->isPro());
        $this->assertFalse($inactiveUser->isActive());

        $country = Country::factory()->create();
        $company = Company::factory()->forCountry($country)->create();
        $demand = Demand::factory()->forCompany($company)->expiringSoon(10)->create();

        $this->assertSame($country->id, $company->country_id);
        $this->assertSame($company->id, $demand->company_id);
        $this->assertTrue($demand->isActive());

        $candidate = Candidate::factory()->rejected()->passportExpiringSoon(2)->create();
        $this->assertSame(Candidate::STATUS_REJECTED, $candidate->status);

        $doc = CandidateDocument::factory()->pdf()->expired()->create();
        $this->assertTrue($doc->is_pdf);
        $this->assertTrue($doc->is_expired);

        $payment = CandidatePayment::factory()->forCandidate($candidate)->cash()->create();
        $this->assertSame(CandidatePayment::METHOD_CASH, $payment->payment_method);

        $expense = Expense::factory()->agencyOverhead()->cash()->create();
        $this->assertNull($expense->candidate_id);

        $commission = ProCommission::factory()->forPro($pro)->rejected()->create();
        $this->assertTrue($commission->isRejected());

        $skilledJob = JobCategory::factory()->skilled()->create();
        $this->assertSame(JobCategory::SKILL_SKILLED, $skilledJob->skill_level);

        $docType = DocumentType::factory()->withoutExpiry()->create();
        $this->assertFalse($docType->has_expiry);

        $expCat = ExpenseCategory::factory()->forAgency()->create();
        $this->assertSame(ExpenseCategory::APPLICABLE_AGENCY, $expCat->applicable_to);
    }
}
