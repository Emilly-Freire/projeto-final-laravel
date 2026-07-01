<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use App\Http\Requests\EntregaRequest;
use App\Models\Entrega;
use App\Models\Item;
use App\Services\EntregaService;

class EntregaController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private EntregaService $entregaService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Entrega::class);

        $entregas = $this->entregaService->listar();

        return view('entrega.index', compact('entregas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $id)
    {
        $this->authorize('create', Entrega::class);

        $item = Item::findOrFail($id);

        return view('entrega.create', compact('item'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EntregaRequest $request)
    {
        $this->authorize('create', Entrega::class);

        $item = Item::findOrFail($request->item_id);

        $this->entregaService->criarParaItem($item, $request->validated());

        return redirect()->route('itemAchado.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Entrega $entrega)
    {
        $this->authorize('view', $entrega);

        return view('entrega.show', compact('entrega'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entrega $entrega)
    {
        $this->authorize('update', $entrega);

        return view('entrega.edit', compact('entrega'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EntregaRequest $request, Entrega $entrega)
    {
        $this->authorize('update', $entrega);

        $this->entregaService->atualizar($entrega, $request->validated());

        return redirect()->route('entrega.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entrega $entrega)
    {
        if ($entrega->item) {
            $entrega->item->update([
                'status' => true
            ]);
        }

        $entrega->delete();

        return redirect()
            ->route('entrega.index')
            ->with('success', 'Entrega excluída com sucesso.');
    }
}
