<?php

namespace App\Services;

use App\Models\Entrega;
use App\Models\Item;
use App\Repositories\EntregaRepository;

class EntregaService
{
    public function __construct(private EntregaRepository $entregas) {}

    public function listar()
    {
        return $this->entregas->allWithItemTipo();
    }

    public function criarParaItem(Item $item, array $data): Entrega
    {
        $data['item_id'] = $item->id;

        $entrega = $this->entregas->create($data);

        $item->status = false;
        $item->save();

        return $entrega;
    }

    public function atualizar(Entrega $entrega, array $data): Entrega
    {
        return $this->entregas->update($entrega, $data);
    }

    public function excluir(Entrega $entrega): void
    {
        $item = $entrega->item;
        $item->status = true;
        $item->save();

        $this->entregas->delete($entrega);
    }
}
