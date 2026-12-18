<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::query()
            ->with(['order.client', 'user'])
            ->latest('sold_at')
            ->paginate(20)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale): View
    {
        $sale->load(['order.client', 'order.items', 'user', 'payments']);

        return view('sales.show', compact('sale'));
    }

    public function ticket(Sale $sale): View
    {
        $sale->load(['order.client', 'order.items', 'user', 'payments']);

        return view('sales.ticket', compact('sale'));
    }
}
