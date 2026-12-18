<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRubroRequest;
use App\Http\Requests\UpdateRubroRequest;
use App\Models\Rubro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RubroController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->can('rubros.view'), 403);

        $rubros = Rubro::query()->orderBy('name')->paginate(15);

        return view('rubros.index', compact('rubros'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('rubros.create'), 403);

        return view('rubros.create');
    }

    public function store(StoreRubroRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        Rubro::create($data);

        return redirect()->route('rubros.index')->with('status', 'Rubro creado correctamente.');
    }

    public function edit(Rubro $rubro): View
    {
        abort_unless(auth()->user()->can('rubros.update'), 403);

        return view('rubros.edit', compact('rubro'));
    }

    public function update(UpdateRubroRequest $request, Rubro $rubro): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        $rubro->update($data);

        return redirect()->route('rubros.index')->with('status', 'Rubro actualizado correctamente.');
    }

    public function destroy(Rubro $rubro): RedirectResponse
    {
        abort_unless(auth()->user()->can('rubros.delete'), 403);

        $rubro->delete();

        return redirect()->route('rubros.index')->with('status', 'Rubro eliminado correctamente.');
    }
}
