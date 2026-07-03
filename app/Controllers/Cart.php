<?php

namespace App\Controllers;

class Cart extends BaseController
{
    private $products = [];
    
    public function __construct()
    {
        $this->products = [
            1 => ['id' => 1, 'name' => 'Burger Spesial', 'price' => 35000, 'image' => '🍔'],
            2 => ['id' => 2, 'name' => 'Pizza Italia', 'price' => 85000, 'image' => '🍕'],
            3 => ['id' => 3, 'name' => 'Es Kopi Susu', 'price' => 18000, 'image' => '☕'],
            4 => ['id' => 4, 'name' => 'Matcha Latte', 'price' => 22000, 'image' => '🍵'],
            5 => ['id' => 5, 'name' => 'Kentang Goreng', 'price' => 15000, 'image' => '🍟'],
            6 => ['id' => 6, 'name' => 'Roti Bakar', 'price' => 12000, 'image' => '🍞'],
            7 => ['id' => 7, 'name' => 'Nasi Goreng', 'price' => 28000, 'image' => '🍚'],
            8 => ['id' => 8, 'name' => 'Jus Alpukat', 'price' => 16000, 'image' => '🥑']
        ];
    }
    
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        $cartItems = [];
        $subtotal = 0;
        
        foreach ($cart as $id => $item) {
            if (isset($this->products[$id])) {
                $product = $this->products[$id];
                $product['quantity'] = $item['quantity'];
                $product['total'] = $product['price'] * $item['quantity'];
                $cartItems[] = $product;
                $subtotal += $product['total'];
            }
        }
        
        $tax = $subtotal * 0.1;
        $total = $subtotal + $tax;
        
        $data = [
            'title' => 'Keranjang - TriScript',
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total
        ];
        
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('cart/index', $data)
             . view('layout/footer');
    }
    
    public function add()
{
    $id = $this->request->getPost('product_id');
    $quantity = (int)$this->request->getPost('quantity');
    // Ambil info mau redirect ke mana setelah ini
    $goToCheckout = $this->request->getPost('go_to_checkout'); 
    
    if (!$id || !isset($this->products[$id])) {
        return redirect()->back()->with('error', 'Produk tidak valid');
    }
    
    $cart = session()->get('cart') ?? [];
    
    if (isset($cart[$id])) {
        $cart[$id]['quantity'] += $quantity;
    } else {
        $cart[$id] = ['quantity' => $quantity];
    }
    
    session()->set('cart', $cart);

    // LOGIC BARU: Jika tombol "Beli Sekarang" diklik, langsung ke /cart atau /checkout
    if ($goToCheckout) {
        return redirect()->to('/cart')->with('success', 'Silahkan selesaikan pesananmu!');
    }

    return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }
    
    public function update()
    {
        $id = $this->request->getPost('product_id');
        $quantity = (int)$this->request->getPost('quantity');
        
        $cart = session()->get('cart') ?? [];
        
        if ($quantity <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $quantity;
        }
        
        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui');
    }
    
    public function remove()
    {
        $id = $this->request->getPost('product_id');
        
        $cart = session()->get('cart') ?? [];
        unset($cart[$id]);
        session()->set('cart', $cart);
        
        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang');
    }
}