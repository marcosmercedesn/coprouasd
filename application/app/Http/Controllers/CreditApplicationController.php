<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Services\CreditWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CreditApplicationController extends Controller
{
    public function show(Request $request, LoanApplication $application, CreditWorkflow $workflow): View
    {
        $application->load(['membership.person', 'product', 'loan']);
        abort_unless($request->user()->canViewMembership($application->membership), 404);
        $canReview = $request->user()->hasAnyRole('loan_officer', 'cooperative_admin', 'auditor');

        return view('loans.application', [
            'application' => $application,
            'actions' => $workflow->actions($request->user(), $application),
            'documents' => $canReview || $request->user()->role === 'member'
                ? $application->membership->documents()->where(fn ($query) => $query->whereNull('loan_application_id')->orWhere('loan_application_id', $application->id))->latest('id')->get()
                : collect(),
            'canReview' => $canReview,
        ]);
    }

    public function update(Request $request, LoanApplication $application, CreditWorkflow $workflow): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['assess', 'approve', 'reject', 'return', 'disburse', 'resubmit', 'cancel'])],
            'reason' => ['required_if:action,assess,approve,reject,return,cancel', 'nullable', 'string', 'min:8', 'max:2000'],
        ], [
            'reason.required_if' => 'Indica el motivo o el resultado de la evaluación.',
            'reason.min' => 'Escribe al menos 8 caracteres.',
        ]);
        $workflow->transition($request->user(), $application, $data['action'], $data['reason'] ?? null);

        return to_route('loans.applications.show', $application)->with('success', 'La solicitud se actualizó correctamente.');
    }
}
