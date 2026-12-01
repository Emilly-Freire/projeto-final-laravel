<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AddressLookupController extends Controller
{
    public function __invoke(string $cep): JsonResponse
    {
        $cep = preg_replace('/\D/', '', $cep);

        if (!is_string($cep) || !preg_match('/^\d{8}$/', $cep)) {
            return response()->json(['message' => 'Informe um CEP com 8 dígitos.'], 422);
        }

        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->get("https://viacep.com.br/ws/{$cep}/json/");
        } catch (ConnectionException) {
            return response()->json(['message' => 'O serviço de CEP está indisponível.'], 502);
        }

        if (!$response->successful()) {
            return response()->json(['message' => 'Não foi possível consultar o CEP agora.'], 502);
        }

        $address = $response->json();

        if (!is_array($address) || ($address['erro'] ?? false)) {
            return response()->json(['message' => 'CEP não encontrado.'], 404);
        }

        return response()->json([
            'data' => [
                'cep' => $address['cep'] ?? $cep,
                'logradouro' => $address['logradouro'] ?? '',
                'complemento' => $address['complemento'] ?? '',
                'bairro' => $address['bairro'] ?? '',
                'localidade' => $address['localidade'] ?? '',
                'uf' => $address['uf'] ?? '',
            ],
        ]);
    }
}
