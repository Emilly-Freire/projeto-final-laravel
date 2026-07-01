<?php

namespace App\Http\Controllers;

use App\Http\Requests\EntregaRequest;
use Illuminate\Http\Request;

use App\Models\Entrega;
use App\Models\Item;

class EntregaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entregas = Entrega::with('item.tipo')->get();

        return view('entrega.index', compact('entregas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $id)
    {
        $item = Item::findOrFail($id);

        return view('entrega.create', compact('item'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EntregaRequest $request)
    {
        $item = Item::findOrFail($request->item_id);

        Entrega::create([
            'item_id' => $item->id,
            'nome_retirante' => $request->nome_retirante,
            'documento_retirante' => $request->documento_retirante,
            'data_retirada' => $request->data_retirada,
            'funcao_retirante' => $request->funcao_retirante,
            'observacao' => $request->observacao,
        ]);

        $item->status = false;
        $item->save();

        return redirect()->route('itemAchado.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Entrega $entrega)
    {
        return view('entrega.show', compact('entrega'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entrega $entrega)
    {
        return view('entrega.edit', compact('entrega'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entrega $entrega)
    {
        $entrega->update($request->all());
        return redirect()->route('entrega.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entrega $entrega)
    {
        $item = $entrega->item;
        $item->status = true;
        $item->save();

        $entrega->delete();
        return redirect()->route('entrega.index');
    }
}
