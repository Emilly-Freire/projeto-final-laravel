<?php

namespace App\Repositories;

use App\Models\Item;
use App\Models\TipoItem;

class ItemRepository
{
    public function perdidos()
    {
        return Item::where('status', true)->get();
    }

    public function achados()
    {
        return Item::where('status', false)->get();
    }

    public function tipos()
    {
        return TipoItem::all();
    }

    public function findOrFail($id)
    {
        return Item::findOrFail($id);
    }

    public function create(array $data)
    {
        return Item::create($data);
    }

    public function update(Item $item, array $data): Item
    {
        $item->update($data);

        return $item;
    }

    public function delete(Item $item): void
    {
        $item->delete();
    }
}
