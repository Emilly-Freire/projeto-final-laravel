<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ViaCepLookupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'TEST_USER',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::factory()->create(['role_id' => $roleId]));
    }

    public function test_it_returns_address_data_from_viacep(): void
    {
        Http::fake([
            'viacep.com.br/ws/01001000/json/' => Http::response([
                'cep' => '01001-000',
                'logradouro' => 'Praça da Sé',
                'bairro' => 'Sé',
                'localidade' => 'São Paulo',
                'uf' => 'SP',
            ]),
        ]);

        $this->getJson('/api/v1/cep/01001000')
            ->assertOk()
            ->assertJsonPath('data.localidade', 'São Paulo')
            ->assertJsonPath('data.uf', 'SP');

        Http::assertSent(fn ($request) => $request->url() === 'https://viacep.com.br/ws/01001000/json/');
    }

    public function test_it_rejects_invalid_ceps_without_calling_viacep(): void
    {
        Http::fake();

        $this->getJson('/api/v1/cep/123')
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Informe um CEP com 8 dígitos.');

        Http::assertNothingSent();
    }

    public function test_swagger_ui_and_api_spec_are_available(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('/docs/asset/swagger-ui-bundle.js');

        $this->get('/docs')
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3');
    }
}
