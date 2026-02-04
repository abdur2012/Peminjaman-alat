<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jalan Admin No. 1'
            ]
        );

        // Create Officer Users
        User::firstOrCreate(
            ['email' => 'officer@example.com'],
            [
                'name' => 'Officer User',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'phone' => '081234567891',
                'address' => 'Jalan Petugas No. 2'
            ]
        );

        User::firstOrCreate(
            ['email' => 'officer2@example.com'],
            [
                'name' => 'Officer User 2',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'phone' => '081234567892',
                'address' => 'Jalan Petugas No. 3'
            ]
        );

        // Create Borrower Users
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'phone' => '081234567893',
                'address' => 'Jalan Peminjam No. 1'
            ]
        );

        User::firstOrCreate(
            ['email' => 'user2@example.com'],
            [
                'name' => 'Jane Smith',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'phone' => '081234567894',
                'address' => 'Jalan Peminjam No. 2'
            ]
        );

        User::firstOrCreate(
            ['email' => 'user3@example.com'],
            [
                'name' => 'Bob Wilson',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'phone' => '081234567895',
                'address' => 'Jalan Peminjam No. 3'
            ]
        );

        // Create Categories
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Peralatan elektronik'],
            ['name' => 'Olahraga', 'description' => 'Peralatan olahraga'],
            ['name' => 'Kantor', 'description' => 'Peralatan kantor'],
            ['name' => 'Audio Visual', 'description' => 'Peralatan audio visual'],
            ['name' => 'Camping', 'description' => 'Peralatan camping'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        // Create Items
        $items = [
            [
                'name' => 'Proyektor',
                'item_code' => 'PROJ-001',
                'category_id' => 4,
                'stock' => 3,
                'description' => 'Proyektor HD 1080p'
            ],
            [
                'name' => 'Laptop',
                'item_code' => 'LAP-001',
                'category_id' => 1,
                'stock' => 5,
                'description' => 'Laptop untuk presentasi'
            ],
            [
                'name' => 'Kamera DSLR',
                'item_code' => 'CAM-001',
                'category_id' => 1,
                'stock' => 2,
                'description' => 'Kamera DSLR profesional'
            ],
            [
                'name' => 'Speaker',
                'item_code' => 'SPK-001',
                'category_id' => 4,
                'stock' => 4,
                'description' => 'Speaker portabel 100W'
            ],
            [
                'name' => 'Sepeda',
                'item_code' => 'BIKE-001',
                'category_id' => 2,
                'stock' => 6,
                'description' => 'Sepeda gunung 26 inch'
            ],
            [
                'name' => 'Tenda Camping',
                'item_code' => 'TENT-001',
                'category_id' => 5,
                'stock' => 4,
                'description' => 'Tenda camping 4 orang'
            ],
            [
                'name' => 'Meja Lipat',
                'item_code' => 'TABLE-001',
                'category_id' => 3,
                'stock' => 10,
                'description' => 'Meja lipat untuk acara'
            ],
            [
                'name' => 'Kursi Lipat',
                'item_code' => 'CHAIR-001',
                'category_id' => 3,
                'stock' => 20,
                'description' => 'Kursi lipat plastik'
            ],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['item_code' => $item['item_code']],
                $item
            );
        }

        echo "Database seeding completed!\n";
        echo "Test Accounts:\n";
        echo "- Admin: admin@example.com / password\n";
        echo "- Officer: officer@example.com / password\n";
        echo "- Borrower: user@example.com / password\n";
    }
}
