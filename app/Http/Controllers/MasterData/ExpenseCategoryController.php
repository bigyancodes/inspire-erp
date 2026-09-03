<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = ExpenseCategory::query()->latest();

        if ($request->filled('applicable_to')) {
            $query->where('applicable_to', $request->applicable_to);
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

        $expenseCategories = $query->paginate(15)->withQueryString();
        $applicableOptions = ExpenseCategory::APPLICABLE_OPTIONS;

        return view('master-data.expense-categories.index', compact('expenseCategories', 'applicableOptions'));
    }

    public function create(): View
    {
        $applicableOptions = ExpenseCategory::APPLICABLE_OPTIONS;

        return view('master-data.expense-categories.create', compact('applicableOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:expense_categories,code'],
            'applicable_to' => ['required', 'string', Rule::in(array_keys(ExpenseCategory::APPLICABLE_OPTIONS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtolower(str_replace(' ', '_', $validated['code']));

        ExpenseCategory::create($validated);

        return redirect()->route('superuser.expense-categories.index')
            ->with('success', "Expense category '{$validated['name']}' created successfully.");
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        $applicableOptions = ExpenseCategory::APPLICABLE_OPTIONS;

        return view('master-data.expense-categories.edit', compact('expenseCategory', 'applicableOptions'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('expense_categories')->ignore($expenseCategory->id)],
            'applicable_to' => ['required', 'string', Rule::in(array_keys(ExpenseCategory::APPLICABLE_OPTIONS))],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtolower(str_replace(' ', '_', $validated['code']));

        $expenseCategory->update($validated);

        return redirect()->route('superuser.expense-categories.index')
            ->with('success', "Expense category '{$expenseCategory->name}' updated successfully.");
    }

    public function toggleStatus(ExpenseCategory $expenseCategory): RedirectResponse
    {
        $newStatus = $expenseCategory->status === 'active' ? 'inactive' : 'active';
        $expenseCategory->update(['status' => $newStatus]);

        return back()->with('success', "Expense category '{$expenseCategory->name}' is now {$newStatus}.");
    }
}
