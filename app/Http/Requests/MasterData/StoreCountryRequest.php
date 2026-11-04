<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class StoreCountryRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:countries,name'],
            'iso_code' => ['required', 'string', 'min:2', 'max:3', 'unique:countries,iso_code'],
            'dial_code' => ['nullable', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:5'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'This destination country is already registered.',
            'iso_code.unique' => 'This ISO country code is already in use.',
        ];
    }
}
