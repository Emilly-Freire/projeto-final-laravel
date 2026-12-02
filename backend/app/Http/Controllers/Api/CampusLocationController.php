<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CampusLocationController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            $campus = Cache::remember('campus:ifpr-paranagua:location', now()->addDays(30), function () {
                $places = Http::acceptJson()
                    ->withHeaders(['User-Agent' => 'AchadosPerdidosIFPR/1.0'])
                    ->timeout(8)
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => 'IFPR Paranaguá',
                        'format' => 'jsonv2',
                        'limit' => 10,
                    ])
                    ->throw()
                    ->json();

                if (!is_array($places)) {
                    throw new \UnexpectedValueException('Resposta inválida do OpenStreetMap.');
                }

                $place = collect($places)->first(
                    fn ($place) => is_array($place)
                        && ($place['name'] ?? null) === 'IFPR - Campus Paranaguá'
                );

                if (!is_array($place)) {
                    return null;
                }

                if (!is_numeric($place['lat'] ?? null) || !is_numeric($place['lon'] ?? null)) {
                    throw new \UnexpectedValueException('Coordenadas inválidas para o campus.');
                }

                return [
                    'name' => $place['name'],
                    'latitude' => (float) $place['lat'],
                    'longitude' => (float) $place['lon'],
                    'osm_url' => sprintf(
                        'https://www.openstreetmap.org/%s/%s',
                        $place['osm_type'] ?? 'way',
                        $place['osm_id'] ?? '',
                    ),
                ];
            });
        } catch (ConnectionException|RequestException|\UnexpectedValueException) {
            return response()->json([
                'message' => 'Não foi possível consultar a localização do campus no OpenStreetMap.',
            ], 502);
        }

        if ($campus === null) {
            return response()->json([
                'message' => 'O campus do IFPR Paranaguá não foi encontrado no OpenStreetMap.',
            ], 404);
        }

        return response()->json(['data' => $campus]);
    }
}
