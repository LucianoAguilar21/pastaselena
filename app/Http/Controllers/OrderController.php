<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('orders.view'), 403);

        $orders = Order::query()
            ->with(['client', 'user'])
            ->when($request->string('status')->isNotEmpty(), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->string('order_type')->isNotEmpty(), fn ($q) => $q->where('order_type', $request->string('order_type')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('orders.create'), 403);

        $clients = Client::query()->orderBy('name')->get();
        $products = Product::query()->with('rubro')->where('is_active', true)->orderBy('name')->get();

        return view('orders.create', compact('clients', 'products'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $items = $this->buildItems($data['items']);
            $subtotal = $items->sum('subtotal');
            $deliveryFee = (float) ($data['delivery_fee'] ?? 0);

            $order = Order::create([
                'client_id' => $data['client_id'] ?? null,
                'user_id' => $request->user()->id,
                'order_type' => $data['order_type'],
                'status' => Order::STATUS_PENDING,
                'delivery_address' => $data['order_type'] === Order::TYPE_DELIVERY ? ($data['delivery_address'] ?? null) : null,
                'delivery_notes' => $data['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($items->all());
        });

        return redirect()->route('orders.index')->with('status', 'Pedido creado correctamente.');
    }

    public function show(Order $order): View
    {
        abort_unless(auth()->user()->can('orders.view'), 403);

        $order->load(['client', 'user', 'items.product', 'sale.payments', 'sale.user']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View|RedirectResponse
    {
        abort_unless(auth()->user()->can('orders.update'), 403);

        if ($order->status === Order::STATUS_CONFIRMED) {
            return redirect()->route('orders.show', $order)->with('error', 'No se puede editar un pedido confirmado.');
        }

        $order->load('items');
        $clients = Client::query()->orderBy('name')->get();
        $products = Product::query()->with('rubro')->where('is_active', true)->orderBy('name')->get();

        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        if ($order->status === Order::STATUS_CONFIRMED) {
            return redirect()->route('orders.show', $order)->with('error', 'No se puede editar un pedido confirmado.');
        }

        $data = $request->validated();

        DB::transaction(function () use ($data, $order) {
            $items = $this->buildItems($data['items']);
            $subtotal = $items->sum('subtotal');
            $deliveryFee = (float) ($data['delivery_fee'] ?? 0);
            $status = $data['status'];

            $order->update([
                'client_id' => $data['client_id'] ?? null,
                'order_type' => $data['order_type'],
                'status' => $status,
                'delivery_address' => $data['order_type'] === Order::TYPE_DELIVERY ? ($data['delivery_address'] ?? null) : null,
                'delivery_notes' => $data['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'notes' => $data['notes'] ?? null,
                'cancelled_at' => $status === Order::STATUS_CANCELLED ? now() : null,
            ]);

            $order->items()->delete();
            $order->items()->createMany($items->all());
        });

        return redirect()->route('orders.show', $order)->with('status', 'Pedido actualizado correctamente.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        abort_unless(auth()->user()->can('orders.cancel'), 403);

        if ($order->status === Order::STATUS_CONFIRMED) {
            return back()->with('error', 'No se puede eliminar un pedido confirmado.');
        }

        $order->delete();

        return redirect()->route('orders.index')->with('status', 'Pedido eliminado correctamente.');
    }

    /**
     * @param  array<int, array{product_id:int, quantity:int}>  $items
     * @return \Illuminate\Support\Collection<int, array{product_id:int, product_name:string, unit_price:string, quantity:int, subtotal:float}>
     */
    private function buildItems(array $items)
    {
        $productIds = collect($items)->pluck('product_id')->all();
        $products = Product::query()->whereIn('id', $productIds)->get()->keyBy('id');

        return collect($items)->map(function (array $item) use ($products) {
            $product = $products->get($item['product_id']);
            abort_unless($product, 422, 'Producto inválido.');

            $quantity = (int) $item['quantity'];
            $unitPrice = (float) $product->price;

            return [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'subtotal' => $unitPrice * $quantity,
            ];
        });
    }
}
