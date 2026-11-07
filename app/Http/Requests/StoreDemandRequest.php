<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole(['superuser', 'head', 'pro']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'country_id' => ['required', 'exists:countries,id'],
            'demand_code' => ['nullable', 'string', 'max:50', 'unique:demands,demand_code'],
            'lot_number' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'approval_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,completed,expired,cancelled'],
            'terms_and_conditions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'jobs' => ['required', 'array', 'min:1'],
            'jobs.*.job_category_id' => ['required', 'exists:job_categories,id'],
            'jobs.*.job_title' => ['required', 'string', 'max:255'],
            'jobs.*.quota' => ['required', 'integer', 'min:1'],
            'jobs.*.gender' => ['nullable', 'string', 'in:any,male,female'],
            'jobs.*.male_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.female_quota' => ['nullable', 'integer', 'min:0'],
            'jobs.*.basic_salary' => ['required', 'numeric', 'min:0'],
            'jobs.*.food_allowance' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.food_provided' => ['nullable', 'boolean'],
            'jobs.*.food_allowance_amount' => ['nullable', 'numeric', 'min:0'],
            'jobs.*.accommodation' => ['nullable', 'string', 'in:provided,allowance,self'],
            'jobs.*.accommodation_provided' => ['nullable', 'boolean'],
            'jobs.*.transportation' => ['nullable', 'string', 'in:provided,not_provided'],
            'jobs.*.transport_provided' => ['nullable', 'boolean'],
            'jobs.*.overtime' => ['nullable', 'string', 'in:as_per_law,fixed,none'],
            'jobs.*.contract_years' => ['nullable', 'integer', 'min:1', 'max:10'],
            'jobs.*.working_hours_per_day' => ['nullable', 'integer', 'min:1', 'max:24'],
            'jobs.*.working_days_per_week' => ['nullable', 'integer', 'min:1', 'max:7'],
            'jobs.*.notes' => ['nullable', 'string'],
        ];
    }
}
