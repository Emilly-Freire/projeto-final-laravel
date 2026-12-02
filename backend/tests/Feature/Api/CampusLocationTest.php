<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CampusLocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('campus:ifpr-paranagua:location');

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'TEST_USER',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::factory()->create(['role_id' => $roleId]));
    }

    public function test_it_returns_the_campus_location_from_openstreetmap(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([
                ['name' => 'IFPR', 'lat' => '-25.5861017', 'lon' => '-48.5649693'],
                [
                    'name' => 'IFPR - Campus Paranaguá',
                    'lat' => '-25.5861102',
                    'lon' => '-48.5654793',
                    'osm_type' => 'way',
                    'osm_id' => 1202680123,
                ],
            ]),
        ]);

        $this->getJson('/api/v1/campus/location')
            ->assertOk()
            ->assertJsonPath('data.name', 'IFPR - Campus Paranaguá')
            ->assertJsonPath('data.latitude', -25.5861102)
            ->assertJsonPath('data.longitude', -48.5654793);

        Http::assertSent(fn ($request) => str_starts_with(
            $request->url(),
            'https://nominatim.openstreetmap.org/search?',
        ));
    }

    public function test_it_uses_the_cached_campus_location(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([
                [
                    'name' => 'IFPR - Campus Paranaguá',
                    'lat' => '-25.5861102',
                    'lon' => '-48.5654793',
                    'osm_type' => 'way',
                    'osm_id' => 1202680123,
                ],
            ]),
        ]);

        $this->getJson('/api/v1/campus/location')->assertOk();
        $this->getJson('/api/v1/campus/location')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_it_reports_when_openstreetmap_is_unavailable(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([], 503),
        ]);

        $this->getJson('/api/v1/campus/location')
            ->assertStatus(502)
            ->assertJsonPath(
                'message',
                'Não foi possível consultar a localização do campus no OpenStreetMap.',
            );
    }

    public function test_swagger_ui_and_api_spec_are_available(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('/docs/asset/swagger-ui-bundle.js');

        $this->get('/docs')
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3')
            ->assertJsonPath('paths./api/v1/campus/location.get.summary', 'Consultar o mapa do campus do IFPR Paranaguá')
            ->assertJsonMissingPath('paths./api/v1/cep/{cep}');
    }
}
