<?php
// database/seeders/DatabaseSeeder.php- Seeder utama


namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: seeder yang punya FK harus dipanggil setelah parent-nya
        // database/seeders/DatabaseSeeder.php
$this->call([
    AdminUserSeeder::class,
    UserSeeder::class,
    CategorySeeder::class,
    ProductSeeder::class,
    OrderSeeder::class,
    ReviewSeeder::class, // tambahkan di akhir, butuh User & Product
            ]);
    }
}

