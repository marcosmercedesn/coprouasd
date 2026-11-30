<section class="panel" id="registrar-pago">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">{{ $loan->loan_number }}</span>
            <h3>Registrar pago</h3>
            <p class="count">{{ $loan->application->membership->person->full_name }}</p>
        </div>
        @if($loan->status === 'active' && $payoff > 0)
            <div><span class="count">Saldo del calendario actual</span><h3>RD$ {{ number_format($payoff, 2) }}</h3></div>
        @endif
    </div>

    @if($loan->status === 'active' && $payoff > 0)
        <form method="post" action="{{ $action }}" class="form-grid" x-data="{ submitting: false }" x-on:submit="submitting = true">
            @csrf
            <input type="hidden" name="submission_key" value="{{ \Illuminate\Support\Str::uuid() }}">
            <label>Tipo de pago
                <select name="mode">
                    @foreach(\App\Models\LoanPaymentMode::cases() as $mode)
                        @if($mode === \App\Models\LoanPaymentMode::Installments || $prepayment)
                            <option value="{{ $mode->value }}" @selected(old('mode') === $mode->value)>{{ $mode->label() }}</option>
                        @endif
                    @endforeach
                </select>
            </label>
            <label>Monto del pago (RD$)<input name="amount" type="number" min="0.01" step="0.01" max="999999999999.99" value="{{ is_scalar(old('amount')) ? old('amount') : '' }}" required></label>
            <p class="count span-2"><strong>Pago de cuotas:</strong> aplica el dinero a las cuotas en orden, sin recalcular el calendario. Si el monto supera el saldo aplicable, solo se registra el importe pendiente.</p>
            @if($prepayment)
                <div class="count span-2">
                    <strong>Abono a capital:</strong> el monto debe superar el saldo de las cuotas vencidas o con vencimiento hoy (RD$ {{ number_format($prepayment['due'], 2) }}). El excedente reduce el capital y recalcula los intereses futuros.
                    <p>Para saldar mediante un abono a capital: <strong>RD$ {{ number_format($prepayment['payoff'], 2) }}</strong>, sin cobrar el interés futuro aún no pagado.</p>
                </div>
            @endif
            @error('mode')<p class="notice form-errors span-2" role="alert">{{ $message }}</p>@enderror
            @error('amount')<p class="notice form-errors span-2" role="alert">{{ $message }}</p>@enderror
            <div class="form-actions"><button class="button primary" type="submit" x-bind:disabled="submitting">Confirmar pago</button></div>
        </form>
    @else
        <p>{{ $loan->status === 'paid' ? 'El préstamo está saldado.' : 'No hay cuotas pendientes para cobrar.' }}</p>
        @error('mode')<p class="notice form-errors" role="alert">{{ $message }}</p>@enderror
        @error('amount')<p class="notice form-errors" role="alert">{{ $message }}</p>@enderror
    @endif
</section>
