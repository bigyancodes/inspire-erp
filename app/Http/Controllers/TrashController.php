<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrashController extends Controller
{
    /**
     * Map supported entity type keys to model classes.
     */
    protected array $supportedModels = [
        'candidate' => Candidate::class,
        'demand' => Demand::class,
        'company' => Company::class,
        'expense' => Expense::class,
        'payment' => CandidatePayment::class,
        'commission' => ProCommission::class,
    ];

    /**
     * Display trash bin with all soft-deleted records.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $selectedType = $request->input('type', 'candidate');
        if (! array_key_exists($selectedType, $this->supportedModels)) {
            $selectedType = 'candidate';
        }

        $modelClass = $this->supportedModels[$selectedType];
        $items = $modelClass::onlyTrashed()->latest('deleted_at')->paginate(20)->withQueryString();

        $counts = [
            'candidate' => Candidate::onlyTrashed()->count(),
            'demand' => Demand::onlyTrashed()->count(),
            'company' => Company::onlyTrashed()->count(),
            'expense' => Expense::onlyTrashed()->count(),
            'payment' => CandidatePayment::onlyTrashed()->count(),
            'commission' => ProCommission::onlyTrashed()->count(),
        ];

        return view('safety.trash', compact('items', 'selectedType', 'counts'));
    }

    /**
     * Restore a soft-deleted record back to active database.
     */
    public function restore(string $type, int $id): RedirectResponse
    {
        $this->authorizeAccess();

        if (! array_key_exists($type, $this->supportedModels)) {
            abort(404, 'Invalid entity type.');
        }

        $modelClass = $this->supportedModels[$type];
        $record = $modelClass::onlyTrashed()->findOrFail($id);

        $name = match (true) {
            isset($record->full_name) => $record->full_name,
            isset($record->name) => $record->name,
            isset($record->title) => $record->title,
            isset($record->payment_number) => 'Receipt #'.$record->payment_number,
            isset($record->expense_number) => 'Expense #'.$record->expense_number,
            default => ucfirst($type).' #'.$record->id,
        };

        $record->restore();

        AuditLog::record(
            'trash.restored',
            "Restored soft-deleted {$type}: {$name}",
            $record,
            ['deleted_at' => $record->deleted_at],
            ['deleted_at' => null]
        );

        return back()->with('success', "Successfully restored {$name} from the trash bin.");
    }

    /**
     * Permanently purge a soft-deleted record (Superuser authority required).
     */
    public function forceDelete(string $type, int $id): RedirectResponse
    {
        if (! auth()->user()->isSuperuser()) {
            abort(403, 'Permanent data purging is strictly restricted to Superuser administration.');
        }

        if (! array_key_exists($type, $this->supportedModels)) {
            abort(404, 'Invalid entity type.');
        }

        $modelClass = $this->supportedModels[$type];
        $record = $modelClass::onlyTrashed()->findOrFail($id);

        $name = match (true) {
            isset($record->full_name) => $record->full_name,
            isset($record->name) => $record->name,
            isset($record->title) => $record->title,
            default => ucfirst($type).' #'.$record->id,
        };

        AuditLog::record(
            'trash.purged',
            "Permanently purged {$type}: {$name} (ID: {$record->id})",
            $record
        );

        $record->forceDelete();

        return back()->with('success', "Permanently purged {$name} from system storage.");
    }

    /**
     * Authorize access for Head or Superuser.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole([User::ROLE_HEAD, User::ROLE_SUPERUSER])) {
            abort(403, 'Unauthorized. Access to safety trash bin requires Executive Management authority.');
        }
    }
}
