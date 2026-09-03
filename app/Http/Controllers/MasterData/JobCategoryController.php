<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = JobCategory::query()->latest();

        if ($request->filled('skill_level')) {
            $query->where('skill_level', $request->skill_level);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $jobs = $query->paginate(15)->withQueryString();
        $skillLevels = JobCategory::SKILL_LEVELS;

        return view('master-data.jobs.index', compact('jobs', 'skillLevels'));
    }

    public function create(): View
    {
        $skillLevels = JobCategory::SKILL_LEVELS;

        return view('master-data.jobs.create', compact('skillLevels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:job_categories,code'],
            'skill_level' => ['required', 'string', Rule::in(array_keys(JobCategory::SKILL_LEVELS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        JobCategory::create($validated);

        return redirect()->route('superuser.jobs.index')
            ->with('success', "Job trade '{$validated['name']}' created successfully.");
    }

    public function edit(JobCategory $job): View
    {
        $skillLevels = JobCategory::SKILL_LEVELS;

        return view('master-data.jobs.edit', compact('job', 'skillLevels'));
    }

    public function update(Request $request, JobCategory $job): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', Rule::unique('job_categories')->ignore($job->id)],
            'skill_level' => ['required', 'string', Rule::in(array_keys(JobCategory::SKILL_LEVELS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $job->update($validated);

        return redirect()->route('superuser.jobs.index')
            ->with('success', "Job trade '{$job->name}' updated successfully.");
    }

    public function toggleStatus(JobCategory $job): RedirectResponse
    {
        $newStatus = $job->status === 'active' ? 'inactive' : 'active';
        $job->update(['status' => $newStatus]);

        return back()->with('success', "Job trade '{$job->name}' is now {$newStatus}.");
    }
}
