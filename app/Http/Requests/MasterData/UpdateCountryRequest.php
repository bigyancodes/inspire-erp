<?php

namespace App\Http\Requests\MasterData;

use App\Models\Country;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCountryRequest extends FormRequest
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
        /** @var Country|int|null $country */
        $country = $this->route('country');
        $countryId = $country instanceof Country ? $country->id : $country;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('countries')->ignore($countryId)],
            'iso_code' => ['required', 'string', 'min:2', 'max:3', Rule::unique('countries')->ignore($countryId)],
            'dial_code' => ['nullable', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:5'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }
}
