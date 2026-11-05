<?php

namespace App\Http\Requests\MasterData;

use App\Models\ExpenseCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:expense_categories,code'],
            'applicable_to' => ['required', 'string', Rule::in(array_keys(ExpenseCategory::APPLICABLE_OPTIONS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }
}
