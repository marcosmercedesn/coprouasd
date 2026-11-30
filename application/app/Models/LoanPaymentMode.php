<?php

namespace App\Models;

enum LoanPaymentMode: string
{
    case Installments = 'installments';
    case ShortenTerm = 'shorten_term';
    case ReducePayment = 'reduce_payment';

    public function label(): string
    {
        return match ($this) {
            self::Installments => 'Pago de cuotas',
            self::ShortenTerm => 'Abono a capital · Acortar plazo',
            self::ReducePayment => 'Abono a capital · Reducir cuota',
        };
    }
}
