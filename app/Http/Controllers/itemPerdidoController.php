<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Item;
use App\Models\TipoItem;
use App\Http\Requests\ItemPerdidoRequest;
use Illuminate\Support\Facades\Storage;

class itemPerdidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        return view('item.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos = TipoItem::all();
        return view('item.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemPerdidoRequest $request)
    {
        $item = new Item();

        $item->tipo_id = $request->tipo_id;
        $item->nome = $request->nome;
        $item->descricao = $request->descricao;
        $item->local_achado = $request->local_achado;
        $item->nome_achador = $request->nome_achador;
        $item->funcao_achador = $request->funcao_achador;
        $item->data_cadastro = $request->data_cadastro;
        $item->status = true;

        // Upload da foto
        if ($request->hasFile('foto')) {
            $caminho = $request->file('foto')->store('imagens', 'public');
            $item->foto = $caminho;
        }

        $item->save();

        return redirect()->route('item.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('item.show', ['id' => $id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('item.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemPerdidoRequest $request, string $id)
    {
        return view('curso.update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item::find($id);

        if (isset($item)) {
            $item->delete();
            return redirect()->route('item.index');
        }
    }
}
