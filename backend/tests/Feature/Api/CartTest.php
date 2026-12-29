<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Giỏ hàng + sửa thông tin thành viên. Bám bảng kiểm thử mục 3.7 của bài giảng P4. */
class CartTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    private function member(string $email = 'an@example.com'): User
    {
        return User::factory()->create(['email' => $email, 'role' => User::ROLE_MEMBER, 'status' => User::STATUS_ACTIVE]);
    }

    private function as(User $u): static
    {
        $this->app['auth']->forgetGuards();
        Sanctum::actingAs($u);

        return $this;
    }

    /** Sản phẩm có 2 size: 40 (còn 5, giá riêng) và 41 (còn 2). */
    private function shoe(array $attrs = []): Product
    {
        $cat = Category::query()->firstOrCreate(['slug' => 'giay'], ['name' => 'Giày', 'status' => true, 'sort_order' => 1]);
        $n = ++$this->seq;
        $p = Product::query()->create($attrs + [
            'category_id' => $cat->id, 'name' => "Giày $n", 'slug' => "giay-$n", 'sku' => "SKU$n",
            'price' => 1000000, 'sale_price' => 800000, 'stock_qty' => 7, 'status' => true,
        ]);
        ProductVariant::query()->create(['product_id' => $p->id, 'size' => '40', 'stock_qty' => 5, 'status' => true]);
        ProductVariant::query()->create(['product_id' => $p->id, 'size' => '41', 'stock_qty' => 2, 'status' => true]);

        return $p;
    }

    private function variantId(Product $p, string $size): int
    {
        return $p->variants()->where('size', $size)->value('id');
    }

    private function add(User $u, Product $p, string $size = '40', int $qty = 1)
    {
        return $this->as($u)->postJson('/api/cart/items', [
            'product_id' => $p->id, 'product_variant_id' => $this->variantId($p, $size), 'quantity' => $qty,
        ]);
    }

    public function test_public_product_list_exposes_only_active_variants_with_ids(): void
    {
        $p = $this->shoe();
        $p->variants()->where('size', '41')->update(['status' => false]);

        $res = $this->getJson('/api/products')->assertOk();
        $this->assertSame(['40'], collect($res->json('data.0.variants'))->pluck('size')->all());
        $this->assertSame($this->variantId($p, '40'), $res->json('data.0.variants.0.id'));
    }

    // ===== Phân quyền =====
    public function test_guest_gets_401_and_admin_gets_403(): void
    {
        $this->getJson('/api/cart')->assertUnauthorized();
        $this->postJson('/api/cart/items', ['product_id' => 1, 'quantity' => 1])->assertUnauthorized();
        $this->assertDatabaseCount('carts', 0);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
        $this->as($admin)->getJson('/api/cart')->assertForbidden();
    }

    public function test_empty_cart_does_not_create_a_row(): void
    {
        $this->as($this->member())->getJson('/api/cart')
            ->assertOk()->assertJsonPath('data.items', [])->assertJsonPath('data.total_quantity', 0);
        $this->assertDatabaseCount('carts', 0);
    }

    // ===== Thêm / cộng dồn =====
    public function test_add_accumulates_same_variant_and_keeps_variants_separate(): void
    {
        $m = $this->member();
        $p = $this->shoe();

        $this->add($m, $p, '40', 2)->assertCreated()->assertJsonPath('data.total_quantity', 2);
        $this->add($m, $p, '40', 2)->assertCreated()
            ->assertJsonCount(1, 'data.items')->assertJsonPath('data.items.0.quantity', 4);
        // size khác = dòng khác
        $this->add($m, $p, '41', 1)->assertCreated()->assertJsonCount(2, 'data.items');
    }

    public function test_price_uses_sale_price_and_total_is_computed_by_server(): void
    {
        $m = $this->member();
        $p = $this->shoe();

        $this->add($m, $p, '40', 3)->assertCreated()
            ->assertJsonPath('data.items.0.price', 800000)
            ->assertJsonPath('data.subtotal', 2400000)
            ->assertJsonPath('data.total_amount', 2400000);

        // đổi giá trong DB -> giỏ trả giá mới, unit_price giữ giá lúc thêm
        $p->update(['sale_price' => 700000]);
        $this->as($m)->getJson('/api/cart')->assertJsonPath('data.items.0.price', 700000);
        $this->assertDatabaseHas('cart_items', ['product_id' => $p->id, 'unit_price' => 800000]);
    }

    public function test_variant_own_price_overrides_product_price(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $p->variants()->where('size', '41')->update(['price' => 1200000]);

        $this->add($m, $p, '41', 1)->assertJsonPath('data.items.0.price', 1200000);
    }

    public function test_variant_required_when_product_has_variants(): void
    {
        $p = $this->shoe();
        $this->as($this->member())->postJson('/api/cart/items', ['product_id' => $p->id, 'quantity' => 1])
            ->assertStatus(422)
            ->assertJsonPath('errors.product_variant_id.0', 'Vui lòng chọn size/màu.');
    }

    public function test_variant_of_another_product_is_rejected(): void
    {
        $a = $this->shoe();
        $b = $this->shoe();
        $this->as($this->member())->postJson('/api/cart/items', [
            'product_id' => $a->id, 'product_variant_id' => $this->variantId($b, '40'), 'quantity' => 1,
        ])->assertNotFound();
    }

    public function test_product_without_variants_uses_product_stock(): void
    {
        $cat = Category::query()->create(['name' => 'PK', 'slug' => 'pk', 'status' => true, 'sort_order' => 1]);
        $p = Product::query()->create(['category_id' => $cat->id, 'name' => 'Tất', 'slug' => 'tat', 'price' => 50000, 'stock_qty' => 3, 'status' => true]);
        $m = $this->member();

        $this->as($m)->postJson('/api/cart/items', ['product_id' => $p->id, 'quantity' => 3])->assertCreated();
        $this->as($m)->postJson('/api/cart/items', ['product_id' => $p->id, 'quantity' => 1])->assertStatus(422)->assertJsonPath('errors.quantity.0', 'Số lượng tối đa có thể mua là 3.');
        $this->as($m)->postJson('/api/cart/items', ['product_id' => $p->id, 'product_variant_id' => 1, 'quantity' => 1])->assertStatus(422);
    }

    // ===== Tồn kho / trạng thái =====
    public function test_cannot_exceed_variant_stock_even_by_accumulating(): void
    {
        $m = $this->member();
        $p = $this->shoe();

        $this->add($m, $p, '41', 3)->assertStatus(422)->assertJsonPath('errors.quantity.0', 'Số lượng tối đa có thể mua là 2.');
        $this->add($m, $p, '41', 2)->assertCreated();
        $this->add($m, $p, '41', 1)->assertStatus(422); // 2 + 1 > 2
        $this->assertSame(2, (int) $m->cart->items()->first()->quantity);
    }

    public function test_hidden_or_deleted_product_gives_404(): void
    {
        $m = $this->member();
        $hidden = $this->shoe(['status' => false]);
        $this->add($m, $hidden)->assertNotFound();

        $gone = $this->shoe();
        $gone->delete();
        $this->add($m, $gone)->assertNotFound();
    }

    public function test_hidden_variant_gives_404(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $p->variants()->where('size', '40')->update(['status' => false]);
        $this->add($m, $p, '40')->assertNotFound();
    }

    public function test_quantity_validation(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        foreach ([0, -1, 101, 'abc', null] as $bad) {
            $this->as($m)->postJson('/api/cart/items', ['product_id' => $p->id, 'product_variant_id' => $this->variantId($p, '40'), 'quantity' => $bad])
                ->assertStatus(422)->assertJsonValidationErrors(['quantity']);
        }
    }

    // ===== Sửa số lượng =====
    public function test_update_quantity_and_rejects_over_stock(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $id = $this->add($m, $p, '40', 1)->json('data.items.0.id');

        $this->as($m)->putJson("/api/cart/items/$id", ['quantity' => 5])->assertOk()->assertJsonPath('data.items.0.quantity', 5);
        $this->as($m)->putJson("/api/cart/items/$id", ['quantity' => 6])->assertStatus(422);
        $this->assertSame(5, (int) $m->cart->items()->first()->quantity);
    }

    public function test_update_cannot_change_product_or_variant(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $id = $this->add($m, $p)->json('data.items.0.id');

        $this->as($m)->putJson("/api/cart/items/$id", ['product_id' => 99, 'quantity' => 1])->assertStatus(422)->assertJsonValidationErrors(['product_id']);
        $this->as($m)->putJson("/api/cart/items/$id", ['product_variant_id' => 99, 'quantity' => 1])->assertStatus(422);
    }

    public function test_cannot_touch_another_members_cart_item(): void
    {
        $a = $this->member('a@example.com');
        $b = $this->member('b@example.com');
        $p = $this->shoe();
        $id = $this->add($a, $p)->json('data.items.0.id');
        $this->add($b, $p)->assertCreated(); // b có giỏ riêng

        $this->as($b)->putJson("/api/cart/items/$id", ['quantity' => 2])->assertNotFound();
        $this->as($b)->deleteJson("/api/cart/items/$id")->assertNotFound();
        $this->as($b)->deleteJson('/api/cart/items', ['ids' => [$id]])->assertOk();
        $this->assertDatabaseHas('cart_items', ['id' => $id]); // vẫn còn của a

        // người chưa từng có giỏ
        $c = $this->member('c@example.com');
        $this->as($c)->putJson("/api/cart/items/$id", ['quantity' => 1])->assertNotFound();
    }

    // ===== Xóa =====
    public function test_delete_one_many_and_all(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $q = $this->shoe();
        $i1 = $this->add($m, $p, '40')->json('data.items.0.id');
        $i2 = $this->add($m, $p, '41')->json('data.items.1.id');
        $i3 = $this->add($m, $q, '40')->json('data.items.2.id');

        $this->as($m)->deleteJson("/api/cart/items/$i1")->assertOk()->assertJsonCount(2, 'data.items');
        $this->as($m)->deleteJson('/api/cart/items', ['ids' => [$i2, $i3]])->assertOk()->assertJsonCount(0, 'data.items');

        $this->add($m, $p, '40');
        $this->as($m)->deleteJson('/api/cart')->assertOk();
        $this->assertSame(0, $m->cart->items()->count());
    }

    public function test_delete_many_validates_ids(): void
    {
        $m = $this->member();
        $this->add($m, $this->shoe());
        $this->as($m)->deleteJson('/api/cart/items', [])->assertStatus(422)->assertJsonValidationErrors(['ids']);
        $this->as($m)->deleteJson('/api/cart/items', ['ids' => []])->assertStatus(422);
        $this->as($m)->deleteJson('/api/cart/items', ['ids' => ['x']])->assertStatus(422);
    }

    // ===== Giỏ có sản phẩm bị ẩn / xóa mềm =====
    public function test_item_of_deleted_product_is_flagged_unavailable_not_500(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $id = $this->add($m, $p)->json('data.items.0.id');
        $p->delete();

        $this->as($m)->getJson('/api/cart')->assertOk()->assertJsonPath('data.items.0.available', false);
        $this->as($m)->putJson("/api/cart/items/$id", ['quantity' => 1])->assertStatus(422);
        $this->as($m)->deleteJson("/api/cart/items/$id")->assertOk();
    }

    public function test_item_flagged_unavailable_when_stock_dropped(): void
    {
        $m = $this->member();
        $p = $this->shoe();
        $this->add($m, $p, '40', 4);
        $p->variants()->where('size', '40')->update(['stock_qty' => 1]);

        $this->as($m)->getJson('/api/cart')->assertJsonPath('data.items.0.available', false)->assertJsonPath('data.items.0.stock', 1);
    }

    // ===== Mã khuyến mãi =====
    private function promo(array $attrs = []): Promotion
    {
        return Promotion::query()->create($attrs + [
            'code' => 'GIAM10', 'name' => 'Giảm 10%', 'discount_type' => 'percent', 'discount_value' => 10,
            'max_discount_amount' => 250000, 'min_order_amount' => 500000, 'usage_limit' => 10, 'used_count' => 0,
            'per_user_limit' => 2, 'starts_at' => now()->subDay(), 'expires_at' => now()->addMonth(), 'status' => true,
        ]);
    }

    public function test_apply_percent_promotion_with_cap(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 1000000]);
        $this->promo();

        $this->add($m, $p, '40', 2); // 2.000.000 -> 10% = 200.000
        $this->as($m)->postJson('/api/cart/promotion', ['code' => ' giam10 '])->assertOk()
            ->assertJsonPath('data.promotion.code', 'GIAM10')
            ->assertJsonPath('data.discount_amount', 200000)
            ->assertJsonPath('data.total_amount', 1800000);

        $this->add($m, $p, '40', 3); // 5.000.000 -> 10% = 500.000, chặn ở 250.000
        $this->as($m)->getJson('/api/cart')->assertJsonPath('data.discount_amount', 250000);
    }

    public function test_apply_fixed_promotion_never_makes_total_negative(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 100000]);
        $this->promo(['code' => 'BIG', 'discount_type' => 'fixed', 'discount_value' => 999999, 'min_order_amount' => 0, 'max_discount_amount' => null]);
        $this->add($m, $p);
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'BIG'])->assertOk()->assertJsonPath('data.total_amount', 0);
    }

    public function test_invalid_promotions_are_rejected(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 1000000]);
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertStatus(422); // giỏ trống

        $this->add($m, $p);
        $this->as($m)->postJson('/api/cart/promotion', [])->assertStatus(422)->assertJsonValidationErrors(['code']);
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'KHONGCO'])->assertStatus(422);

        $cases = [
            'HETHAN' => ['expires_at' => now()->subMinute()],
            'CHUABD' => ['starts_at' => now()->addDay()],
            'HETLUOT' => ['usage_limit' => 5, 'used_count' => 5],
            'TAMKHOA' => ['status' => false],
            'MINCAO' => ['min_order_amount' => 5000000],
        ];
        foreach ($cases as $code => $attrs) {
            $this->promo($attrs + ['code' => $code]);
            $this->as($m)->postJson('/api/cart/promotion', ['code' => $code])->assertStatus(422);
        }
        $this->assertNull($m->cart->fresh()->promotion_id);
    }

    public function test_per_user_limit_counts_only_non_cancelled_orders(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 1000000]);
        $promo = $this->promo(['per_user_limit' => 1]);
        $this->add($m, $p);

        $mk = fn (string $code, string $status) => \App\Models\Order::query()->create([
            'order_code' => $code, 'user_id' => $m->id, 'promotion_id' => $promo->id, 'customer_name' => 'An',
            'customer_phone' => '0900000000', 'shipping_address' => 'HCM', 'status' => $status,
            'subtotal' => 1, 'total_amount' => 1,
        ]);
        $mk('DH1', 'cancelled');
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertOk(); // đơn hủy không tính

        $mk('DH2', 'pending');
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertStatus(422);
    }

    public function test_promotion_goes_inactive_when_subtotal_drops_below_minimum(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 300000]);
        $this->promo();
        $id = $this->add($m, $p, '40', 2)->json('data.items.0.id'); // 600.000 >= 500.000
        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertOk()->assertJsonPath('data.discount_amount', 60000);

        $this->as($m)->putJson("/api/cart/items/$id", ['quantity' => 1])->assertOk()
            ->assertJsonPath('data.promotion.valid', false)->assertJsonPath('data.discount_amount', 0)
            ->assertJsonPath('data.total_amount', 300000);
    }

    public function test_remove_promotion_and_clear_cart_resets_it(): void
    {
        $m = $this->member();
        $p = $this->shoe(['sale_price' => null, 'price' => 1000000]);
        $this->promo();
        $this->add($m, $p);

        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertOk();
        $this->as($m)->deleteJson('/api/cart/promotion')->assertOk()->assertJsonPath('data.promotion', null);

        $this->as($m)->postJson('/api/cart/promotion', ['code' => 'GIAM10'])->assertOk();
        $this->as($m)->deleteJson('/api/cart')->assertOk();
        $this->assertNull($m->cart->fresh()->promotion_id);
    }

    // ===== Sửa thông tin thành viên =====
    public function test_update_profile_changes_only_allowed_fields(): void
    {
        $m = $this->member();
        $this->as($m)->putJson('/api/auth/profile', [
            'name' => 'Nguyễn Văn B', 'phone' => '0912 345 678', 'address' => '12 Lê Lợi, Q1',
            // các trường nguy hiểm phải bị bỏ qua
            'email' => 'hack@example.com', 'role' => 'admin', 'status' => 'locked', 'password' => 'hacked1',
        ])->assertOk()->assertJsonPath('member.name', 'Nguyễn Văn B')->assertJsonPath('member.phone', '0912 345 678');

        $m->refresh();
        $this->assertSame('an@example.com', $m->email);
        $this->assertSame(User::ROLE_MEMBER, $m->role);
        $this->assertSame(User::STATUS_ACTIVE, $m->status);
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('hacked1', $m->password));
    }

    public function test_update_profile_partial_and_clear_optional_fields(): void
    {
        $m = $this->member();
        $name = $m->name;
        $m->update(['phone' => '0912345678', 'address' => 'Cũ']);

        $this->as($m)->putJson('/api/auth/profile', ['address' => null])->assertOk();
        $m->refresh();
        $this->assertNull($m->address);
        $this->assertSame('0912345678', $m->phone); // không gửi -> giữ nguyên
        $this->assertSame($name, $m->name);
    }

    public function test_update_profile_validation_and_auth(): void
    {
        $this->putJson('/api/auth/profile', ['name' => 'X'])->assertUnauthorized();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]);
        $this->as($admin)->putJson('/api/auth/profile', ['name' => 'X'])->assertForbidden();

        $m = $this->member();
        $this->as($m)->putJson('/api/auth/profile', ['name' => ''])->assertStatus(422)->assertJsonValidationErrors(['name']);
        $this->as($m)->putJson('/api/auth/profile', ['phone' => 'abc'])->assertStatus(422)->assertJsonValidationErrors(['phone']);
        $this->as($m)->putJson('/api/auth/profile', ['name' => str_repeat('a', 256)])->assertStatus(422);
    }
}
