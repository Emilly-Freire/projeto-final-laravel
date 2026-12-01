<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use App\Services\ItemService;
use App\Http\Requests\ItemPerdidoRequest;

class itemPerdidoController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private ItemService $itemService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', \App\Models\Item::class);

        $items = $this->itemService->listarPerdidos();
        return view('item.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', \App\Models\Item::class);

        $tipos = $this->itemService->listarTipos();
        return view('item.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemPerdidoRequest $request)
    {
        $this->authorize('create', \App\Models\Item::class);

        $this->itemService->criar(
            $request->validated(),
            $request->file('foto')
        );

        return redirect()->route('item.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = $this->itemService->buscar($id);

        $this->authorize('view', $item);

        return view('item.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = $this->itemService->buscar($id);

        $this->authorize('update', $item);

        $tipos = $this->itemService->listarTipos();
        return view('item.edit', compact('item', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemPerdidoRequest $request, string $id)
    {
        $item = $this->itemService->buscar($id);

        $this->authorize('update', $item);

        $item = $this->itemService->atualizar(
            $item,
            $request->validated(),
            $request->file('foto')
        );

        if ($item->status == 0) {
            return redirect()->route('entrega.create', ['item' => $item->id]);
        }

        return redirect()->route('item.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = $this->itemService->buscar($id);

        $this->authorize('delete', $item);

        $this->itemService->excluir($item);

        return redirect()->route('item.index');
    }
}
