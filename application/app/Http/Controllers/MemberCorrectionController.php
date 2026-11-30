<?php

namespace App\Http\Controllers;

use App\Models\MemberCorrectionRequest;
use App\Models\Membership;
use App\Models\ScoreVersion;
use App\Services\AuditService;
use App\Services\ScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MemberCorrectionController extends Controller
{
    public function store(Request $request, Membership $membership, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->canViewMembership($membership), 404);
        $data = $request->validateWithBag('correction', [
            'kind' => ['required', Rule::in(array_keys(MemberCorrectionRequest::KINDS))],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ]);
        DB::transaction(function () use ($request, $membership, $data, $audit): void {
            $membership = Membership::lockForUpdate()->findOrFail($membership->id);
            if ($membership->correctionRequests()->where('kind', $data['kind'])->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['kind' => 'Ya tienes una solicitud pendiente de este tipo.'])->errorBag('correction');
            }
            $correction = $membership->correctionRequests()->create($data + ['user_id' => $request->user()->id]);
            $audit->record('membership.correction_requested', $correction, ['membership_id' => $membership->id, 'kind' => $correction->kind]);
        });

        return to_route('members.show', $membership)->withFragment('correcciones')->with('success', 'Se registró tu solicitud de corrección.');
    }

    public function resolve(Request $request, Membership $membership, MemberCorrectionRequest $correction, AuditService $audit, ScoreService $score): RedirectResponse
    {
        abort_unless($correction->membership_id === $membership->id, 404);
        $data = $request->validateWithBag('correction', [
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'resolution' => ['required', 'string', 'min:8', 'max:1000'],
        ]);
        DB::transaction(function () use ($request, $membership, $correction, $data, $audit, $score): void {
            $correction = MemberCorrectionRequest::lockForUpdate()->findOrFail($correction->id);
            if ($correction->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'La solicitud ya fue resuelta.'])->errorBag('correction');
            }
            $correction->update($data + ['resolved_by' => $request->user()->id, 'resolved_at' => now()]);
            $metadata = ['status' => $correction->status, 'membership_id' => $membership->id];
            if ($correction->kind === 'score' && $correction->status === 'approved' && $membership->status === 'active' && ScoreVersion::where('active', true)->where('effective_at', '<=', now())->exists()) {
                $metadata['score_calculation_id'] = $score->calculate($membership->person)->id;
            }
            $audit->record('membership.correction_resolved', $correction, $metadata);
        });

        return to_route('members.show', $membership)->withFragment('correcciones')->with('success', 'La resolución de la solicitud quedó registrada.');
    }
}
