<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket Venta #{{ $sale->id }}</title>
    <style>
        :root { color-scheme: light; }
        body { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; margin: 0; padding: 16px; color: #111; background: #f3f4f6; }
        .ticket { max-width: 380px; margin: 0 auto; background: #fff; padding: 16px; border: 1px solid #e5e7eb; }
        .center { text-align: center; }
        .title { font-size: 20px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px; }
        .muted { color: #555; font-size: 12px; }
        .row { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; margin: 2px 0; }
        hr { border: 0; border-top: 1px dashed #999; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 4px 0; vertical-align: top; }
        th { text-align: left; border-bottom: 1px dashed #999; font-weight: 600; }
        .qty { width: 10%; text-align: center; }
        .price, .sub { width: 22%; text-align: right; white-space: nowrap; }
        .name { width: 46%; }
        .totals .row { font-size: 13px; }
        .totals .total { font-size: 15px; font-weight: 700; }
        .footer { margin-top: 12px; text-align: center; font-size: 12px; }
        .actions { max-width: 380px; margin: 0 auto 10px; display: flex; gap: 8px; justify-content: center; }
        .btn { border: 1px solid #d1d5db; background: #fff; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-primary { background: #111827; color: #fff; border-color: #111827; }
        @media print {
            body { background: #fff; padding: 0; }
            .ticket { border: 0; max-width: none; width: 100%; margin: 0; padding: 0; }
            .actions { display: none !important; }
            @page { margin: 6mm; }
        }
    </style>
</head>
<body>
    @php
        $pm = ['cash' => 'Efectivo', 'transfer' => 'Transferencia', 'due' => 'Debe / crédito', 'mixed' => 'Mixto'];
        $ps = ['paid' => 'Pagado', 'partial' => 'Parcial', 'due' => 'Debe'];
        $clientName = $sale->order?->client?->name ?? 'Consumidor Final';
    @endphp

    <div class="actions">
        <button class="btn btn-primary" onclick="window.print()">Imprimir ticket</button>
        <a class="btn" href="{{ route('sales.show', $sale) }}" style="text-decoration:none;color:inherit;">Volver</a>
    </div>

    <div class="ticket">
        <div class="center">
            <div class="title">PASTAS ELENA</div>
            <div class="muted">Comprobante de venta</div>
        </div>

        <hr>

        <div class="row"><span>Venta:</span><span>#{{ $sale->id }}</span></div>
        <div class="row"><span>Pedido:</span><span>#{{ $sale->order_id }}</span></div>
        <div class="row"><span>Fecha:</span><span>{{ $sale->sold_at?->format('d/m/Y H:i') }}</span></div>
        <div class="row"><span>Cliente:</span><span>{{ $clientName }}</span></div>
        <div class="row"><span>Atendió:</span><span>{{ $sale->user?->name ?? '-' }}</span></div>

        <hr>

        <table>
            <thead>
                <tr>
                    <th class="name">Producto</th>
                    <th class="qty">Cant</th>
                    <th class="price">Precio</th>
                    <th class="sub">Subt.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->order->items as $item)
                    <tr>
                        <td class="name">{{ $item->product_name }}</td>
                        <td class="qty">{{ $item->quantity }}</td>
                        <td class="price">${{ number_format((float) $item->unit_price, 2, ',', '.') }}</td>
                        <td class="sub">${{ number_format((float) $item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        <div class="totals">
            <div class="row"><span>Subtotal</span><span>${{ number_format((float) $sale->order->subtotal, 2, ',', '.') }}</span></div>
            <div class="row"><span>Envío</span><span>${{ number_format((float) $sale->order->delivery_fee, 2, ',', '.') }}</span></div>
            <div class="row total"><span>TOTAL</span><span>${{ number_format((float) $sale->total, 2, ',', '.') }}</span></div>
        </div>

        <hr>

        <div class="row"><span>Pago:</span><span>{{ $pm[$sale->payment_method] ?? $sale->payment_method }}</span></div>
        <div class="row"><span>Estado:</span><span>{{ $ps[$sale->payment_status] ?? $sale->payment_status }}</span></div>
        <div class="row"><span>Pagado:</span><span>${{ number_format((float) $sale->amount_paid, 2, ',', '.') }}</span></div>
        <div class="row"><span>Debe:</span><span>${{ number_format((float) $sale->amount_due, 2, ',', '.') }}</span></div>

        @if($sale->payments->count())
            <div style="margin-top:8px; font-size:12px;">
                <div style="font-weight:600; margin-bottom:2px;">Detalle de pagos</div>
                @foreach($sale->payments as $payment)
                    <div class="row">
                        <span>{{ $pm[$payment->method] ?? $payment->method }}</span>
                        <span>${{ number_format((float) $payment->amount, 2, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <hr>

        <div class="footer">
            <div>Gracias por su compra</div>
        </div>
    </div>

    <script>
        // Si se abre como ticket desde otra ventana, el usuario puede imprimir manualmente.
        // window.print();
    </script>
</body>
</html>
