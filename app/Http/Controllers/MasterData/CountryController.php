<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Country::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('iso_code', 'like', "%{$search}%")
                    ->orWhere('dial_code', 'like', "%{$search}%")
                    ->orWhere('currency_code', 'like', "%{$search}%");
            });
        }

        $countries = $query->paginate(15)->withQueryString();

        return view('master-data.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('master-data.countries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:countries,name'],
            'iso_code' => ['required', 'string', 'min:2', 'max:3', 'unique:countries,iso_code'],
            'dial_code' => ['nullable', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:5'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);
        $validated['currency_code'] = strtoupper($validated['currency_code']);

        Country::create($validated);

        return redirect()->route('superuser.countries.index')
            ->with('success', "Destination country '{$validated['name']}' added successfully.");
    }

    public function edit(Country $country): View
    {
        return view('master-data.countries.edit', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('countries')->ignore($country->id)],
            'iso_code' => ['required', 'string', 'min:2', 'max:3', Rule::unique('countries')->ignore($country->id)],
            'dial_code' => ['nullable', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:5'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);
        $validated['currency_code'] = strtoupper($validated['currency_code']);

        $country->update($validated);

        return redirect()->route('superuser.countries.index')
            ->with('success', "Country '{$country->name}' updated successfully.");
    }

    public function toggleStatus(Country $country): RedirectResponse
    {
        $newStatus = $country->status === 'active' ? 'inactive' : 'active';
        $country->update(['status' => $newStatus]);

        return back()->with('success', "Country '{$country->name}' is now {$newStatus}.");
    }
}
