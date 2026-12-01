<?php

namespace App\Services;

use App\Models\Item;
use App\Repositories\ItemRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ItemService
{
    public function __construct(private ItemRepository $items) {}

    public function listarPerdidos()
    {
        return $this->items->perdidos();
    }

    public function listarTipos()
    {
        return $this->items->tipos();
    }

    public function buscar($id): Item
    {
        return $this->items->findOrFail($id);
    }

    public function criar(array $data, ?UploadedFile $foto = null): Item
    {
        $data['status'] ??= true;

        if ($foto) {
            $data['foto'] = $foto->store('imagens', 'public');
        }

        return $this->items->create($data);
    }

    public function atualizar(Item $item, array $data, ?UploadedFile $foto = null): Item
    {
        if ($foto) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }

            $data['foto'] = $foto->store('imagens', 'public');
        }

        return $this->items->update($item, $data);
    }

    public function excluir(Item $item): void
    {
        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $this->items->delete($item);
    }
}
