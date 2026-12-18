<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmOrderRequest;
use App\Models\Order;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderConfirmController extends Controller
{
    public function __invoke(ConfirmOrderRequest $request, Order $order): RedirectResponse
    {
        if (! $order->isConfirmable()) {
            return back()->with('error', 'Solo se pueden confirmar pedidos pendientes, en preparación o entregados.');
        }

        $data = $request->validated();

        try {
            DB::transaction(function () use ($order, $data, $request) {
                $lockedOrder = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

                if (! $lockedOrder->isConfirmable()) {
                    throw ValidationException::withMessages(['order' => 'El pedido no se puede confirmar en su estado actual.']);
                }

                if ($lockedOrder->sale()->exists()) {
                    throw ValidationException::withMessages(['order' => 'Este pedido ya tiene una venta registrada.']);
                }

                $total = (float) $lockedOrder->total;
                $method = $data['payment_method'];
                $amountPaid = (float) ($data['amount_paid'] ?? 0);
                $payments = collect($data['payments'] ?? [])
                    ->filter(fn ($p) => isset($p['method'], $p['amount']) && (float) $p['amount'] > 0)
                    ->map(fn ($p) => ['method' => $p['method'], 'amount' => (float) $p['amount']])
                    ->values();

                if ($method === 'mixed') {
                    $amountPaid = $payments->sum('amount');
                    if ($payments->isEmpty()) {
                        throw ValidationException::withMessages(['payments' => 'Ingresá al menos un pago para el método mixto.']);
                    }
                } elseif ($method === 'due') {
                    $amountPaid = 0.0;
                } elseif ($amountPaid <= 0) {
                    $amountPaid = $total; // cash/transfer full payment by default
                }

                if ($amountPaid > $total) {
                    throw ValidationException::withMessages(['amount_paid' => 'El monto pagado no puede ser mayor al total.']);
                }

                $amountDue = round($total - $amountPaid, 2);
                $amountPaid = round($amountPaid, 2);

                $paymentStatus = match (true) {
                    $amountDue <= 0.0 => 'paid',
                    $amountPaid > 0.0 => 'partial',
                    default => 'due',
                };

                if ($method !== 'mixed' && $method !== 'due' && $paymentStatus !== 'paid') {
                    // cash/transfer with partial amount treated as partial; keep method as selected.
                }
                if ($method === 'due') {
                    $paymentStatus = 'due';
                }

                $sale = Sale::create([
                    'order_id' => $lockedOrder->id,
                    'user_id' => $request->user()->id,
                    'total' => $total,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $method,
                    'amount_paid' => $amountPaid,
                    'amount_due' => $amountDue,
                    'notes' => $data['notes'] ?? null,
                    'sold_at' => now(),
                ]);

                if ($method === 'mixed') {
                    foreach ($payments as $payment) {
                        if ($payment['amount'] > 0) {
                            $sale->payments()->create($payment);
                        }
                    }
                } elseif ($amountPaid > 0 && in_array($method, ['cash', 'transfer'], true)) {
                    $sale->payments()->create([
                        'method' => $method,
                        'amount' => $amountPaid,
                    ]);
                }

                $lockedOrder->update([
                    'status' => Order::STATUS_CONFIRMED,
                    'confirmed_at' => now(),
                ]);
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()->route('orders.show', $order)->with('status', 'Pedido confirmado y venta registrada.');
    }
}
