<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Beranda - TriScript',
            'categories' => $this->getCategories(),
            'featuredProducts' => $this->getFeaturedProducts()
        ];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('home/index', $data)
             . view('layout/footer');
    }
    
    public function about()
    {
        $data = ['title' => 'Tentang - TriScript'];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('home/about')
             . view('layout/footer');
    }
    
    private function getCategories()
    {
        return [
            ['id' => 1, 'name' => 'Makanan', 'icon' => '🍔', 'color' => '#22C55E'],
            ['id' => 2, 'name' => 'Minuman', 'icon' => '🥤', 'color' => '#F97316'],
            ['id' => 3, 'name' => 'Camilan', 'icon' => '🍿', 'color' => '#3B82F6'],
            ['id' => 4, 'name' => 'Roti', 'icon' => '🥖', 'color' => '#F59E0B']
        ];
    }
    
    private function getFeaturedProducts()
    {
        return [
            ['id' => 1, 'name' => 'Burger Spesial', 'price' => 35000, 'image' => '🍔', 'category' => 'Makanan'],
            ['id' => 2, 'name' => 'Pizza Italia', 'price' => 85000, 'image' => '🍕', 'category' => 'Makanan'],
            ['id' => 3, 'name' => 'Es Kopi Susu', 'price' => 18000, 'image' => '☕', 'category' => 'Minuman'],
            ['id' => 4, 'name' => 'Matcha Latte', 'price' => 22000, 'image' => '🍵', 'category' => 'Minuman']
        ];
    }
}