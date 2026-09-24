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
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'loan_officer', 'auditor') || auth()->user()->person_id === $document->membership?->person_id, 403);
        $audit->record('document.downloaded', $document);

        return Storage::disk('local')->download($document->path, $document->name);
    }
}
