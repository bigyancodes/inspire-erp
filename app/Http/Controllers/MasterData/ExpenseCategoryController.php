<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreExpenseCategoryRequest;
use App\Http\Requests\MasterData\UpdateExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function store(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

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

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $validated = $request->validated();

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
