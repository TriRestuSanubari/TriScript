<?php

namespace App\Controllers;

class Product extends BaseController
{
    private $products = [];
    
    public function __construct()
    {
        $this->products = [
            1 => ['id' => 1, 'name' => 'Burger Spesial', 'price' => 35000, 'description' => 'Burger dengan daging wagyu, keju leleh, dan saus spesial', 'image' => '🍔', 'category' => 'Makanan', 'stock' => 50],
            2 => ['id' => 2, 'name' => 'Pizza Italia', 'price' => 85000, 'description' => 'Pizza dengan topping pepperoni, jamur, dan keju mozzarella', 'image' => '🍕', 'category' => 'Makanan', 'stock' => 30],
            3 => ['id' => 3, 'name' => 'Es Kopi Susu', 'price' => 18000, 'description' => 'Kopi arabika dengan susu segar dan es batu', 'image' => '☕', 'category' => 'Minuman', 'stock' => 100],
            4 => ['id' => 4, 'name' => 'Matcha Latte', 'price' => 22000, 'description' => 'Matcha premium dengan susu hangat', 'image' => '🍵', 'category' => 'Minuman', 'stock' => 75],
            5 => ['id' => 5, 'name' => 'Kentang Goreng', 'price' => 15000, 'description' => 'Kentang goreng renyah dengan bumbu spesial', 'image' => '🍟', 'category' => 'Camilan', 'stock' => 200],
            6 => ['id' => 6, 'name' => 'Roti Bakar', 'price' => 12000, 'description' => 'Roti bakar dengan coklat dan keju', 'image' => '🍞', 'category' => 'Roti', 'stock' => 60],
            7 => ['id' => 7, 'name' => 'Nasi Goreng', 'price' => 28000, 'description' => 'Nasi goreng spesial dengan telur dan ayam', 'image' => '🍚', 'category' => 'Makanan', 'stock' => 40],
            8 => ['id' => 8, 'name' => 'Jus Alpukat', 'price' => 16000, 'description' => 'Jus alpukat segar dengan susu kental manis', 'image' => '🥑', 'category' => 'Minuman', 'stock' => 45]
        ];
    }
    
    public function index()
    {
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');
        
        $products = $this->products;
        
        if ($category) {
            $products = array_filter($products, function($product) use ($category) {
                return $product['category'] == $category;
            });
        }
        
        if ($search) {
            $products = array_filter($products, function($product) use ($search) {
                return stripos($product['name'], $search) !== false;
            });
        }
        
        $data = [
            'title' => 'Produk - TriScript',
            'products' => $products,
            'categories' => ['Makanan', 'Minuman', 'Camilan', 'Roti'],
            'selectedCategory' => $category,
            'search' => $search
        ];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('product/index', $data)
             . view('layout/footer');
    }
    
    public function detail($id)
{
    if (!isset($this->products[$id])) {
        return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
    }
    
    $data = [
        'title' => $this->products[$id]['name'] . ' - TriScript',
        'product' => $this->products[$id],
        'products' => $this->products // 🔥 INI YANG KURANG
    ];
    
    return view('layout/header', $data)
         . view('layout/navbar')
         . view('product/detail', $data)
         . view('layout/footer');
    }
}