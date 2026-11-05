<?php

namespace App\Http\Requests\MasterData;

use App\Models\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDocumentTypeRequest extends FormRequest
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
        /** @var DocumentType|int|null $documentType */
        $documentType = $this->route('document_type') ?? $this->route('documentType');
        $docTypeId = $documentType instanceof DocumentType ? $documentType->id : $documentType;

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('document_types')->ignore($docTypeId)],
            'is_required' => ['nullable', 'boolean'],
            'has_expiry' => ['nullable', 'boolean'],
            'max_file_size_mb' => ['required', 'integer', 'min:1', 'max:50'],
            'allowed_extensions' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }
}
