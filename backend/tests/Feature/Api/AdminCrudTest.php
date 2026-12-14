<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsRole(string $role): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => $role, 'status' => User::STATUS_ACTIVE]));
    }

    public function test_guest_and_member_cannot_write(): void
    {
        $this->postJson('/api/admin/brands', [])->assertUnauthorized();

        $this->actingAsRole(User::ROLE_MEMBER);
        $this->postJson('/api/admin/brands', [])->assertForbidden();
    }

    public function test_admin_crud_flow_and_delete_guards(): void
    {
        $this->actingAsRole(User::ROLE_ADMIN);

        $this->postJson('/api/admin/brands', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'slug']);

        $brand = $this->postJson('/api/admin/brands', ['name' => 'Nike', 'slug' => 'nike'])->assertCreated()->json('data.id');
        $category = $this->postJson('/api/admin/categories', ['name' => 'Sneaker', 'slug' => 'sneaker'])->assertCreated()->json('data.id');

        $this->patchJson("/api/admin/brands/{$brand}", ['slug' => 'nike'])->assertOk();
        $this->patchJson("/api/admin/categories/{$category}", ['parent_id' => $category])->assertJsonValidationErrors('parent_id');

        $data = ['category_id' => $category, 'brand_id' => $brand, 'name' => 'Air', 'slug' => 'air', 'price' => 1000, 'sale_price' => 900];
        $product = $this->postJson('/api/admin/products', $data)->assertCreated()
            ->assertJsonPath('data.stock_qty', 0)->json('data.id');

        $this->patchJson("/api/admin/products/{$product}", ['price' => 800])->assertJsonValidationErrors('sale_price');
        $this->patchJson("/api/admin/products/{$product}", ['name' => 'Air 2'])->assertOk()->assertJsonPath('data.name', 'Air 2');
        $this->getJson('/api/admin/products')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/admin/products/{$product}")->assertOk();

        $this->deleteJson("/api/admin/brands/{$brand}")->assertStatus(409);
        $this->deleteJson("/api/admin/categories/{$category}")->assertStatus(409);
        $this->deleteJson("/api/admin/products/{$product}")->assertNoContent();
        $this->deleteJson("/api/admin/brands/{$brand}")->assertNoContent();
        $this->deleteJson("/api/admin/categories/{$category}")->assertNoContent();
    }
}
