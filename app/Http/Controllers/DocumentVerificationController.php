<?php

namespace App\Http\Controllers;

use App\Models\CandidateDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentVerificationController extends Controller
{
    /**
     * Display centralized verification queue desk for Documentation staff.
     */
    public function index(Request $request): View
    {
        if (! auth()->user()->hasRole(['documentation', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Document verification desk requires Documentation, Head, or Superuser role.');
        }

        $query = CandidateDocument::with(['candidate', 'documentType', 'uploader', 'verifier'])
            ->where('is_current', true)
            ->latest();

        // Default to pending if not specified
        $statusFilter = $request->input('status', CandidateDocument::STATUS_PENDING);

        if ($statusFilter !== 'all') {
            $query->where('verification_status', $statusFilter);
        }

        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->document_type_id);
        }

        if ($request->filled('q')) {
            $search = '%'.$request->q.'%';
            $query->whereHas('candidate', function ($cq) use ($search) {
                $cq->where('first_name', 'like', $search)
                    ->orWhere('last_name', 'like', $search)
                    ->orWhere('candidate_code', 'like', $search)
                    ->orWhere('passport_number', 'like', $search);
            });
        }

        $documents = $query->paginate(15)->withQueryString();

        $stats = [
            'pending' => CandidateDocument::where('is_current', true)->where('verification_status', CandidateDocument::STATUS_PENDING)->count(),
            'verified' => CandidateDocument::where('is_current', true)->where('verification_status', CandidateDocument::STATUS_VERIFIED)->count(),
            'rejected' => CandidateDocument::where('is_current', true)->where('verification_status', CandidateDocument::STATUS_REJECTED)->count(),
            'total_current' => CandidateDocument::where('is_current', true)->count(),
        ];

        $documentTypes = DocumentType::where('status', 'active')->orderBy('name')->get();

        return view('documentation.queue', compact('documents', 'stats', 'documentTypes', 'statusFilter'));
    }
}
