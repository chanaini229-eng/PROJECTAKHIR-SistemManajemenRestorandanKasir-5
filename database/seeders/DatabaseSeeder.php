<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database hanya untuk akun role Pelanggan
     */
    public function run(): void
    {
        // 0. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@rasakita.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081122334455',
                'address' => 'Kantor Pusat Restoran RasaKita',
            ]
        );

        // 1. Akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@rasakita.com'],
            [
                'name' => 'Sinta (Kasir)',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081355667788',
                'address' => 'Kasir Utama Restoran RasaKita',
            ]
        );
        // 1. Akun Pelanggan 1 (Budi)
        $budi = User::updateOrCreate(
            ['email' => 'pelanggan@rasakita.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
                'phone' => '081234567890',
                'address' => 'Jl. Mawar Indah Blok B3 No. 14, Jakarta',
            ]
        );

        // 2. Akun Pelanggan 2 (Siti) - Untuk verifikasi aturan isolasi transaksi
        $siti = User::updateOrCreate(
            ['email' => 'siti@rasakita.com'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
                'phone' => '089876543210',
                'address' => 'Jl. Kebon Jeruk No. 22, Jakarta Barat',
            ]
        );

        // 3. Categories
        $categories = [
            ['name' => 'Ayam', 'slug' => 'ayam', 'icon' => 'fa-drumstick-bite'],
            ['name' => 'Nasi', 'slug' => 'nasi', 'icon' => 'fa-bowl-rice'],
            ['name' => 'Mie', 'slug' => 'mie', 'icon' => 'fa-bowl-food'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => 'fa-mug-hot'],
            ['name' => 'Cemilan', 'slug' => 'cemilan', 'icon' => 'fa-cookie-bite'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 4. Menus (Sesuai dengan database teman)
        $menus = [
            [
                'category_id' => $catModels['ayam']->id,
                'name' => 'Ayam Geprek Original',
                'slug' => 'ayam-geprek-original',
                'description' => 'Ayam goreng renyah digeprek dengan sambal bawang pedas gurih khas nusantara, disajikan dengan lalapan segar.',
                'price' => 15000,
                'image' => 'https://cdn.rasa.my/2026/05/Rekomendasi-ayam-geprek-murah-dan-enak-di-Jogja.jpg.webp',
                'rating' => 4.8,
                'reviews_count' => 120,
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['nasi']->id,
                'name' => 'Nasi Goreng Spesial',
                'slug' => 'nasi-goreng-spesial',
                'description' => 'Nasi goreng racikan rempah istimewa dengan suwiran ayam, bakso, telur mata sapi, dan kerupuk renyah.',
                'price' => 18000,
                'image' => 'https://asset.kompas.com/crops/VcgvggZKE2VHqIAUp1pyHFXXYCs=/202x66:1000x599/1200x800/data/photo/2023/05/07/6456a450d2edd.jpg',
                'rating' => 4.7,
                'reviews_count' => 98,
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['mie']->id,
                'name' => 'Mie Ayam Bakso',
                'slug' => 'mie-ayam-bakso',
                'description' => 'Mie kenyal gurih dengan topping ayam manis gurih, sayuran sawi hijau, dan bakso sapi kenyal berdaging.',
                'price' => 16000,
                'image' => 'https://cdn0-production-images-kly.akamaized.net/SAAaE9di7SBwD-QpbQKlRyvdkIk=/0x0:1000x563/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/3291970/original/095962400_1604981057-shutterstock_1827452876.jpg',
                'rating' => 4.7,
                'reviews_count' => 85,
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['minuman']->id,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'description' => 'Seduhan teh melati pilihan yang harum disajikan dingin dengan manis gula murni yang menyegarkan.',
                'price' => 5000,
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
                'rating' => 4.6,
                'reviews_count' => 60,
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['cemilan']->id,
                'name' => 'Pisang Goreng',
                'slug' => 'pisang-goreng',
                'description' => 'Pisang kepok manis berbalut tepung renyah keemasan, ditaburi keju parut dan lelehan susu kental manis.',
                'price' => 8000,
                'image' => 'https://cdn0-production-images-kly.akamaized.net/VHR--qGk3McM9pNPpi27PZQigLo=/1280x720/smart/filters:quality(75):strip_icc()/kly-media-production/medias/5480578/original/053780000_1769060056-unnamed__2_.jpg',
                'rating' => 4.5,
                'reviews_count' => 50,
                'is_popular' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['ayam']->id,
                'name' => 'Ayam Bakar Madu',
                'slug' => 'ayam-bakar-madu',
                'description' => 'Ayam bakar dengan bumbu madu manis legit meresap hingga ke tulang dengan aroma bakaran khas arang.',
                'price' => 17000,
                'image' => 'https://cdn0-production-images-kly.akamaized.net/M63Fm-0RE7Kup8ELu__IRAFJr-U=/0x0:3000x1691/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/3910470/original/073110400_1642740733-shutterstock_1854744190.jpg',
                'rating' => 4.9,
                'reviews_count' => 140,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['nasi']->id,
                'name' => 'Nasi Uduk Komplit',
                'slug' => 'nasi-uduk-komplit',
                'description' => 'Nasi uduk santan gurih harum daun pandan, lengkap dengan orek tempe, bihun, telur dadar iris, dan sambal terasi.',
                'price' => 15000,
                'image' => 'https://asset.kompas.com/crops/v6CfIMJClla33MnID_vqw9m8mjw=/100x67:900x600/750x500/data/photo/2021/02/21/603203834f00f.jpg',
                'rating' => 4.7,
                'reviews_count' => 76,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['mie']->id,
                'name' => 'Mie Goreng Seafood',
                'slug' => 'mie-goreng-seafood',
                'description' => 'Mie goreng oriental dengan potongan cumi, udang segar, bakso ikan, dan sawi manis renyah.',
                'price' => 22000,
                'image' => 'https://cdn0-production-images-kly.akamaized.net/rF9J7T6wYPBakuzlp-ym1JveG6w=/0x342:5989x3718/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/3930827/original/066100900_1644554867-shutterstock_1984582070.jpg',
                'rating' => 4.8,
                'reviews_count' => 110,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['minuman']->id,
                'name' => 'Jus Jeruk Segar',
                'slug' => 'jus-jeruk-segar',
                'description' => 'Perasan jeruk pontianak asli kaya vitamin C yang dingin dan menyegarkan dahaga seketika.',
                'price' => 7000,
                'image' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?auto=format&fit=crop&w=600&q=80',
                'rating' => 4.7,
                'reviews_count' => 65,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['cemilan']->id,
                'name' => 'Cireng Crispy Bumbu Rujak',
                'slug' => 'cireng-crispy-bumbu-rujak',
                'description' => 'Cireng aci goreng garing di luar kenyal di dalam, dicocol dengan sambal rujak gula merah pedas manis mantap.',
                'price' => 10000,
                'image' => 'https://asset.kompas.com/crops/TJIPyHVU0BfAae1DxpEcpchub7g=/80x29:960x615/750x500/data/photo/2023/01/05/63b6485a85615.jpg',
                'rating' => 4.6,
                'reviews_count' => 42,
                'is_popular' => false,
                'is_available' => true,
            ],
            // === Menu baru dari teman ===
            [
                'category_id' => $catModels['minuman']->id,
                'name' => 'Es Pisang Ijo',
                'slug' => 'es-pisang-ijo',
                'description' => 'Menu segar pisang ijo berbalut adonan pandan lembut disajikan dengan sirup manis segar dan es.',
                'price' => 12000,
                'image' => 'https://tse4.mm.bing.net/th/id/OIP.KXH7X5-WW8cusOkCLRxqGwHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['minuman']->id,
                'name' => 'Es Teler',
                'slug' => 'es-teler',
                'description' => 'Perpaduan alpukat mentega, kelapa muda, nangka harum, dan susu kental manis segar.',
                'price' => 15000,
                'image' => 'https://www.astronauts.id/blog/wp-content/uploads/2024/02/Resep-Es-Teler-Sederhana-ala-Rumahan-yang-Segar-dan-Nikmat.jpg',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['cemilan']->id,
                'name' => 'Mix Platter',
                'slug' => 'mix-platter',
                'description' => 'Kombinasi kentang goreng, sosis, nugget, dan cireng renyah cocok untuk berbagi.',
                'price' => 15000,
                'image' => 'https://img.freepik.com/premium-photo/mix-platter-plate-snacks-containing-french-fries-sausages-chicken-karaage-meatballs_583400-6590.jpg?w=2000',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['ayam']->id,
                'name' => 'Chicken Katsu Saus Teriyaki',
                'slug' => 'chicken-katsu-saus-teriyaki',
                'description' => 'Dada ayam fillet berbalut tepung roti renyah di luar lembut di dalam, disiram saus teriyaki manis gurih dan salad kol segar.',
                'price' => 15000,
                'image' => 'https://cdns.diadona.id/diadona.id/resources/real/2020/04/27/39606/cara-membuat-chicken-katsu-mudah.jpg',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['minuman']->id,
                'name' => 'Matcha Latte',
                'slug' => 'matcha-latte',
                'description' => 'Bubuk teh hijau Jepang autentik yang dikocok lembut bersama susu segar dingin, menghadirkan rasa manis pahit yang seimbang.',
                'price' => 12000,
                'image' => 'https://tse1.mm.bing.net/th/id/OIP.yU9c2PpcgBovNhBKrojEqwHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['cemilan']->id,
                'name' => 'Tahu Cabe Garam',
                'slug' => 'tahu-cabe-garam',
                'description' => 'Potongan tahu sutra goreng tepung renyah yang ditumis cepat dengan bawang putih cincang, cabai rawit merah, dan daun bawang.',
                'price' => 10000,
                'image' => 'https://buckets.sasa.co.id/v1/AUTH_Assets/Assets/p/website/medias/page_medias/0b6f568680dc89e2ddddae50286dd868.jpeg.webp',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['ayam']->id,
                'name' => 'Ayam Goreng Mentega',
                'slug' => 'ayam-goreng-mentega',
                'description' => 'Potongan ayam goreng krispi yang ditumis dengan saus mentega kecap inggris gurih manis serta irisan bawang bombai.',
                'price' => 19000,
                'image' => 'https://tse4.mm.bing.net/th/id/OIP.pvBhFsWoO8g7m1S-ah871AHaEK?r=0&rs=1&pid=ImgDetMain&o=7&rm=3',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $catModels['nasi']->id,
                'name' => 'Nasi Putih',
                'slug' => 'nasi-putih',
                'description' => 'Nasi putih pulen hangat dari beras pilihan berkualitas dengan aroma harum alami, pas sebagai pendamping aneka lauk dan sambal favorit.',
                'price' => 5000,
                'image' => 'https://asset.kompas.com/crops/bO-nOiKrnXVK5oRfkIK2CZSzI0A=/150x163:1350x963/1200x800/data/photo/2023/04/06/642ecb73243fa.jpg',
                'rating' => 4.8,
                'reviews_count' => 1,
                'is_popular' => false,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(['slug' => $menu['slug']], $menu);
        }

        // 5. Riwayat transaksi sampel milik Budi
        $order1 = Order::updateOrCreate(
            ['order_number' => 'RSK-20261120-0001'],
            [
                'user_id' => $budi->id,
                'customer_name' => $budi->name,
                'customer_phone' => $budi->phone,
                'customer_address' => $budi->address,
                'notes' => 'Tolong sambalnya dipisah ya.',
                'subtotal' => 35000,
                'delivery_fee' => 5000,
                'total_price' => 40000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'order_status' => 'selesai',
                'created_at' => now()->subDays(4),
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'menu_name' => 'Ayam Geprek Original'],
            [
                'price' => 15000,
                'quantity' => 2,
                'subtotal' => 30000,
                'notes' => 'Level 3, sambal pisah',
            ]
        );
        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'menu_name' => 'Es Teh Manis'],
            [
                'price' => 5000,
                'quantity' => 1,
                'subtotal' => 5000,
                'notes' => 'Sedikit es',
            ]
        );

        // 6. Riwayat transaksi sampel milik Siti (Untuk menguji aturan bahwa Budi TIDAK BISA melihat transaksi Siti)
        $orderSiti = Order::updateOrCreate(
            ['order_number' => 'RSK-20261122-0002'],
            [
                'user_id' => $siti->id,
                'customer_name' => $siti->name,
                'customer_phone' => $siti->phone,
                'customer_address' => $siti->address,
                'notes' => 'Pesanan privat Siti',
                'subtotal' => 18000,
                'delivery_fee' => 5000,
                'total_price' => 23000,
                'payment_method' => 'transfer_bank',
                'payment_status' => 'paid',
                'order_status' => 'selesai',
                'created_at' => now()->subDays(2),
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $orderSiti->id, 'menu_name' => 'Nasi Goreng Spesial'],
            [
                'price' => 18000,
                'quantity' => 1,
                'subtotal' => 18000,
                'notes' => 'Pedas sedang',
            ]
        );
    }
}
