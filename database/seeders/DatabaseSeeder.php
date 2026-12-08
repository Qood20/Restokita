<?php

namespace Database\Seeders;

use App\Enums\MenuCategory;
use App\Enums\UserRole;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $staff = [
            [
                'name' => 'Kasir Utama',
                'email' => 'kasir@restokita.test',
                'role' => UserRole::Cashier,
            ],
            [
                'name' => 'Kepala Dapur',
                'email' => 'dapur@restokita.test',
                'role' => UserRole::Kitchen,
            ],
            [
                'name' => 'Manager Resto Kita',
                'email' => 'admin@restokita.test',
                'role' => UserRole::Admin,
            ],
        ];

        foreach ($staff as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );
        }

        for ($number = 1; $number <= 8; $number++) {
            RestaurantTable::query()->firstOrCreate(
                ['table_number' => $number],
                [
                    'name' => 'Meja '.$number,
                    'capacity' => $number <= 4 ? 4 : 6,
                    'qr_token' => RestaurantTable::generateUniqueToken(),
                    'is_active' => true,
                ],
            );
        }

        $menuItems = [
            [
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'category' => MenuCategory::Makanan,
                'description' => 'Nasi goreng spesial bumbu rempah dengan telur mata sapi, suwiran ayam, acar, dan kerupuk renyah.',
                'price' => 25000,
                'image_url' => '/images/menu/nasi-goreng.svg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mie Ayam',
                'slug' => 'mie-ayam',
                'category' => MenuCategory::Makanan,
                'description' => 'Mie telur kenyal dengan topping ayam kecap gurih, pangsit goreng, sawi segar, dan kuah kaldu hangat.',
                'price' => 22000,
                'image_url' => '/images/menu/mie-ayam.svg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Ayam Geprek',
                'slug' => 'ayam-geprek',
                'category' => MenuCategory::Makanan,
                'description' => 'Ayam goreng crispy digeprek sambal bawang pedas gurih lengkap dengan nasi putih hangat dan lalapan.',
                'price' => 28000,
                'image_url' => '/images/menu/ayam-geprek.svg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sate Ayam Madura',
                'slug' => 'sate-ayam-madura',
                'category' => MenuCategory::Makanan,
                'description' => '10 tusuk sate daging ayam panggang arang dengan bumbu kacang kental, bawang merah, dan lontong.',
                'price' => 32000,
                'image_url' => '/images/menu/sate-ayam.svg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Soto Ayam Lamongan',
                'slug' => 'soto-ayam-lamongan',
                'category' => MenuCategory::Makanan,
                'description' => 'Kuah kuning aromatik dengan ayam suwir, soun, telur rebus, seledri, dan taburan bubuk koya gurih.',
                'price' => 26000,
                'image_url' => '/images/menu/soto-ayam.svg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'category' => MenuCategory::Minuman,
                'description' => 'Teh melati seduh segar dengan gula tebu murni dan es batu kristal.',
                'price' => 8000,
                'image_url' => '/images/menu/es-teh.svg',
                'sort_order' => 6,
            ],
            [
                'name' => 'Es Jeruk Peras',
                'slug' => 'es-jeruk-peras',
                'category' => MenuCategory::Minuman,
                'description' => 'Perasan jeruk manis segar alami kaya vitamin C, disajikan dingin menyegarkan.',
                'price' => 12000,
                'image_url' => '/images/menu/es-jeruk.svg',
                'sort_order' => 7,
            ],
            [
                'name' => 'Kopi Susu Gula Aren',
                'slug' => 'kopi-susu-gula-aren',
                'category' => MenuCategory::Minuman,
                'description' => 'Perpaduan espresso house blend, susu creamy, dan gula aren karamel khas Resto Kita.',
                'price' => 18000,
                'image_url' => '/images/menu/kopi-susu.svg',
                'sort_order' => 8,
            ],
            [
                'name' => 'Jus Alpukat Cokelat',
                'slug' => 'jus-alpukat-cokelat',
                'category' => MenuCategory::Minuman,
                'description' => 'Alpukat mentega pilihan diblender halus dengan susu dan siraman saus cokelat kental.',
                'price' => 20000,
                'image_url' => '/images/menu/jus-alpukat.svg',
                'sort_order' => 9,
            ],
            [
                'name' => 'Air Mineral',
                'slug' => 'air-mineral',
                'category' => MenuCategory::Minuman,
                'description' => 'Air mineral pegunungan murni kemasan botol 600ml dingin/normal.',
                'price' => 6000,
                'image_url' => '/images/menu/air-mineral.svg',
                'sort_order' => 10,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image_url' => $item['image_url'],
                    'is_available' => true,
                    'sort_order' => $item['sort_order'],
                ],
            );
        }
    }
}
