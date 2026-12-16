<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentFeatureTest extends TestCase
{
    use RefreshDatabase;

    private const EQUIPMENT_API_ENDPOINT = '/api/equipment';

    private function makeEquipment(string $code = 'PC-001', string $name = 'Komputer Lama'): Equipment
    {
        $category = Category::create(['name' => 'Komputer']);

        return Equipment::create([
            'code' => $code,
            'name' => $name,
            'category_id' => $category->id,
            'status' => 'aktif',
        ]);
    }

    public function test_viewer_cannot_change_equipment_through_backend(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $equipment = $this->makeEquipment();
        $category = $equipment->category;

        // Update via PUT is forbidden and leaves data untouched.
        $this->actingAs($viewer)->put(route('equipment.update', $equipment), [
            'code' => 'PC-001',
            'name' => 'Komputer Diubah',
            'category_id' => $category->id,
            'status' => 'aktif',
        ])->assertForbidden();

        // Delete is forbidden.
        $this->actingAs($viewer)->delete(route('equipment.destroy', $equipment))->assertForbidden();

        // Create is forbidden.
        $this->actingAs($viewer)->post(route('equipment.store'), [
            'code' => 'PC-999',
            'name' => 'Komputer Baru',
            'category_id' => $category->id,
            'status' => 'aktif',
        ])->assertForbidden();

        // Create/edit pages are forbidden too.
        $this->actingAs($viewer)->get(route('equipment.create'))->assertForbidden();
        $this->actingAs($viewer)->get(route('equipment.edit', $equipment))->assertForbidden();

        $this->assertDatabaseCount('equipment', 1);
        $this->assertDatabaseHas('equipment', ['id' => $equipment->id, 'name' => 'Komputer Lama']);
    }

    public function test_duplicate_equipment_code_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Jaringan']);
        Equipment::create([
            'code' => 'NET-001',
            'name' => 'Router Lama',
            'category_id' => $category->id,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->from(route('equipment.create'))->post(route('equipment.store'), [
            'code' => 'NET-001',
            'name' => 'Router Baru',
            'category_id' => $category->id,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('equipment.create'));
        $response->assertSessionHasErrors('code');
        $this->assertDatabaseCount('equipment', 1);
    }

    public function test_equipment_can_be_updated_without_changing_code(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Proyektor']);
        $equipment = Equipment::create([
            'code' => 'PJ-001',
            'name' => 'Proyektor Lama',
            'category_id' => $category->id,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->put(route('equipment.update', $equipment), [
            'code' => 'PJ-001',
            'name' => 'Proyektor Direvisi',
            'category_id' => $category->id,
            'status' => 'nonaktif',
        ]);

        $response->assertRedirect(route('equipment.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'code' => 'PJ-001',
            'name' => 'Proyektor Direvisi',
            'status' => 'nonaktif',
        ]);
    }

    public function test_admin_can_create_and_delete_equipment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Keamanan']);

        $this->actingAs($admin)->post(route('equipment.store'), [
            'code' => 'SEC-001',
            'name' => 'Kamera CCTV',
            'category_id' => $category->id,
            'status' => 'aktif',
        ])->assertRedirect(route('equipment.index'))->assertSessionHasNoErrors();

        $equipment = Equipment::where('code', 'SEC-001')->firstOrFail();

        $this->actingAs($admin)->delete(route('equipment.destroy', $equipment))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id]);
    }

    public function test_required_fields_are_validated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('equipment.create'))->post(route('equipment.store'), [])
            ->assertRedirect(route('equipment.create'))
            ->assertSessionHasErrors(['code', 'name', 'category_id', 'status']);

        $this->assertDatabaseCount('equipment', 0);
    }

    public function test_api_requires_authentication(): void
    {
        $this->getJson(self::EQUIPMENT_API_ENDPOINT)
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);

        $this->get(self::EQUIPMENT_API_ENDPOINT)->assertUnauthorized();
    }

    public function test_authenticated_users_can_fetch_equipment_json(): void
    {
        $equipment = $this->makeEquipment('PC-002', 'Laptop');

        foreach (['admin', 'viewer'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->getJson(self::EQUIPMENT_API_ENDPOINT)
                ->assertOk()
                ->assertJsonPath('meta.total', 1)
                ->assertJsonPath('data.0.id', $equipment->id)
                ->assertJsonPath('data.0.code', 'PC-002')
                ->assertJsonPath('data.0.name', 'Laptop')
                ->assertJsonPath('data.0.category', 'Komputer')
                ->assertJsonPath('data.0.status', 'aktif');
        }
    }

    public function test_guest_is_redirected_from_equipment_pages_to_login(): void
    {
        $this->get(route('equipment.index'))->assertRedirect(route('login'));
        $this->get(route('equipment.create'))->assertRedirect(route('login'));
    }
}
