<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\SiteSetting;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShoeStoreSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'Quản trị viên Sơn Kiệt',
            'email' => 'admin@shoeshop.vn',
            'phone' => '0901234567',
            'address' => '123 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        $member1 = User::query()->create([
            'name' => 'Đào Xuân Sơn',
            'email' => 'son@shoeshop.vn',
            'phone' => '0912345678',
            'address' => '45 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MEMBER,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        User::query()->create([
            'name' => 'Nguyễn Lương Kiệt',
            'email' => 'kiet@shoeshop.vn',
            'phone' => '0987654321',
            'address' => '88 Cách Mạng Tháng 8, Quận 3, TP. Hồ Chí Minh',
            'password' => Hash::make('password'),
            'role' => User::ROLE_MEMBER,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);

        SiteSetting::query()->create([
            'site_name' => 'Sơn Kiệt Footwear',
            'tagline' => 'Giày dép chính hãng – Nâng niu từng bước chân',
            'email' => 'contact@shoeshop.vn',
            'phone' => '0901234567',
            'hotline' => '1900 6868',
            'address' => '123 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
            'working_hours' => '08:30 - 21:30 (Thứ 2 - Chủ Nhật)',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'tiktok_url' => 'https://tiktok.com',
            'meta_title' => 'Sơn Kiệt Footwear - Cửa hàng giày dép chính hãng',
            'meta_description' => 'Chuyên cung cấp giày thể thao, giày chạy bộ, giày tây và dép sandal chính hãng.',
            'meta_keywords' => 'giày thể thao, sneaker, giày chạy bộ, sandal, dép chính hãng',
            'footer_text' => '© 2026 Sơn Kiệt Footwear. All rights reserved.',
            'updated_by' => $admin->id,
        ]);

        $categories = [
            'sneaker' => Category::query()->create([
                'name' => 'Giày Thể Thao',
                'slug' => 'giay-the-thao',
                'description' => 'Sneaker năng động, phù hợp đi học, đi làm và dạo phố.',
                'sort_order' => 1,
                'is_featured' => true,
                'status' => true,
            ]),
            'running' => Category::query()->create([
                'name' => 'Giày Chạy Bộ',
                'slug' => 'giay-chay-bo',
                'description' => 'Giày chạy bộ êm ái, thoáng khí, trợ lực tốt.',
                'sort_order' => 2,
                'is_featured' => true,
                'status' => true,
            ]),
            'loafer' => Category::query()->create([
                'name' => 'Giày Tây & Loafer',
                'slug' => 'giay-tay-loafer',
                'description' => 'Giày da lịch lãm cho công sở và sự kiện.',
                'sort_order' => 3,
                'is_featured' => true,
                'status' => true,
            ]),
            'sandal' => Category::query()->create([
                'name' => 'Sandal & Dép',
                'slug' => 'sandal-dep',
                'description' => 'Sandal và dép quai ngang thoải mái hằng ngày.',
                'sort_order' => 4,
                'is_featured' => true,
                'status' => true,
            ]),
            'accessories' => Category::query()->create([
                'name' => 'Phụ Kiện Giày',
                'slug' => 'phu-kien-giay',
                'description' => 'Vớ, dây giày, dung dịch vệ sinh và lót giày.',
                'sort_order' => 5,
                'is_featured' => false,
                'status' => true,
            ]),
        ];

        $brands = [
            'nike' => Brand::query()->create(['name' => 'Nike', 'slug' => 'nike', 'sort_order' => 1, 'status' => true]),
            'adidas' => Brand::query()->create(['name' => 'Adidas', 'slug' => 'adidas', 'sort_order' => 2, 'status' => true]),
            'new_balance' => Brand::query()->create(['name' => 'New Balance', 'slug' => 'new-balance', 'sort_order' => 3, 'status' => true]),
            'converse' => Brand::query()->create(['name' => 'Converse', 'slug' => 'converse', 'sort_order' => 4, 'status' => true]),
            'bitis' => Brand::query()->create(['name' => "Biti's Hunter", 'slug' => 'bitis-hunter', 'sort_order' => 5, 'status' => true]),
            'crocs' => Brand::query()->create(['name' => 'Crocs', 'slug' => 'crocs', 'sort_order' => 6, 'status' => true]),
        ];

        $productsData = [
            [
                'category_id' => $categories['sneaker']->id,
                'brand_id' => $brands['nike']->id,
                'name' => 'Nike Air Force 1 Low Trắng',
                'slug' => 'nike-air-force-1-low-trang',
                'sku' => 'NK-AF1-WHT',
                'price' => 2950000,
                'sale_price' => 2690000,
                'sold_count' => 42,
                'gender' => 'unisex',
                'material' => 'Da tổng hợp cao cấp',
                'is_featured' => true,
                'short_description' => 'Mẫu sneaker huyền thoại phối màu trắng tinh tế dễ phối đồ.',
                'description' => 'Nike Air Force 1 Low sử dụng bộ đệm Air êm ái, thân giày da bền bỉ và đế cao su chống trượt.',
                'color' => 'Trắng',
                'color_hex' => '#FFFFFF',
                'sizes' => ['38' => 6, '39' => 8, '40' => 10, '41' => 8, '42' => 5],
            ],
            [
                'category_id' => $categories['running']->id,
                'brand_id' => $brands['adidas']->id,
                'name' => 'Adidas Ultraboost Light Đen',
                'slug' => 'adidas-ultraboost-light-den',
                'sku' => 'AD-UB-BLK',
                'price' => 4200000,
                'sale_price' => 3790000,
                'sold_count' => 28,
                'gender' => 'unisex',
                'material' => 'Vải dệt Primeknit+',
                'is_featured' => true,
                'short_description' => 'Giày chạy bộ siêu nhẹ với đế Boost hoàn trả năng lượng tối ưu.',
                'description' => 'Thiết kế ôm chân thoáng khí, đế ngoài cao su Continental bám đường vượt trội.',
                'color' => 'Đen',
                'color_hex' => '#111111',
                'sizes' => ['39' => 5, '40' => 7, '41' => 6, '42' => 4],
            ],
            [
                'category_id' => $categories['sneaker']->id,
                'brand_id' => $brands['new_balance']->id,
                'name' => 'New Balance 530 Trắng Xám',
                'slug' => 'new-balance-530-trang-xam',
                'sku' => 'NB-530-GRY',
                'price' => 2650000,
                'sale_price' => null,
                'sold_count' => 35,
                'gender' => 'unisex',
                'material' => 'Lưới mesh & da tổng hợp',
                'is_featured' => true,
                'short_description' => 'Phong cách retro running nhẹ nhàng, thoáng mát cả ngày.',
                'description' => 'Trang bị công nghệ đệm ABZORB hấp thụ xung chấn hiệu quả.',
                'color' => 'Trắng Xám',
                'color_hex' => '#D1D5DB',
                'sizes' => ['37' => 4, '38' => 6, '39' => 8, '40' => 6, '41' => 4],
            ],
            [
                'category_id' => $categories['sneaker']->id,
                'brand_id' => $brands['converse']->id,
                'name' => 'Converse Chuck 70 High Đen',
                'slug' => 'converse-chuck-70-high-den',
                'sku' => 'CV-C70-BLK',
                'price' => 1950000,
                'sale_price' => 1750000,
                'sold_count' => 30,
                'gender' => 'unisex',
                'material' => 'Vải canvas 12oz',
                'is_featured' => false,
                'short_description' => 'Giày cổ cao kinh điển với phần đế ngà dày dặn.',
                'description' => 'Lót giày OrthoLite êm chân, phù hợp nhiều phong cách thời trang.',
                'color' => 'Đen',
                'color_hex' => '#1F2937',
                'sizes' => ['38' => 5, '39' => 6, '40' => 6, '41' => 5],
            ],
            [
                'category_id' => $categories['running']->id,
                'brand_id' => $brands['bitis']->id,
                'name' => "Biti's Hunter X LiteDash Xanh Navy",
                'slug' => 'bitis-hunter-x-litedash-xanh-navy',
                'sku' => 'BT-HX-NVY',
                'price' => 1150000,
                'sale_price' => 990000,
                'sold_count' => 55,
                'gender' => 'men',
                'material' => 'LiteKnit thoáng khí',
                'is_featured' => true,
                'short_description' => 'Giày thể thao Việt Nam bền nhẹ, đệm đế Phylon êm ái.',
                'description' => 'Phù hợp chạy bộ nhẹ, tập gym và đi lại hằng ngày.',
                'color' => 'Xanh Navy',
                'color_hex' => '#1E3A8A',
                'sizes' => ['39' => 8, '40' => 10, '41' => 10, '42' => 7],
            ],
            [
                'category_id' => $categories['sandal']->id,
                'brand_id' => $brands['crocs']->id,
                'name' => 'Crocs Classic Clog Kem',
                'slug' => 'crocs-classic-clog-kem',
                'sku' => 'CR-CLG-CRM',
                'price' => 1490000,
                'sale_price' => 1290000,
                'sold_count' => 48,
                'gender' => 'unisex',
                'material' => 'Nhựa Croslite siêu nhẹ',
                'is_featured' => true,
                'short_description' => 'Dép sục chống nước, dễ vệ sinh và thoải mái suốt ngày.',
                'description' => 'Có lỗ thoáng khí hỗ trợ gắn Jibbitz cá tính.',
                'color' => 'Kem',
                'color_hex' => '#F3E8D2',
                'sizes' => ['37' => 5, '38' => 6, '39' => 7, '40' => 6, '41' => 5],
            ],
        ];

        $createdProducts = [];
        $stockReceiptItems = [];
        $totalReceiptQty = 0;
        $totalReceiptAmount = 0;

        foreach ($productsData as $item) {
            $sizes = $item['sizes'];
            $color = $item['color'];
            $colorHex = $item['color_hex'];
            unset($item['sizes'], $item['color'], $item['color_hex']);

            $totalStock = array_sum($sizes);
            $item['stock_qty'] = $totalStock;
            $item['thumbnail'] = 'images/products/'.$item['slug'].'.jpg';

            $product = Product::query()->create($item);
            $createdProducts[] = $product;

            ProductImage::query()->create([
                'product_id' => $product->id,
                'image_path' => $product->thumbnail,
                'alt_text' => $product->name,
                'sort_order' => 1,
                'is_primary' => true,
            ]);

            foreach ($sizes as $size => $qty) {
                $variant = ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'size' => (string) $size,
                    'color' => $color,
                    'color_hex' => $colorHex,
                    'sku' => $product->sku.'-'.$size,
                    'stock_qty' => $qty,
                    'status' => true,
                ]);

                $unitCost = round((float) $product->price * 0.65, 2);
                $lineCost = $unitCost * $qty;
                $totalReceiptQty += $qty;
                $totalReceiptAmount += $lineCost;

                $stockReceiptItems[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'total_cost' => $lineCost,
                    'stock_before' => 0,
                    'stock_after' => $qty,
                ];
            }
        }

        $importTransaction = StockTransaction::query()->create([
            'code' => 'PN20261201001',
            'type' => StockTransaction::TYPE_IMPORT,
            'reason' => 'purchase',
            'supplier_name' => 'Công ty Phân phối Giày Chính Hãng VN',
            'note' => 'Nhập kho đầu kỳ toàn bộ sản phẩm giày dép',
            'total_quantity' => $totalReceiptQty,
            'total_amount' => $totalReceiptAmount,
            'created_by' => $admin->id,
            'transaction_at' => now(),
        ]);

        foreach ($stockReceiptItems as $row) {
            StockTransactionItem::query()->create(array_merge($row, [
                'stock_transaction_id' => $importTransaction->id,
            ]));
        }

        $promo = Promotion::query()->create([
            'code' => 'GIAM10',
            'name' => 'Giảm 10% đơn từ 500K',
            'description' => 'Áp dụng cho đơn hàng giày dép từ 500.000đ, giảm tối đa 250.000đ.',
            'discount_type' => Promotion::TYPE_PERCENT,
            'discount_value' => 10,
            'max_discount_amount' => 250000,
            'min_order_amount' => 500000,
            'usage_limit' => 200,
            'used_count' => 1,
            'per_user_limit' => 2,
            'starts_at' => now()->subDays(5),
            'expires_at' => now()->addMonths(3),
            'status' => true,
        ]);

        Promotion::query()->create([
            'code' => 'GIAM100K',
            'name' => 'Giảm trực tiếp 100.000đ',
            'description' => 'Áp dụng cho đơn hàng từ 1.500.000đ trở lên.',
            'discount_type' => Promotion::TYPE_FIXED,
            'discount_value' => 100000,
            'max_discount_amount' => null,
            'min_order_amount' => 1500000,
            'usage_limit' => 100,
            'used_count' => 0,
            'per_user_limit' => 1,
            'starts_at' => now()->subDays(2),
            'expires_at' => now()->addMonths(2),
            'status' => true,
        ]);

        $firstProduct = $createdProducts[0];
        $firstVariant = $firstProduct->variants()->where('size', '40')->first();
        $unitPrice = (float) $firstProduct->effectivePrice();
        $subtotal = $unitPrice;
        $discount = $promo->calculateDiscount($subtotal);
        $totalAmount = $subtotal - $discount;

        $order = Order::query()->create([
            'order_code' => 'ORD20261201001',
            'user_id' => $member1->id,
            'promotion_id' => $promo->id,
            'promotion_code' => $promo->code,
            'customer_name' => $member1->name,
            'customer_email' => $member1->email,
            'customer_phone' => $member1->phone,
            'shipping_address' => $member1->address,
            'note' => 'Giao hàng giờ hành chính',
            'payment_method' => 'cod',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_PENDING,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'shipping_fee' => 0,
            'total_amount' => $totalAmount,
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $firstProduct->id,
            'product_variant_id' => $firstVariant?->id,
            'product_name' => $firstProduct->name,
            'product_sku' => $firstVariant?->sku ?? $firstProduct->sku,
            'product_thumbnail' => $firstProduct->thumbnail,
            'size' => $firstVariant?->size,
            'color' => $firstVariant?->color,
            'unit_price' => $unitPrice,
            'quantity' => 1,
            'total_price' => $unitPrice,
        ]);

        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'from_status' => null,
            'to_status' => Order::STATUS_PENDING,
            'note' => 'Khách hàng đặt đơn hàng mới',
            'changed_by' => $member1->id,
            'created_at' => now(),
        ]);

        $postCatTips = PostCategory::query()->create([
            'name' => 'Mẹo chọn & bảo quản giày',
            'slug' => 'meo-chon-bao-quan-giay',
            'description' => 'Hướng dẫn đo size chân, vệ sinh và bảo quản giày đúng cách.',
            'sort_order' => 1,
            'status' => true,
        ]);

        $postCatNews = PostCategory::query()->create([
            'name' => 'Xu hướng Sneaker',
            'slug' => 'xu-huong-sneaker',
            'description' => 'Tin tức và xu hướng giày dép mới nhất.',
            'sort_order' => 2,
            'status' => true,
        ]);

        Post::query()->create([
            'post_category_id' => $postCatTips->id,
            'author_id' => $admin->id,
            'title' => 'Cách đo size chân chọn giày chuẩn không cần thử',
            'slug' => 'cach-do-size-chan-chon-giay-chuan',
            'thumbnail' => 'images/posts/huong-dan-do-size.jpg',
            'excerpt' => 'Chỉ với tờ giấy A4 và cây thước, bạn có thể chọn đúng size giày EU/US chuẩn xác.',
            'content' => '<p>Đặt bàn chân lên tờ giấy trắng, đánh dấu điểm gót chân và đầu ngón chân dài nhất, sau đó đo chiều dài (cm) và đối chiếu bảng quy đổi size giày.</p>',
            'status' => true,
            'published_at' => now()->subDays(2),
            'views_count' => 125,
        ]);

        Post::query()->create([
            'post_category_id' => $postCatTips->id,
            'author_id' => $admin->id,
            'title' => '5 bước vệ sinh giày sneaker trắng tại nhà sạch như mới',
            'slug' => '5-buoc-ve-sinh-giay-sneaker-trang',
            'thumbnail' => 'images/posts/ve-sinh-sneaker.jpg',
            'excerpt' => 'Giữ đôi sneaker trắng của bạn luôn sạch đẹp mà không bị ố vàng.',
            'content' => '<p>Tháo dây giày và lót giày, dùng bàn chải lông mềm cùng dung dịch chuyên dụng chà nhẹ và phơi nơi thoáng mát tránh nắng gắt.</p>',
            'status' => true,
            'published_at' => now()->subDay(),
            'views_count' => 84,
        ]);

        Post::query()->create([
            'post_category_id' => $postCatNews->id,
            'author_id' => $admin->id,
            'title' => 'Top mẫu giày chạy bộ êm ái đáng mua nhất 2026',
            'slug' => 'top-giay-chay-bo-dang-mua-2026',
            'thumbnail' => 'images/posts/top-giay-chay-bo.jpg',
            'excerpt' => 'Điểm danh những đôi giày chạy bộ hỗ trợ tốt cho cả người mới lẫn runner lâu năm.',
            'content' => '<p>Adidas Ultraboost Light và Biti\'s Hunter X LiteDash là những lựa chọn nổi bật nhờ độ êm và thoáng khí.</p>',
            'status' => true,
            'published_at' => now(),
            'views_count' => 60,
        ]);

        Page::query()->create([
            'title' => 'Giới thiệu cửa hàng',
            'slug' => 'gioi-thieu',
            'content' => '<p>Sơn Kiệt Footwear chuyên cung cấp các dòng giày thể thao, giày chạy bộ và sandal chính hãng với chính sách bảo hành minh bạch.</p>',
            'sort_order' => 1,
            'status' => true,
        ]);

        Page::query()->create([
            'title' => 'Chính sách đổi trả & bảo hành',
            'slug' => 'chinh-sach-doi-tra',
            'content' => '<p>Hỗ trợ đổi size miễn phí trong vòng 7 ngày kể từ ngày nhận hàng nếu sản phẩm còn nguyên tem mác và chưa qua sử dụng ngoài trời.</p>',
            'sort_order' => 2,
            'status' => true,
        ]);

        Page::query()->create([
            'title' => 'Hướng dẫn mua hàng & chọn size',
            'slug' => 'huong-dan-mua-hang',
            'content' => '<p>Chọn mẫu giày, chọn size phù hợp, thêm vào giỏ hàng và điền thông tin giao hàng để hoàn tất đặt đơn.</p>',
            'sort_order' => 3,
            'status' => true,
        ]);

        Menu::query()->create(['name' => 'Trang chủ', 'link' => '/', 'type' => 'custom', 'position' => 'header', 'sort_order' => 1, 'status' => true]);
        Menu::query()->create(['name' => 'Sản phẩm', 'link' => '/san-pham', 'type' => 'custom', 'position' => 'header', 'sort_order' => 2, 'status' => true]);
        Menu::query()->create(['name' => 'Bài viết', 'link' => '/bai-viet', 'type' => 'custom', 'position' => 'header', 'sort_order' => 3, 'status' => true]);
        Menu::query()->create(['name' => 'Giới thiệu', 'link' => '/trang/gioi-thieu', 'type' => 'page', 'position' => 'header', 'sort_order' => 4, 'status' => true]);
        Menu::query()->create(['name' => 'Liên hệ', 'link' => '/lien-he', 'type' => 'custom', 'position' => 'header', 'sort_order' => 5, 'status' => true]);

        Menu::query()->create(['name' => 'Chính sách đổi trả', 'link' => '/trang/chinh-sach-doi-tra', 'type' => 'page', 'position' => 'footer', 'sort_order' => 1, 'status' => true]);
        Menu::query()->create(['name' => 'Hướng dẫn mua hàng', 'link' => '/trang/huong-dan-mua-hang', 'type' => 'page', 'position' => 'footer', 'sort_order' => 2, 'status' => true]);

        Banner::query()->create([
            'title' => 'Bộ Sưu Tập Sneaker Mới 2026',
            'subtitle' => 'Giảm ngay 10% khi nhập mã GIAM10',
            'image' => 'images/banners/banner-sneaker-2026.jpg',
            'link' => '/san-pham',
            'position' => 'home_slider',
            'sort_order' => 1,
            'status' => true,
        ]);

        Banner::query()->create([
            'title' => 'Chạy Bộ Êm Ái – Bứt Phá Mọi Giới Hạn',
            'subtitle' => 'Ưu đãi giày chạy bộ chính hãng',
            'image' => 'images/banners/banner-running.jpg',
            'link' => '/san-pham?category=giay-chay-bo',
            'position' => 'home_slider',
            'sort_order' => 2,
            'status' => true,
        ]);

        Contact::query()->create([
            'user_id' => $member1->id,
            'name' => $member1->name,
            'email' => $member1->email,
            'phone' => $member1->phone,
            'subject' => 'Hỏi về thời gian đổi size giày',
            'message' => 'Cho mình hỏi nếu mang hơi chật thì shop có hỗ trợ đổi sang size 41 trong 7 ngày không ạ?',
            'status' => Contact::STATUS_NEW,
        ]);
    }
}
