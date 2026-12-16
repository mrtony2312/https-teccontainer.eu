<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Justificante de transferencia recibido') }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f7f7f7; margin:0; padding:24px; color:#242424;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:8px; overflow:hidden; border:1px solid #eee;">
        <div style="background:#b5542e; padding:20px 24px;">
            <h1 style="color:#fff; font-size:20px; margin:0;">{{ __('Justificante de transferencia recibido') }}</h1>
        </div>
        <div style="padding:24px;">
            <p style="margin:4px 0;"><strong>{{ __('Número de pedido:') }}</strong> {{ $order->order_number }}</p>
            <p style="margin:4px 0;"><strong>{{ __('Fecha:') }}</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p style="margin:4px 0;"><strong>{{ __('Cliente:') }}</strong> {{ $order->billingName() }} ({{ $order->billing_email }})</p>
            <p style="margin:4px 0;"><strong>{{ __('Teléfono:') }}</strong> {{ $order->billing_phone ?: '—' }}</p>
            <p style="margin:4px 0;"><strong>{{ __('Total:') }}</strong> {{ number_format((float) $order->total, 2, ',', '.') }} €</p>

            <p style="margin-top:16px; padding:12px; background:#fff8e6; border-radius:6px;">{{ __('El justificante enviado por el cliente va adjunto a este correo. Compruebe que el importe se ha abonado realmente en la cuenta antes de preparar el envío.') }}</p>
        </div>
    </div>
</body>
</html>
