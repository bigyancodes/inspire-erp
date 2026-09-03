<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DocumentTypeController extends Controller
{
    public function index(Request $request): View
    {
        $query = DocumentType::query()->latest();

        if ($request->filled('is_required')) {
            $query->where('is_required', $request->boolean('is_required'));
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

        $documentTypes = $query->paginate(15)->withQueryString();

        return view('master-data.document-types.index', compact('documentTypes'));
    }

    public function create(): View
    {
        return view('master-data.document-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:document_types,code'],
            'is_required' => ['nullable', 'boolean'],
            'has_expiry' => ['nullable', 'boolean'],
            'max_file_size_mb' => ['required', 'integer', 'min:1', 'max:50'],
            'allowed_extensions' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtolower(str_replace(' ', '_', $validated['code']));
        $validated['is_required'] = $request->boolean('is_required');
        $validated['has_expiry'] = $request->boolean('has_expiry');

        DocumentType::create($validated);

        return redirect()->route('superuser.document-types.index')
            ->with('success', "Document requirement '{$validated['name']}' created successfully.");
    }

    public function edit(DocumentType $documentType): View
    {
        return view('master-data.document-types.edit', compact('documentType'));
    }

    public function update(Request $request, DocumentType $documentType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('document_types')->ignore($documentType->id)],
            'is_required' => ['nullable', 'boolean'],
            'has_expiry' => ['nullable', 'boolean'],
            'max_file_size_mb' => ['required', 'integer', 'min:1', 'max:50'],
            'allowed_extensions' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['code'] = strtolower(str_replace(' ', '_', $validated['code']));
        $validated['is_required'] = $request->boolean('is_required');
        $validated['has_expiry'] = $request->boolean('has_expiry');

        $documentType->update($validated);

        return redirect()->route('superuser.document-types.index')
            ->with('success', "Document type '{$documentType->name}' updated successfully.");
    }

    public function toggleStatus(DocumentType $documentType): RedirectResponse
    {
        $newStatus = $documentType->status === 'active' ? 'inactive' : 'active';
        $documentType->update(['status' => $newStatus]);

        return back()->with('success', "Document type '{$documentType->name}' is now {$newStatus}.");
    }
}
