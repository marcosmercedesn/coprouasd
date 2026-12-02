<x-layouts.app title="Detalle de la solicitud">
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">{{ $application->productName() }}</span><h2>Solicitud #{{ $application->id }}</h2></div>
            <a class="button ghost" href="{{ route('loans') }}">Volver a préstamos</a>
        </div>
        <section class="panel">
            <div class="panel-heading"><h3>Condiciones de la solicitud</h3><span class="badge neutral">{{ $application->statusLabel() }}</span></div>
            <dl class="form-grid record-details">
                <div><dt>Socio</dt><dd><a class="text-link" href="{{ route('members.show', $application->membership) }}">{{ $application->membership->person->full_name }}</a></dd></div>
                <div><dt>Monto</dt><dd>RD$ {{ number_format($application->amount, 2) }}</dd></div>
                <div><dt>Plazo</dt><dd>{{ $application->term_months }} meses</dd></div>
                <div><dt>Fecha de solicitud</dt><dd>{{ $application->created_at->format('d/m/Y') }}</dd></div>
                @if($application->product_terms)
                    <div><dt>Tasa anual congelada</dt><dd>{{ number_format($application->product_terms['annual_rate'], 4) }}%</dd></div>
                    <div><dt>Versión del producto</dt><dd>{{ $application->product_terms['version'] }} @if($application->product_terms['captured_on_migration'] ?? false)<span class="count">· Registrada en la migración</span>@endif</dd></div>
                @else
                    <div><dt>Condiciones</dt><dd>No hay una versión histórica registrada.</dd></div>
                @endif
                <div class="span-2"><dt>Finalidad</dt><dd>{{ $application->purpose }}</dd></div>
            </dl>
            @if($application->loan)
                <p><a class="button secondary" href="{{ route('loans.show', $application->loan) }}">Ver préstamo desembolsado</a></p>
            @endif
        </section>
        @if($canReview)
            <section class="panel">
                <h3>Evaluación crediticia</h3>
                <p>Score registrado: {{ $application->score_snapshot ?? 'No disponible' }} · {{ $application->recommendation }}</p>
                <p>{{ $application->assessment ?? 'La evaluación del oficial está pendiente.' }}</p>
            </section>
        @endif
        @if($application->decision_reason)
            <section class="panel"><h3>Motivo de la decisión</h3><p>{{ $application->decision_reason }}</p></section>
        @endif
        @if(auth()->user()->hasAnyRole('cooperative_admin', 'loan_officer', 'auditor', 'member'))
            <section class="panel">
                <div class="panel-heading"><h3>Documentos de la solicitud</h3><a class="text-link" href="{{ route('documents', ['applicationId' => $application->id]) }}">Ver expediente</a></div>
                @forelse($documents as $document)
                    <p><a class="text-link" href="{{ route('documents.download', $document) }}">{{ $document->name }}</a></p>
                @empty
                    <p class="count">No hay documentos asociados directamente a esta solicitud.</p>
                @endforelse
            </section>
        @endif
        @if($actions !== [])
            <section class="panel">
                <h3>Próximo paso</h3>
                <form method="post" action="{{ route('loans.applications.update', $application) }}" class="form-grid">
                    @csrf
                    @if(array_intersect($actions, ['assess', 'approve', 'reject', 'return', 'cancel']))
                        <label class="span-2">{{ in_array('assess', $actions) ? 'Evaluación: ingresos, capacidad, obligaciones y garantías' : 'Motivo de la decisión' }}
                            <textarea name="reason" rows="4" minlength="8" maxlength="2000" required>{{ old('reason') }}</textarea>
                        </label>
                    @endif
                    @if($errors->any())
                        <ul class="notice form-errors span-2" role="alert">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    @endif
                    <div class="form-actions">
                        @foreach($actions as $action)
                            <button type="submit" name="action" value="{{ $action }}" class="button {{ in_array($action, ['reject', 'cancel']) ? 'danger' : 'primary' }}">{{ ['assess' => 'Enviar evaluación', 'approve' => 'Aprobar solicitud', 'reject' => 'Rechazar', 'return' => 'Devolver para información', 'disburse' => 'Confirmar desembolso', 'resubmit' => 'Reenviar para evaluación', 'cancel' => 'Cancelar por desvinculación'][$action] }}</button>
                        @endforeach
                    </div>
                </form>
            </section>
        @endif
    </div>
</x-layouts.app>
