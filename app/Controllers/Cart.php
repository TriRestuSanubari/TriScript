<?php

namespace App\Controllers;

use App\Libraries\CartManager;
use App\Models\ProductModel;

class Cart extends BaseController
{
    private CartManager $cart;

    public function __construct()
    {
        $this->cart = new CartManager();
    }

    public function index()
    {
        $summary = $this->summary();
        $data = ['title' => 'Keranjang - TriScript', 'cartItems' => $summary['items']] + $summary;
        return view('layout/header', $data) . view('layout/navbar')
            . view('cart/index', $data) . view('layout/footer');
    }

    public function add()
    {
        $id = (int) $this->request->getPost('product_id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));
        $product = model(ProductModel::class)->find($id);
        if (!$product || $product['stock'] < $quantity) {
            return $this->result(false, 'Produk tidak tersedia atau stok tidak mencukupi.');
        }

        $existing = $this->cart->getCart()[$id]['quantity'] ?? 0;
        if ($existing + $quantity > $product['stock']) {
            return $this->result(false, 'Jumlah di keranjang melebihi stok.');
        }
        $this->cart->addItem($id, $quantity);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Produk ditambahkan.']);
        }
        $target = $this->request->getPost('go_to_checkout') ? '/cart' : previous_url();
        return redirect()->to($target)->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update()
    {
        $id = (int) $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');
        $product = model(ProductModel::class)->find($id);
        if (!$product || $quantity > $product['stock']) {
            return redirect()->to('/cart')->with('error', 'Stok produk tidak mencukupi.');
        }
        $this->cart->updateItem($id, $quantity);
        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui.');
    }

    public function remove()
    {
        $this->cart->removeItem((int) $this->request->getPost('product_id'));
        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function summary(): array
    {
        $cart = $this->cart->getCart();
        if (!$cart) {
            return ['items' => [], 'subtotal' => 0, 'tax' => 0, 'total' => 0, 'total_items' => 0];
        }
        $rows = model(ProductModel::class)->whereIn('id', array_keys($cart))->findAll();
        $products = array_column($rows, null, 'id');
        return $this->cart->getCartSummary($products);
    }

    private function result(bool $success, string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($success ? 200 : 422)->setJSON(compact('success', 'message'));
        }
        return redirect()->back()->with($success ? 'success' : 'error', $message);
    }
}
