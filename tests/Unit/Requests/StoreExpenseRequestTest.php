<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreExpenseRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_expense_category_amount_and_payment_method(): void
    {
        $category = ExpenseCategory::factory()->create();
        $request = new StoreExpenseRequest;

        $invalid = Validator::make([
            'expense_category_id' => 99999,
            'title' => '',
            'amount' => -10,
            'expense_date' => 'invalid-date',
            'payment_method' => 'wire',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('expense_category_id', $invalid->errors()->toArray());
        $this->assertArrayHasKey('title', $invalid->errors()->toArray());
        $this->assertArrayHasKey('amount', $invalid->errors()->toArray());

        $valid = Validator::make([
            'expense_category_id' => $category->id,
            'title' => 'Visa Stamping Courier',
            'amount' => 1500,
            'expense_date' => '2026-06-15',
            'payment_method' => Expense::METHOD_CASH,
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
