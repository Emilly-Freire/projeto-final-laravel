<?php

namespace Tests\Feature\Api;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    private int $typeId;
    private int $adminRoleId;

    protected function setUp(): void
    {
        parent::setUp();

        $userRoleId = DB::table('roles')->insertGetId([
            'name' => 'USER',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->adminRoleId = DB::table('roles')->insertGetId([
            'name' => 'ADMIN',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs(User::factory()->create(['role_id' => $userRoleId]));

        $this->typeId = DB::table('tipo_item')->insertGetId([
            'nome' => 'Caderno',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_regular_users_can_list_items_but_cannot_manage_them(): void
    {
        $data = [
            'tipo_id' => $this->typeId,
            'status' => true,
            'data_cadastro' => '2026-11-30',
            'local_achado' => 'Biblioteca',
            'nome_achador' => 'Maria Silva',
            'funcao_achador' => 'Estudante',
        ];

        $this->getJson('/api/v1/items')->assertOk();
        $this->postJson('/api/v1/items', $data)->assertForbidden();

        $item = Item::query()->create($data);

        $this->putJson('/api/v1/items/'.$item->id, $data)->assertForbidden();
        $this->deleteJson('/api/v1/items/'.$item->id)->assertForbidden();
        $this->assertDatabaseHas('item', ['id' => $item->id]);
    }

    public function test_an_admin_can_create_edit_and_delete_items(): void
    {
        $this->actingAs(User::factory()->create(['role_id' => $this->adminRoleId]));

        $data = [
            'tipo_id' => $this->typeId,
            'nome' => 'Caderno azul',
            'descricao' => 'Caderno encontrado na biblioteca',
            'status' => true,
            'data_cadastro' => '2026-11-30',
            'local_achado' => 'Biblioteca',
            'latitude' => -25.5861102,
            'longitude' => -48.5654793,
            'nome_achador' => 'Maria Silva',
            'funcao_achador' => 'Estudante',
        ];

        $created = $this->postJson('/api/v1/items', $data)
            ->assertCreated()
            ->assertJsonPath('data.nome', 'CADERNO AZUL')
            ->assertJsonPath('data.tipo_id', $this->typeId)
            ->assertJsonPath('data.latitude', -25.5861102)
            ->assertJsonPath('data.longitude', -48.5654793)
            ->json('data');

        $item = Item::findOrFail($created['id']);

        $this->putJson('/api/v1/items/'.$item->id, array_merge($data, [
            'nome' => 'Caderno verde',
            'status' => false,
        ]))
            ->assertOk()
            ->assertJsonPath('data.nome', 'CADERNO VERDE')
            ->assertJsonPath('data.status', false);

        $this->deleteJson('/api/v1/items/'.$item->id)
            ->assertNoContent();

        $this->assertSoftDeleted('item', ['id' => $item->id]);
    }

}
