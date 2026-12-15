<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_soft_delete_list_trashed_and_restore(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]));

        $brand = Brand::create(['name' => 'Nike', 'slug' => 'nike']);
        $category = Category::create(['name' => 'Sneaker', 'slug' => 'sneaker']);
        $product = Product::create(['category_id' => $category->id, 'brand_id' => $brand->id, 'name' => 'Air', 'slug' => 'air', 'price' => 1000]);

        $this->deleteJson("/api/admin/products/{$product->id}")->assertNoContent();
        $this->assertSoftDeleted($product);
        $this->getJson('/api/products')->assertJsonCount(0, 'data');
        $this->getJson('/api/admin/products')->assertJsonCount(0, 'data');
        $this->getJson('/api/admin/products/trashed')->assertOk()->assertJsonPath('data.0.id', $product->id);

        // danh mục bị xóa mềm thì không được khôi phục sản phẩm, cũng không được gán sản phẩm mới
        $this->deleteJson("/api/admin/categories/{$category->id}")->assertNoContent();
        $this->patchJson("/api/admin/products/{$product->id}/restore")->assertStatus(409);
        $this->postJson('/api/admin/products', ['category_id' => $category->id, 'name' => 'B', 'slug' => 'b', 'price' => 1])
            ->assertJsonValidationErrors('category_id');
        $this->getJson('/api/admin/categories/trashed')->assertOk()->assertJsonCount(1, 'data');

        $this->patchJson("/api/admin/categories/{$category->id}/restore")->assertOk();
        $this->patchJson("/api/admin/products/{$product->id}/restore")->assertOk();
        $this->assertNotSoftDeleted($product);

        // bản ghi chưa bị xóa thì không có gì để khôi phục
        $this->patchJson("/api/admin/products/{$product->id}/restore")->assertNotFound();

        $this->deleteJson("/api/admin/products/{$product->id}")->assertNoContent();
        $this->deleteJson("/api/admin/brands/{$brand->id}")->assertNoContent();
        $this->getJson('/api/admin/brands/trashed')->assertOk()->assertJsonCount(1, 'data');
        $this->patchJson("/api/admin/brands/{$brand->id}/restore")->assertOk();
    }
}
