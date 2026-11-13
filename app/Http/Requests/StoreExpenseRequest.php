<?php

namespace App\Http\Requests;

use App\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole(['account', 'head', 'superuser']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'candidate_id' => ['nullable', 'exists:candidates,id'],
            'demand_id' => ['nullable', 'exists:demands,id'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payee_name' => ['nullable', 'string', 'max:150'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', array_keys(Expense::PAYMENT_METHODS))],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'bill_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
