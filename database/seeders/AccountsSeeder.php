<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accountUser = User::where('email', 'account@erp.local')->first() ?? User::where('role', User::ROLE_ACCOUNT)->first();
        $headUser = User::where('email', 'head@erp.local')->first() ?? User::where('role', User::ROLE_HEAD)->first();
        $proUser = User::where('email', 'pro@erp.local')->first() ?? User::where('role', User::ROLE_PRO)->first();

        if (! $accountUser) {
            return;
        }

        $paymentCounter = 1;

        // 1. Update existing candidates with agreed amount & discount
        $candidates = Candidate::all();
        foreach ($candidates as $index => $candidate) {
            $agreedAmount = match ($index % 4) {
                0 => 80000.00,
                1 => 100000.00,
                2 => 125000.00,
                default => 150000.00,
            };

            $discountAmount = ($index % 3 === 0) ? 5000.00 : 0.00;

            $candidate->update([
                'agreed_amount' => $agreedAmount,
                'discount_amount' => $discountAmount,
            ]);

            // Seed 1 or 2 payments for each candidate
            if ($index % 2 === 0) {
                // Advance payment
                CandidatePayment::create([
                    'payment_number' => 'RCP-2026-'.str_pad((string) ($paymentCounter++), 4, '0', STR_PAD_LEFT),
                    'candidate_id' => $candidate->id,
                    'amount' => 25000.00,
                    'payment_method' => CandidatePayment::METHOD_CASH,
                    'payment_type' => CandidatePayment::TYPE_ADVANCE,
                    'reference_number' => 'CSH-REC-'.(100 + $index),
                    'receipt_date' => now()->subDays(15),
                    'received_by' => $accountUser->id,
                    'status' => CandidatePayment::STATUS_VALID,
                    'remarks' => 'Initial recruitment registration advance deposit',
                ]);

                // Partial service charge payment
                CandidatePayment::create([
                    'payment_number' => 'RCP-2026-'.str_pad((string) ($paymentCounter++), 4, '0', STR_PAD_LEFT),
                    'candidate_id' => $candidate->id,
                    'amount' => 35000.00,
                    'payment_method' => CandidatePayment::METHOD_BANK_TRANSFER,
                    'payment_type' => CandidatePayment::TYPE_SERVICE_CHARGE,
                    'reference_number' => 'NBL-TXN-'.(5000 + $index),
                    'receipt_date' => now()->subDays(5),
                    'received_by' => $accountUser->id,
                    'status' => CandidatePayment::STATUS_VALID,
                    'remarks' => 'Service charge instalment after medical clearance',
                ]);
            } elseif ($index % 3 === 0) {
                // One cancelled payment to test audit trail
                CandidatePayment::create([
                    'payment_number' => 'RCP-2026-'.str_pad((string) ($paymentCounter++), 4, '0', STR_PAD_LEFT),
                    'candidate_id' => $candidate->id,
                    'amount' => 15000.00,
                    'payment_method' => CandidatePayment::METHOD_CHEQUE,
                    'payment_type' => CandidatePayment::TYPE_ADVANCE,
                    'reference_number' => 'CHQ-897120',
                    'receipt_date' => now()->subDays(20),
                    'received_by' => $accountUser->id,
                    'status' => CandidatePayment::STATUS_CANCELLED,
                    'cancellation_reason' => 'Cheque signature mismatch notified by issuing bank',
                    'cancelled_by' => $headUser?->id,
                    'cancelled_at' => now()->subDays(18),
                    'remarks' => 'Voided cheque voucher',
                ]);
            }
        }

        // 2. Ensure Expense Categories exist
        $categories = [
            ['name' => 'Medical Screening Cost', 'code' => 'EXP-MED', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE],
            ['name' => 'Embassy Visa Processing & Attestation', 'code' => 'EXP-VISA', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE],
            ['name' => 'Air Ticket Fare', 'code' => 'EXP-TICKET', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE],
            ['name' => 'Office Rent & Overhead', 'code' => 'EXP-RENT', 'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY],
            ['name' => 'Newspaper & Digital Advertisement', 'code' => 'EXP-ADV', 'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY],
            ['name' => 'Agent / PRO Commission', 'code' => 'EXP-PRO-COMMISSION', 'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['code']] = ExpenseCategory::updateOrCreate(
                ['code' => $cat['code']],
                ['name' => $cat['name'], 'applicable_to' => $cat['applicable_to'], 'status' => 'active']
            );
        }

        $sampleCandidate = $candidates->first();
        $sampleDemand = Demand::first();
        $expenseCounter = 1;

        // 3. Seed sample expenses
        // Approved Agency Expense
        Expense::create([
            'expense_number' => 'EXP-2026-'.str_pad((string) ($expenseCounter++), 4, '0', STR_PAD_LEFT),
            'expense_category_id' => $categoryModels['EXP-RENT']->id,
            'title' => 'Commercial Office Space Monthly Rent (Battisputali Complex)',
            'amount' => 75000.00,
            'expense_date' => now()->subDays(10),
            'payee_name' => 'Kathmandu Plaza Properties Ltd.',
            'payment_method' => Expense::METHOD_BANK_TRANSFER,
            'reference_no' => 'INV-2026-081',
            'approval_status' => Expense::STATUS_APPROVED,
            'recorded_by' => $accountUser->id,
            'approved_by' => $headUser?->id,
            'approved_at' => now()->subDays(9),
            'notes' => 'Corporate office rent for the current month',
        ]);

        // Approved Candidate Direct Expense
        if ($sampleCandidate) {
            Expense::create([
                'expense_number' => 'EXP-2026-'.str_pad((string) ($expenseCounter++), 4, '0', STR_PAD_LEFT),
                'expense_category_id' => $categoryModels['EXP-MED']->id,
                'candidate_id' => $sampleCandidate->id,
                'demand_id' => $sampleCandidate->demand_id,
                'title' => 'GAMCA Medical Examination Fee (Candidate '.$sampleCandidate->candidate_code.')',
                'amount' => 8500.00,
                'expense_date' => now()->subDays(8),
                'payee_name' => 'MediCare Diagnostic Center',
                'payment_method' => Expense::METHOD_CASH,
                'reference_no' => 'MED-REC-8910',
                'approval_status' => Expense::STATUS_APPROVED,
                'recorded_by' => $accountUser->id,
                'approved_by' => $headUser?->id,
                'approved_at' => now()->subDays(7),
                'notes' => 'Direct medical screening charged on behalf of candidate',
            ]);
        }

        // Pending Expense awaiting review
        Expense::create([
            'expense_number' => 'EXP-2026-'.str_pad((string) ($expenseCounter++), 4, '0', STR_PAD_LEFT),
            'expense_category_id' => $categoryModels['EXP-ADV']->id,
            'demand_id' => $sampleDemand?->id,
            'title' => 'Daily Kantipur Newspaper Demand Notice Publication',
            'amount' => 28000.00,
            'expense_date' => now()->subDays(2),
            'payee_name' => 'Kantipur Media Publications',
            'payment_method' => Expense::METHOD_CHEQUE,
            'reference_no' => 'KNT-ADV-4412',
            'approval_status' => Expense::STATUS_PENDING,
            'recorded_by' => $accountUser->id,
            'notes' => 'Pre-approval requisition for national newspaper quota vacancy advertisement',
        ]);

        // Rejected Expense
        Expense::create([
            'expense_number' => 'EXP-2026-'.str_pad((string) ($expenseCounter++), 4, '0', STR_PAD_LEFT),
            'expense_category_id' => $categoryModels['EXP-RENT']->id,
            'title' => 'Executive Office Lounge Furniture Refurbishment',
            'amount' => 45000.00,
            'expense_date' => now()->subDays(12),
            'payee_name' => 'Durbar Furniture Works',
            'payment_method' => Expense::METHOD_CASH,
            'reference_no' => 'DF-901',
            'approval_status' => Expense::STATUS_REJECTED,
            'recorded_by' => $accountUser->id,
            'approved_by' => $headUser?->id,
            'approved_at' => now()->subDays(11),
            'rejection_reason' => 'Expenditure not budgeted in current fiscal quarter. Quotation required.',
            'notes' => 'Rejected furniture upgrade requisition',
        ]);

        // 4. Seed PRO Commissions
        if ($proUser && $candidates->count() > 1) {
            $cand1 = $candidates[0];
            $cand2 = $candidates[1];
            $commissionCounter = 1;

            // Paid commission
            $paidCommissionExpense = Expense::create([
                'expense_number' => 'EXP-2026-'.str_pad((string) ($expenseCounter++), 4, '0', STR_PAD_LEFT),
                'expense_category_id' => $categoryModels['EXP-PRO-COMMISSION']->id,
                'candidate_id' => $cand1->id,
                'title' => 'PRO Commission Payout - '.$proUser->name.' ('.$cand1->full_name.')',
                'amount' => 12000.00,
                'expense_date' => now()->subDays(4),
                'payee_name' => $proUser->name,
                'payment_method' => Expense::METHOD_BANK_TRANSFER,
                'reference_no' => 'COM-DISBURSE-01',
                'approval_status' => Expense::STATUS_APPROVED,
                'recorded_by' => $accountUser->id,
                'approved_by' => $headUser?->id,
                'approved_at' => now()->subDays(4),
                'notes' => 'Referral commission payout for candidate '.$cand1->candidate_code,
            ]);

            ProCommission::create([
                'commission_number' => 'COM-2026-'.str_pad((string) ($commissionCounter++), 4, '0', STR_PAD_LEFT),
                'pro_id' => $proUser->id,
                'candidate_id' => $cand1->id,
                'amount' => 12000.00,
                'status' => ProCommission::STATUS_PAID,
                'approved_by' => $headUser?->id,
                'approved_at' => now()->subDays(5),
                'paid_by' => $accountUser->id,
                'paid_at' => now()->subDays(4),
                'expense_id' => $paidCommissionExpense->id,
                'remarks' => 'Candidate visa endorsed and departure scheduled',
            ]);

            // Approved (Awaiting payout) commission
            ProCommission::create([
                'commission_number' => 'COM-2026-'.str_pad((string) ($commissionCounter++), 4, '0', STR_PAD_LEFT),
                'pro_id' => $proUser->id,
                'candidate_id' => $cand2->id,
                'amount' => 10000.00,
                'status' => ProCommission::STATUS_APPROVED,
                'approved_by' => $headUser?->id,
                'approved_at' => now()->subDays(1),
                'remarks' => 'Candidate selected in trade interview',
            ]);

            // Pending commission
            if ($candidates->count() > 2) {
                ProCommission::create([
                    'commission_number' => 'COM-2026-'.str_pad((string) ($commissionCounter++), 4, '0', STR_PAD_LEFT),
                    'pro_id' => $proUser->id,
                    'candidate_id' => $candidates[2]->id,
                    'amount' => 8000.00,
                    'status' => ProCommission::STATUS_PENDING,
                    'remarks' => 'Referral entry awaiting medical clearance',
                ]);
            }
        }
    }
}
