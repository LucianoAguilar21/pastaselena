<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Rubro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('products.view'), 403);

        $rubros = Rubro::query()->orderBy('name')->get();

        $products = Product::query()
            ->with('rubro')
            ->when($request->string('rubro_id')->isNotEmpty(), fn ($q) => $q->where('rubro_id', $request->integer('rubro_id')))
            ->when($request->string('search')->isNotEmpty(), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products', 'rubros'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('products.create'), 403);

        $rubros = Rubro::query()->where('is_active', true)->orderBy('name')->get();

        return view('products.create', compact('rubros'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Product::create($data);

        return redirect()->route('products.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Product $product): View
    {
        abort_unless(auth()->user()->can('products.update'), 403);

        $rubros = Rubro::query()->orderBy('name')->get();

        return view('products.edit', compact('product', 'rubros'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('products.index')->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless(auth()->user()->can('products.delete'), 403);

        $product->delete();

        return redirect()->route('products.index')->with('status', 'Producto eliminado correctamente.');
    }
}
