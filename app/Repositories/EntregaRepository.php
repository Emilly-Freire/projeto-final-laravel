<?php

namespace App\Repositories;

use App\Models\Entrega;

class EntregaRepository
{
    public function allWithItemTipo()
    {
        return Entrega::with('item.tipo')->get();
    }

    public function create(array $data): Entrega
    {
        return Entrega::create($data);
    }

    public function update(Entrega $entrega, array $data): Entrega
    {
        $entrega->update($data);

        return $entrega;
    }

    public function delete(Entrega $entrega): void
    {
        $entrega->delete();
    }
}
