<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><style>body{font-family:DejaVu Sans;color:#17201c;font-size:12px}h1{color:#0b6847}dt{font-weight:bold}dd{margin:0 0 10px}</style></head>
<body>
    <h1>ORCODOM · Comprobante</h1>
    <h2>{{ $title }}</h2>
    <p>Referencia: {{ $reference }}</p>
    <dl>
        @foreach($fields as $label => $value)
            <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
        @endforeach
    </dl>
    <p>Emitido: {{ now()->format('d/m/Y H:i') }} · Operación académica simulada.</p>
</body>
</html>
