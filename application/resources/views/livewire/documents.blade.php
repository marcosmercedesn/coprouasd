<div class="stack-lg">
    @if($canUpload)
        <form wire:submit="save" class="panel">
            <div class="panel-heading"><h3>Agregar documento al expediente</h3></div>
            <div class="form-grid">
                <label>Socio<select wire:model.live="membershipId"><option value="">Selecciona</option>@foreach($memberships as $membership)<option value="{{ $membership->id }}">{{ $membership->person->full_name }} · {{ $membership->member_number }}</option>@endforeach</select></label>
                <label>Solicitud de préstamo<select wire:model="applicationId"><option value="">Expediente general</option>@foreach($applications as $application)<option value="{{ $application->id }}">Solicitud #{{ $application->id }}</option>@endforeach</select></label>
                <label>Tipo<select wire:model="type">@foreach(\App\Models\Document::TYPE_LABELS as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></label>
                <label>Archivo (PDF, JPG o PNG, hasta 5 MB)<input wire:model="file" type="file" accept=".pdf,.png,.jpg,.jpeg"></label>
                @if($errors->any())
                    <ul class="notice form-errors span-2" role="alert">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <div class="form-actions"><button class="button primary" type="submit" wire:loading.attr="disabled">Almacenar</button></div>
            </div>
        </form>
    @endif
    <section class="panel table-panel">
        <div class="panel-heading"><h3>Documentos autorizados</h3><label>Buscar por archivo o nombre del socio<input type="search" maxlength="100" wire:model.live.debounce.300ms="search"></label></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Documento</th><th>Socio</th><th>Tipo</th><th>Solicitud</th><th>Fecha</th><th>Acción</th></tr></thead>
                <tbody>
                    @forelse($documents as $document)
                        <tr wire:key="document-{{ $document->id }}">
                            <td><strong>{{ $document->name }}</strong><small>{{ number_format($document->size / 1024, 1) }} KB</small></td>
                            <td>{{ $document->membership->person->full_name }}</td>
                            <td>{{ \App\Models\Document::TYPE_LABELS[$document->type] ?? $document->type }}</td>
                            <td>@if($document->loan_application_id)<a class="text-link" href="{{ route('loans.applications.show', $document->loan_application_id) }}">Solicitud #{{ $document->loan_application_id }}</a>@else Expediente general @endif</td>
                            <td>{{ $document->created_at->format('d/m/Y') }}</td>
                            <td><a class="text-link" href="{{ route('documents.download', $document) }}">Descargar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No se encontraron documentos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-page-links :pages="$documents" label="Páginas de documentos" live />
    </section>
</div>
