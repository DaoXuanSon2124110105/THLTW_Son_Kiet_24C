<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_index_returns_active_root_categories_with_active_children(): void
    {
        $rootSecond = Category::query()->create([
            'name' => 'Phụ Kiện Giày',
            'slug' => 'phu-kien-giay',
            'sort_order' => 2,
            'status' => true,
        ]);

        $rootFirst = Category::query()->create([
            'name' => 'Giày Thể Thao',
            'slug' => 'giay-the-thao',
            'sort_order' => 1,
            'status' => true,
        ]);

        Category::query()->create([
            'name' => 'Danh mục ẩn',
            'slug' => 'danh-muc-an',
            'sort_order' => 3,
            'status' => false,
        ]);

        Category::query()->create([
            'parent_id' => $rootFirst->id,
            'name' => 'Sneaker Cổ Cao',
            'slug' => 'sneaker-co-cao',
            'sort_order' => 2,
            'status' => true,
        ]);

        Category::query()->create([
            'parent_id' => $rootFirst->id,
            'name' => 'Sneaker Cổ Thấp',
            'slug' => 'sneaker-co-thap',
            'sort_order' => 1,
            'status' => true,
        ]);

        Category::query()->create([
            'parent_id' => $rootFirst->id,
            'name' => 'Con Ẩn',
            'slug' => 'con-an',
            'sort_order' => 3,
            'status' => false,
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $rootFirst->id)
            ->assertJsonPath('data.0.slug', 'giay-the-thao')
            ->assertJsonCount(2, 'data.0.children')
            ->assertJsonPath('data.0.children.0.slug', 'sneaker-co-thap')
            ->assertJsonPath('data.0.children.1.slug', 'sneaker-co-cao')
            ->assertJsonPath('data.1.id', $rootSecond->id);
    }

    public function test_category_show_returns_active_category_and_404_when_missing_or_inactive(): void
    {
        $category = Category::query()->create([
            'name' => 'Giày Chạy Bộ',
            'slug' => 'giay-chay-bo',
            'description' => 'Giày chạy bộ êm ái',
            'sort_order' => 1,
            'status' => true,
        ]);

        Category::query()->create([
            'name' => 'Danh mục ẩn',
            'slug' => 'an',
            'sort_order' => 2,
            'status' => false,
        ]);

        $this->getJson('/api/categories/giay-chay-bo')
            ->assertOk()
            ->assertJsonPath('data.id', $category->id)
            ->assertJsonPath('data.slug', 'giay-chay-bo')
            ->assertJsonMissingPath('data.status');

        $this->getJson('/api/categories/khong-co-that')
            ->assertNotFound();

        $this->getJson('/api/categories/an')
            ->assertNotFound();
    }

    public function test_brands_index_returns_active_brands_ordered_by_sort_order(): void
    {
        Brand::query()->create(['name' => 'Adidas', 'slug' => 'adidas', 'sort_order' => 2, 'status' => true]);
        Brand::query()->create(['name' => 'Nike', 'slug' => 'nike', 'sort_order' => 1, 'status' => true]);
        Brand::query()->create(['name' => 'Hidden Brand', 'slug' => 'hidden', 'sort_order' => 3, 'status' => false]);

        $response = $this->getJson('/api/brands');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'nike')
            ->assertJsonPath('data.1.slug', 'adidas')
            ->assertJsonMissingPath('data.0.status');
    }

    public function test_products_index_returns_paginated_active_products_12_per_page(): void
    {
        $category = Category::query()->create([
            'name' => 'Giày Thể Thao',
            'slug' => 'giay-the-thao',
            'sort_order' => 1,
            'status' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Nike',
            'slug' => 'nike',
            'sort_order' => 1,
            'status' => true,
        ]);

        for ($i = 1; $i <= 15; $i++) {
            Product::query()->create([
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'name' => "Sản phẩm {$i}",
                'slug' => "san-pham-{$i}",
                'sku' => "SKU-{$i}",
                'price' => 1000000 + $i * 10000,
                'stock_qty' => 10,
                'status' => true,
            ]);
        }

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Sản phẩm ẩn',
            'slug' => 'san-pham-an',
            'sku' => 'SKU-HIDDEN',
            'price' => 999000,
            'stock_qty' => 5,
            'status' => false,
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(12, 'data')
            ->assertJsonPath('meta.per_page', 12)
            ->assertJsonPath('meta.total', 15)
            ->assertJsonStructure(['data', 'links', 'meta']);

        $this->getJson('/api/products?page=2')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.current_page', 2);
    }
}
