<?php

namespace App\Http\Requests;

use App\Models\CandidatePayment;
use Illuminate\Foundation\Http\FormRequest;

class StoreCandidatePaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole(['account', 'reception', 'head', 'superuser']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'candidate_id' => ['required', 'exists:candidates,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', array_keys(CandidatePayment::PAYMENT_METHODS))],
            'payment_type' => ['required', 'string', 'in:'.implode(',', array_keys(CandidatePayment::PAYMENT_TYPES))],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'receipt_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
