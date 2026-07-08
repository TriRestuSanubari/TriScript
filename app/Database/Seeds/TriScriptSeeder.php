<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TriScriptSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insertBatch([
            ['name' => 'Administrator', 'email' => 'admin@triscript.com', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'User TriScript', 'email' => 'user@triscript.com', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role' => 'user', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('categories')->insertBatch([
            ['name' => 'Makanan', 'slug' => 'makanan', 'icon' => '🍔', 'color' => '#22C55E', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => '🥤', 'color' => '#F97316', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Camilan', 'slug' => 'camilan', 'icon' => '🍿', 'color' => '#3B82F6', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Roti', 'slug' => 'roti', 'icon' => '🥖', 'color' => '#F59E0B', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $categories = array_column($this->db->table('categories')->get()->getResultArray(), 'id', 'name');
        $products = [
            ['Burger Spesial', 'Burger dengan daging wagyu, keju leleh, dan saus spesial', 35000, 50, '🍔', 'Makanan'],
            ['Pizza Italia', 'Pizza dengan topping pepperoni, jamur, dan keju mozzarella', 85000, 30, '🍕', 'Makanan'],
            ['Es Kopi Susu', 'Kopi arabika dengan susu segar dan es batu', 18000, 100, '☕', 'Minuman'],
            ['Matcha Latte', 'Matcha premium dengan susu hangat', 22000, 75, '🍵', 'Minuman'],
            ['Kentang Goreng', 'Kentang goreng renyah dengan bumbu spesial', 15000, 200, '🍟', 'Camilan'],
            ['Roti Bakar', 'Roti bakar dengan cokelat dan keju', 12000, 60, '🍞', 'Roti'],
            ['Nasi Goreng', 'Nasi goreng spesial dengan telur dan ayam', 28000, 40, '🍚', 'Makanan'],
            ['Jus Alpukat', 'Jus alpukat segar dengan susu kental manis', 16000, 45, '🥑', 'Minuman'],
        ];

        $rows = [];
        foreach ($products as [$name, $description, $price, $stock, $image, $category]) {
            $rows[] = compact('name', 'description', 'price', 'stock', 'image') + [
                'category_id' => $categories[$category],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        $this->db->table('products')->insertBatch($rows);
    }
}
