<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    public function __invoke(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();

        if ($order->status === Order::STATUS_CONFIRMED) {
            return back()->with('error', 'Un pedido confirmado no puede cambiar de estado.');
        }

        $next = match ($order->status) {
            Order::STATUS_PENDING => Order::STATUS_IN_PREPARATION,
            Order::STATUS_IN_PREPARATION => Order::STATUS_DELIVERED,
            Order::STATUS_DELIVERED => Order::STATUS_CANCELLED,
            Order::STATUS_CANCELLED => null,
            default => null,
        };

        if (! $next) {
            return back()->with('error', 'No se puede cambiar el estado de este pedido.');
        }

        if ($next === Order::STATUS_CANCELLED) {
            abort_unless($user->can('orders.cancel'), 403);
        } else {
            abort_unless($user->can('orders.update'), 403);
        }

        $order->update([
            'status' => $next,
            'cancelled_at' => $next === Order::STATUS_CANCELLED ? now() : null,
        ]);

        $labels = [
            Order::STATUS_IN_PREPARATION => 'en preparación',
            Order::STATUS_DELIVERED => 'entregado',
            Order::STATUS_CANCELLED => 'cancelado',
        ];

        return back()->with('status', 'Estado actualizado a: '.($labels[$next] ?? $next).'.');
    }
}
