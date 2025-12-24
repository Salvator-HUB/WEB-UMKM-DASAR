<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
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
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Clothing Categories
        $categories = [
            ['name' => 'Kaos', 'slug' => 'kaos'],
            ['name' => 'Kemeja', 'slug' => 'kemeja'],
            ['name' => 'Celana', 'slug' => 'celana'],
            ['name' => 'Jaket', 'slug' => 'jaket'],
            ['name' => 'Dress', 'slug' => 'dress'],
            ['name' => 'Rok', 'slug' => 'rok'],
            ['name' => 'Hijab', 'slug' => 'hijab'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create UMKM Users and their stores
        $umkmData = [
            [
                'user' => ['name' => 'Toko Batik Nusantara', 'email' => 'batik@example.com'],
                'umkm' => ['name' => 'Batik Nusantara', 'description' => 'Menjual berbagai macam batik berkualitas tinggi dari berbagai daerah di Indonesia.', 'address' => 'Jl. Malioboro No. 123, Yogyakarta'],
                'products' => [
                    ['name' => 'Kemeja Batik Pria Motif Parang', 'description' => 'Kemeja batik pria dengan motif parang klasik, bahan katun premium.', 'price' => 250000, 'stock' => 50, 'category' => 'kemeja'],
                    ['name' => 'Dress Batik Wanita Modern', 'description' => 'Dress batik modern untuk wanita, cocok untuk acara formal maupun casual.', 'price' => 350000, 'stock' => 30, 'category' => 'dress'],
                    ['name' => 'Kemeja Batik Couple', 'description' => 'Set kemeja batik couple untuk pria dan wanita.', 'price' => 450000, 'stock' => 25, 'category' => 'kemeja'],
                ],
            ],
            [
                'user' => ['name' => 'Fashion Bandung Store', 'email' => 'fashionbdg@example.com'],
                'umkm' => ['name' => 'Fashion Bandung', 'description' => 'Pusat fashion trendy dari kota Bandung dengan harga terjangkau.', 'address' => 'Jl. Cihampelas No. 45, Bandung'],
                'products' => [
                    ['name' => 'Kaos Polos Premium Cotton', 'description' => 'Kaos polos berbahan cotton combed 30s, nyaman dipakai sehari-hari.', 'price' => 85000, 'stock' => 100, 'category' => 'kaos'],
                    ['name' => 'Celana Jeans Slim Fit', 'description' => 'Celana jeans slim fit dengan bahan stretch, tersedia berbagai ukuran.', 'price' => 180000, 'stock' => 60, 'category' => 'celana'],
                    ['name' => 'Jaket Hoodie Fleece', 'description' => 'Jaket hoodie berbahan fleece tebal, cocok untuk cuaca dingin.', 'price' => 220000, 'stock' => 40, 'category' => 'jaket'],
                    ['name' => 'Kaos Oversize Streetwear', 'description' => 'Kaos oversize dengan desain streetwear kekinian.', 'price' => 120000, 'stock' => 80, 'category' => 'kaos'],
                ],
            ],
            [
                'user' => ['name' => 'Hijab Cantik Collection', 'email' => 'hijabcantik@example.com'],
                'umkm' => ['name' => 'Hijab Cantik', 'description' => 'Koleksi hijab dan busana muslim terlengkap dengan kualitas terbaik.', 'address' => 'Jl. Tanah Abang Blok A No. 10, Jakarta'],
                'products' => [
                    ['name' => 'Hijab Pashmina Diamond', 'description' => 'Hijab pashmina bahan diamond italiano, tidak licin dan mudah dibentuk.', 'price' => 75000, 'stock' => 150, 'category' => 'hijab'],
                    ['name' => 'Hijab Segi Empat Voal', 'description' => 'Hijab segi empat berbahan voal premium dengan berbagai motif.', 'price' => 65000, 'stock' => 200, 'category' => 'hijab'],
                    ['name' => 'Gamis Syari Set Khimar', 'description' => 'Set gamis syari lengkap dengan khimar, bahan wolfis premium.', 'price' => 320000, 'stock' => 35, 'category' => 'dress'],
                    ['name' => 'Rok Plisket Muslimah', 'description' => 'Rok plisket panjang untuk muslimah, bahan premium tidak mudah kusut.', 'price' => 150000, 'stock' => 45, 'category' => 'rok'],
                ],
            ],
            [
                'user' => ['name' => 'Denim Factory Outlet', 'email' => 'denimfactory@example.com'],
                'umkm' => ['name' => 'Denim Factory', 'description' => 'Spesialis produk denim berkualitas dengan harga factory outlet.', 'address' => 'Jl. Riau No. 88, Bandung'],
                'products' => [
                    ['name' => 'Celana Jeans Reguler Fit', 'description' => 'Celana jeans reguler fit klasik, cocok untuk berbagai kesempatan.', 'price' => 165000, 'stock' => 70, 'category' => 'celana'],
                    ['name' => 'Jaket Jeans Vintage', 'description' => 'Jaket jeans dengan wash vintage, tampilan klasik dan stylish.', 'price' => 280000, 'stock' => 30, 'category' => 'jaket'],
                    ['name' => 'Celana Jeans Wanita High Waist', 'description' => 'Celana jeans high waist untuk wanita, membuat kaki terlihat lebih jenjang.', 'price' => 195000, 'stock' => 55, 'category' => 'celana'],
                    ['name' => 'Rok Jeans Mini', 'description' => 'Rok jeans mini trendy dengan detail sobek.', 'price' => 135000, 'stock' => 40, 'category' => 'rok'],
                ],
            ],
            [
                'user' => ['name' => 'Aksesoris Keren Shop', 'email' => 'aksesorisku@example.com'],
                'umkm' => ['name' => 'Aksesoris Keren', 'description' => 'Menyediakan berbagai aksesoris fashion untuk melengkapi penampilan Anda.', 'address' => 'Jl. Pasar Baru No. 15, Jakarta'],
                'products' => [
                    ['name' => 'Topi Baseball Polos', 'description' => 'Topi baseball dengan bahan katun twill, tersedia berbagai warna.', 'price' => 45000, 'stock' => 100, 'category' => 'aksesoris'],
                    ['name' => 'Ikat Pinggang Kulit Asli', 'description' => 'Ikat pinggang berbahan kulit asli dengan gesper metal premium.', 'price' => 150000, 'stock' => 50, 'category' => 'aksesoris'],
                    ['name' => 'Syal Rajut Winter', 'description' => 'Syal rajut tebal untuk musim dingin atau cuaca sejuk.', 'price' => 85000, 'stock' => 60, 'category' => 'aksesoris'],
                    ['name' => 'Tote Bag Kanvas', 'description' => 'Tote bag berbahan kanvas tebal dengan desain minimalis.', 'price' => 75000, 'stock' => 80, 'category' => 'aksesoris'],
                ],
            ],
        ];

        foreach ($umkmData as $data) {
            // Create UMKM User
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'],
                'password' => Hash::make('password'),
                'role' => 'umkm',
            ]);

            // Create UMKM Profile
            $umkm = Umkm::create([
                'user_id' => $user->id,
                'name' => $data['umkm']['name'],
                'description' => $data['umkm']['description'],
                'address' => $data['umkm']['address'],
            ]);

            // Create Products
            foreach ($data['products'] as $productData) {
                $category = Category::where('slug', $productData['category'])->first();
                Product::create([
                    'umkm_id' => $umkm->id,
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                ]);
            }
        }
    }
}
