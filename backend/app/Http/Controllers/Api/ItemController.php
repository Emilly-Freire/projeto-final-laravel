<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ItemRequest;
use App\Models\Item;
use App\Models\TipoItem;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'in:lost,found'],
        ]);

        $items = Item::query()
            ->with('tipo')
            ->when(
                isset($filters['status']),
                fn ($query) => $query->where('status', $filters['status'] === 'lost'),
            )
            ->orderByDesc('data_cadastro')
            ->get()
            ->map(fn (Item $item) => $this->serialize($item));

        return response()->json(['data' => $items]);
    }

    public function types(): JsonResponse
    {
        return response()->json([
            'data' => TipoItem::query()->orderBy('nome')->get(['id', 'nome']),
        ]);
    }

    public function store(ItemRequest $request): JsonResponse
    {
        $item = $this->itemService->criar(
            $request->validated(),
            $request->file('foto'),
        );

        return response()->json([
            'data' => $this->serialize($item->load('tipo')),
        ], 201);
    }

    public function update(ItemRequest $request, Item $item): JsonResponse
    {
        $item = $this->itemService->atualizar(
            $item,
            $request->validated(),
            $request->file('foto'),
        );

        return response()->json([
            'data' => $this->serialize($item->load('tipo')),
        ]);
    }

    public function destroy(Item $item): JsonResponse
    {
        $this->itemService->excluir($item);

        return response()->json(null, 204);
    }

    private function serialize(Item $item): array
    {
        return [
            'id' => $item->id,
            'tipo_id' => $item->tipo_id,
            'nome' => $item->nome,
            'descricao' => $item->descricao,
            'status' => (bool) $item->status,
            'data_cadastro' => $item->data_cadastro,
            'local_achado' => $item->local_achado,
            'latitude' => $item->latitude === null ? null : (float) $item->latitude,
            'longitude' => $item->longitude === null ? null : (float) $item->longitude,
            'nome_achador' => $item->nome_achador,
            'funcao_achador' => $item->funcao_achador,
            'tipo' => $item->tipo?->nome,
            'foto_url' => $item->foto ? Storage::disk('public')->url($item->foto) : null,
        ];
    }
}
