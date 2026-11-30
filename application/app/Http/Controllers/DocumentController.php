<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\AuditService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(Document $document, AuditService $audit): StreamedResponse
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'loan_officer', 'auditor', 'member') && auth()->user()->canViewMembership($document->membership), 404);
        $audit->record('document.downloaded', $document);

        return Storage::disk('local')->download($document->path, $document->name);
    }
}
