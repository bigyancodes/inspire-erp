<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountsTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $accountant;

    protected User $receptionist;

    protected User $proUser1;

    protected User $proUser2;

    protected User $docUser;

    protected Candidate $candidate;

    protected ExpenseCategory $candidateExpCategory;

    protected ExpenseCategory $agencyExpCategory;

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

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->proUser1 = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
            'name' => 'Field Agent Ramesh',
        ]);

        $this->proUser2 = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
            'name' => 'Field Agent Suresh',
        ]);

        $this->docUser = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $this->candidate = Candidate::factory()->create([
            'pro_id' => $this->proUser1->id,
            'agreed_amount' => 100000.00,
            'discount_amount' => 10000.00,
            'status' => Candidate::STATUS_SELECTED,
        ]);

        $this->candidateExpCategory = ExpenseCategory::factory()->create([
            'name' => 'GAMCA Medical Examination',
            'code' => 'EXP-MED',
            'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE,
            'status' => 'active',
        ]);

        $this->agencyExpCategory = ExpenseCategory::factory()->create([
            'name' => 'Office Rent & Overhead',
            'code' => 'EXP-RENT',
            'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY,
            'status' => 'active',
        ]);
    }

    public function test_accounts_dashboard_accessible_only_by_account_head_superuser(): void
    {
        // Accountant can access
        $this->actingAs($this->accountant)
            ->get(route('accounts.index'))
            ->assertOk()
            ->assertSee('Finance & Accounts Overview');

        // Head can access
        $this->actingAs($this->headUser)
            ->get(route('accounts.index'))
            ->assertOk();

        // Superuser can access
        $this->actingAs($this->superuser)
            ->get(route('accounts.index'))
            ->assertOk();

        // Documentation cannot access (403)
        $this->actingAs($this->docUser)
            ->get(route('accounts.index'))
            ->assertForbidden();

        // PRO cannot access (403)
        $this->actingAs($this->proUser1)
            ->get(route('accounts.index'))
            ->assertForbidden();
    }

    public function test_candidate_payment_can_be_issued_and_generates_serialized_receipt(): void
    {
        $response = $this->actingAs($this->accountant)
            ->post(route('accounts.payments.store'), [
                'candidate_id' => $this->candidate->id,
                'amount' => 35000.00,
                'payment_method' => CandidatePayment::METHOD_BANK_TRANSFER,
                'payment_type' => CandidatePayment::TYPE_ADVANCE,
                'reference_number' => 'NBL-TXN-9021',
                'receipt_date' => now()->format('Y-m-d'),
                'remarks' => 'Advance deposit for medical and processing',
            ]);

        $payment = CandidatePayment::latest()->first();

        $this->assertNotNull($payment);
        $this->assertStringStartsWith('RCP-'.date('Y').'-', $payment->payment_number);
        $this->assertEquals(35000.00, (float) $payment->amount);
        $this->assertEquals($this->candidate->id, $payment->candidate_id);
        $this->assertEquals($this->accountant->id, $payment->received_by);
        $this->assertEquals(CandidatePayment::STATUS_VALID, $payment->status);

        $response->assertRedirect(route('accounts.payments.receipt', $payment));
        $response->assertSessionHas('success');
    }

    public function test_receptionist_can_issue_candidate_payment_receipt(): void
    {
        $response = $this->actingAs($this->receptionist)
            ->post(route('accounts.payments.store'), [
                'candidate_id' => $this->candidate->id,
                'amount' => 15000.00,
                'payment_method' => CandidatePayment::METHOD_CASH,
                'payment_type' => CandidatePayment::TYPE_ADVANCE,
                'receipt_date' => now()->format('Y-m-d'),
                'remarks' => 'Front desk initial registration token deposit',
            ]);

        $payment = CandidatePayment::latest()->first();
        $this->assertNotNull($payment);
        $this->assertEquals($this->receptionist->id, $payment->received_by);
        $response->assertRedirect(route('accounts.payments.receipt', $payment));
    }

    public function test_payment_receipt_view_displays_voucher_details(): void
    {
        $payment = CandidatePayment::factory()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 50000.00,
            'received_by' => $this->accountant->id,
        ]);

        $response = $this->actingAs($this->accountant)
            ->get(route('accounts.payments.receipt', $payment));

        $response->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee($this->candidate->full_name)
            ->assertSee('50,000.00');
    }

    public function test_payment_receipt_can_be_cancelled_with_mandatory_reason(): void
    {
        $payment = CandidatePayment::factory()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 20000.00,
            'status' => CandidatePayment::STATUS_VALID,
            'received_by' => $this->accountant->id,
        ]);

        // Validation fails if reason is empty
        $this->actingAs($this->accountant)
            ->post(route('accounts.payments.cancel', $payment), [])
            ->assertSessionHasErrors('cancellation_reason');

        // Cancel with valid reason
        $response = $this->actingAs($this->accountant)
            ->post(route('accounts.payments.cancel', $payment), [
                'cancellation_reason' => 'Duplicate bank transaction entry recorded mistakenly.',
            ]);

        $response->assertRedirect();
        $payment->refresh();

        $this->assertTrue($payment->isCancelled());
        $this->assertEquals($this->accountant->id, $payment->cancelled_by);
        $this->assertNotNull($payment->cancelled_at);
        $this->assertEquals('Duplicate bank transaction entry recorded mistakenly.', $payment->cancellation_reason);
    }

    public function test_candidate_ledger_statement_and_running_balance_math(): void
    {
        // Candidate agreed: 100,000, discount: 10,000 => net payable: 90,000
        $this->assertEquals(90000.00, $this->candidate->netPayable());
        $this->assertEquals(0.00, $this->candidate->totalPaid());
        $this->assertEquals(90000.00, $this->candidate->balanceDue());

        // Add 1st payment: 30,000
        CandidatePayment::factory()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 30000.00,
            'status' => CandidatePayment::STATUS_VALID,
            'receipt_date' => now()->subDays(5),
        ]);

        // Add 2nd payment: 20,000
        CandidatePayment::factory()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 20000.00,
            'status' => CandidatePayment::STATUS_VALID,
            'receipt_date' => now()->subDays(2),
        ]);

        // Add 1 cancelled payment (should not count towards totalPaid)
        CandidatePayment::factory()->cancelled()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 15000.00,
        ]);

        // Add 1 approved direct candidate expense (informational agency cost)
        Expense::factory()->approved()->create([
            'candidate_id' => $this->candidate->id,
            'amount' => 7500.00,
        ]);

        $this->assertEquals(50000.00, $this->candidate->totalPaid());
        $this->assertEquals(40000.00, $this->candidate->balanceDue());
        $this->assertEquals(7500.00, $this->candidate->candidateExpensesTotal());

        $summary = $this->candidate->getFinancialSummary();
        $this->assertEquals(100000.00, $summary['agreed_amount']);
        $this->assertEquals(10000.00, $summary['discount_amount']);
        $this->assertEquals(90000.00, $summary['net_payable']);
        $this->assertEquals(50000.00, $summary['total_paid']);
        $this->assertEquals(40000.00, $summary['balance_due']);
        $this->assertEquals(56, $summary['payment_progress']); // round(50000/90000 * 100) = 56%

        // Check ledger transactions collection
        $ledger = $this->candidate->getLedgerTransactions();
        $this->assertNotEmpty($ledger);

        // Check ledger view
        $this->actingAs($this->accountant)
            ->get(route('candidates.ledger.show', $this->candidate))
            ->assertOk()
            ->assertSee('Statement of Account')
            ->assertSee('90,000.00')
            ->assertSee('50,000.00')
            ->assertSee('40,000.00');

        // Check printable statement view
        $this->actingAs($this->accountant)
            ->get(route('candidates.ledger.print', $this->candidate))
            ->assertOk()
            ->assertSee('STATEMENT OF ACCOUNT')
            ->assertSee($this->candidate->passport_number);
    }

    public function test_candidate_billing_agreement_can_be_updated(): void
    {
        $response = $this->actingAs($this->accountant)
            ->put(route('candidates.ledger.update-fee', $this->candidate), [
                'agreed_amount' => 140000.00,
                'discount_amount' => 15000.00,
            ]);

        $response->assertRedirect();
        $this->candidate->refresh();

        $this->assertEquals(140000.00, (float) $this->candidate->agreed_amount);
        $this->assertEquals(15000.00, (float) $this->candidate->discount_amount);
        $this->assertEquals(125000.00, $this->candidate->netPayable());
    }

    public function test_discount_cannot_exceed_agreed_fee(): void
    {
        $response = $this->actingAs($this->accountant)
            ->put(route('candidates.ledger.update-fee', $this->candidate), [
                'agreed_amount' => 50000.00,
                'discount_amount' => 60000.00,
            ]);

        $response->assertSessionHasErrors('discount_amount');
    }

    public function test_expense_logging_with_bill_attachment(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('hotel_bill.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->accountant)
            ->post(route('accounts.expenses.store'), [
                'expense_category_id' => $this->candidateExpCategory->id,
                'candidate_id' => $this->candidate->id,
                'title' => 'GAMCA Health Screening Lab Test',
                'amount' => 8500.00,
                'expense_date' => now()->format('Y-m-d'),
                'payee_name' => 'MediCare Diagnostic Center',
                'payment_method' => Expense::METHOD_CASH,
                'reference_no' => 'LAB-99120',
                'bill_attachment' => $file,
                'notes' => 'Mandatory medical screening for GCC visa endorsement',
            ]);

        $expense = Expense::latest()->first();
        $this->assertNotNull($expense);
        $this->assertStringStartsWith('EXP-'.date('Y').'-', $expense->expense_number);
        $this->assertEquals(8500.00, (float) $expense->amount);
        $this->assertEquals(Expense::STATUS_PENDING, $expense->approval_status);
        $this->assertEquals($this->accountant->id, $expense->recorded_by);
        $this->assertNotNull($expense->bill_attachment);

        Storage::disk('public')->assertExists($expense->bill_attachment);

        $response->assertRedirect(route('accounts.expenses.show', $expense));
    }

    public function test_expense_approval_and_rejection_workflow_by_management(): void
    {
        $expense = Expense::factory()->create([
            'expense_category_id' => $this->agencyExpCategory->id,
            'amount' => 45000.00,
            'approval_status' => Expense::STATUS_PENDING,
            'recorded_by' => $this->accountant->id,
        ]);

        // Normal staff cannot approve
        $this->actingAs($this->accountant)
            ->post(route('accounts.expenses.approve', $expense))
            ->assertForbidden();

        // Head can approve
        $this->actingAs($this->headUser)
            ->post(route('accounts.expenses.approve', $expense))
            ->assertRedirect();

        $expense->refresh();
        $this->assertTrue($expense->isApproved());
        $this->assertEquals($this->headUser->id, $expense->approved_by);
        $this->assertNotNull($expense->approved_at);

        // Test Rejection on another expense
        $expense2 = Expense::factory()->create([
            'expense_category_id' => $this->agencyExpCategory->id,
            'amount' => 90000.00,
            'approval_status' => Expense::STATUS_PENDING,
            'recorded_by' => $this->accountant->id,
        ]);

        $this->actingAs($this->headUser)
            ->post(route('accounts.expenses.reject', $expense2), [
                'rejection_reason' => 'Unauthorized executive expenditure exceeding budget threshold.',
            ])
            ->assertRedirect();

        $expense2->refresh();
        $this->assertTrue($expense2->isRejected());
        $this->assertEquals('Unauthorized executive expenditure exceeding budget threshold.', $expense2->rejection_reason);
    }

    public function test_pro_commission_creation_and_approval(): void
    {
        $response = $this->actingAs($this->accountant)
            ->post(route('accounts.commissions.store'), [
                'pro_id' => $this->proUser1->id,
                'candidate_id' => $this->candidate->id,
                'amount' => 12000.00,
                'remarks' => 'Referral commission upon successful trade interview',
            ]);

        $commission = ProCommission::latest()->first();
        $this->assertNotNull($commission);
        $this->assertStringStartsWith('COM-'.date('Y').'-', $commission->commission_number);
        $this->assertEquals(12000.00, (float) $commission->amount);
        $this->assertEquals(ProCommission::STATUS_PENDING, $commission->status);

        $response->assertRedirect(route('accounts.commissions.index'));

        // Head approves commission
        $this->actingAs($this->headUser)
            ->post(route('accounts.commissions.approve', $commission))
            ->assertRedirect();

        $commission->refresh();
        $this->assertTrue($commission->isApproved());
        $this->assertEquals($this->headUser->id, $commission->approved_by);
    }

    public function test_pro_commission_payout_creates_official_agency_expense(): void
    {
        $commission = ProCommission::factory()->approved()->create([
            'pro_id' => $this->proUser1->id,
            'candidate_id' => $this->candidate->id,
            'amount' => 15000.00,
        ]);

        $response = $this->actingAs($this->accountant)
            ->post(route('accounts.commissions.pay', $commission));

        $response->assertRedirect();
        $commission->refresh();

        $this->assertTrue($commission->isPaid());
        $this->assertEquals($this->accountant->id, $commission->paid_by);
        $this->assertNotNull($commission->paid_at);
        $this->assertNotNull($commission->expense_id);

        // Verify that agency expense was automatically logged and approved
        $expense = Expense::find($commission->expense_id);
        $this->assertNotNull($expense);
        $this->assertEquals(15000.00, (float) $expense->amount);
        $this->assertEquals(Expense::STATUS_APPROVED, $expense->approval_status);
        $this->assertEquals($this->proUser1->name, $expense->payee_name);
    }

    public function test_pro_role_isolation_strictly_enforced(): void
    {
        // Commission for PRO 1
        $comm1 = ProCommission::factory()->create([
            'pro_id' => $this->proUser1->id,
            'candidate_id' => $this->candidate->id,
            'amount' => 10000.00,
        ]);

        // Candidate & Commission for PRO 2
        $cand2 = Candidate::factory()->create(['pro_id' => $this->proUser2->id]);
        $comm2 = ProCommission::factory()->create([
            'pro_id' => $this->proUser2->id,
            'candidate_id' => $cand2->id,
            'amount' => 20000.00,
        ]);

        // PRO 1 views commissions: sees comm1, does NOT see comm2
        $response1 = $this->actingAs($this->proUser1)
            ->get(route('accounts.commissions.index'));

        $response1->assertOk()
            ->assertSee($comm1->commission_number)
            ->assertDontSee($comm2->commission_number);

        // PRO 2 views commissions: sees comm2, does NOT see comm1
        $response2 = $this->actingAs($this->proUser2)
            ->get(route('accounts.commissions.index'));

        $response2->assertOk()
            ->assertSee($comm2->commission_number)
            ->assertDontSee($comm1->commission_number);

        // Accountant views commissions: sees BOTH comm1 and comm2
        $responseAccountant = $this->actingAs($this->accountant)
            ->get(route('accounts.commissions.index'));

        $responseAccountant->assertOk()
            ->assertSee($comm1->commission_number)
            ->assertSee($comm2->commission_number);
    }
}
