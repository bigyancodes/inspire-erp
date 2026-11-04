<?php

namespace App\Http\Requests\MasterData;

use App\Models\JobCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobCategoryRequest extends FormRequest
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
        /** @var JobCategory|int|null $job */
        $job = $this->route('job');
        $jobId = $job instanceof JobCategory ? $job->id : $job;

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', Rule::unique('job_categories')->ignore($jobId)],
            'skill_level' => ['required', 'string', Rule::in(array_keys(JobCategory::SKILL_LEVELS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }
}
