<?php

namespace App\Controllers;

// Controller Checkout digunakan untuk proses checkout/pembayaran
class Checkout extends BaseController
{
    // Menyimpan data semua produk
    private $products = [];
    
    // Constructor otomatis dijalankan saat controller dipanggil
    public function __construct()
    {
        // Simulasi database produk
        $this->products = [

            // id produk => detail produk
            1 => [
                'id' => 1,
                'name' => 'Burger Spesial',
                'price' => 35000,
                'stock' => 50
            ],

            2 => [
                'id' => 2,
                'name' => 'Pizza Italia',
                'price' => 85000,
                'stock' => 30
            ],

            3 => [
                'id' => 3,
                'name' => 'Es Kopi Susu',
                'price' => 18000,
                'stock' => 100
            ],

            4 => [
                'id' => 4,
                'name' => 'Matcha Latte',
                'price' => 22000,
                'stock' => 75
            ],

            5 => [
                'id' => 5,
                'name' => 'Kentang Goreng',
                'price' => 15000,
                'stock' => 200
            ],

            6 => [
                'id' => 6,
                'name' => 'Roti Bakar',
                'price' => 12000,
                'stock' => 60
            ],

            7 => [
                'id' => 7,
                'name' => 'Nasi Goreng',
                'price' => 28000,
                'stock' => 40
            ],

            8 => [
                'id' => 8,
                'name' => 'Jus Alpukat',
                'price' => 16000,
                'stock' => 45
            ]
        ];
    }
    
    // Method untuk menampilkan halaman checkout
    public function index()
    {
        // Cek apakah user sudah login
        if (!session()->get('isLoggedIn')) {

            // Kalau belum login, redirect ke halaman login
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu');
        }
        
        // Ambil data cart dari session
        // Kalau cart kosong, jadikan array kosong []
        $cart = session()->get('cart') ?? [];

        // Cek apakah cart kosong
        if (empty($cart)) {

            // Kalau kosong, kembali ke halaman cart
            return redirect()->to('/cart')
                ->with('error', 'Keranjang belanja kosong');
        }
        
        // Menyimpan item yang akan ditampilkan
        $cartItems = [];

        // Variabel untuk total harga sebelum pajak
        $subtotal = 0;
        
        // Loop semua item dalam cart
        foreach ($cart as $id => $item) {

            // Cek apakah produk tersedia
            if (isset($this->products[$id])) {

                // Ambil detail produk
                $product = $this->products[$id];

                // Tambahkan quantity/jumlah beli
                $product['quantity'] = $item['quantity'];

                // Hitung total per produk
                // Rumus:
                // harga × jumlah
                $product['total'] =
                    $product['price'] * $item['quantity'];

                // Masukkan produk ke array cartItems
                $cartItems[] = $product;

                // Tambahkan total produk ke subtotal
                $subtotal += $product['total'];
            }
        }
        
        // Hitung pajak 10%
        // subtotal × 10%
        $tax = $subtotal * 0.1;

        // Hitung total akhir
        // subtotal + pajak
        $total = $subtotal + $tax;
        
        // Simpan total terakhir ke session
        // Untuk digunakan di halaman success
        session()->set('last_total', $total);
        
        // Data yang dikirim ke view
        $data = [
            'title' => 'Checkout - TriScript',
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total
        ];
        
        // Tampilkan halaman checkout
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('checkout/index', $data)
             . view('layout/footer');
    }
    
    // Method untuk memproses checkout
    public function process()
    {
        // Cek apakah user sudah login
        if (!session()->get('isLoggedIn')) {

            // Return JSON gagal
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }
        
        // Ambil cart dari session
        $cart = session()->get('cart') ?? [];

        // Cek apakah cart kosong
        if (empty($cart)) {

            // Return JSON gagal
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang belanja kosong'
            ]);
        }
        
        // Validasi stok sebelum checkout
        foreach ($cart as $id => $item) {

            // Cek apakah produk tersedia
            if (isset($this->products[$id])) {

                // Cek apakah quantity melebihi stok
                if ($item['quantity'] >
                    $this->products[$id]['stock']) {

                    // Kalau stok kurang, tampilkan error
                    return $this->response->setJSON([
                        'success' => false,
                        'message' =>
                            "Stok {$this->products[$id]['name']} tidak mencukupi"
                    ]);
                }
            }
        }
        
        // Memanggil service validation bawaan CI4
        $validation = \Config\Services::validation();

        // Aturan validasi form
        $validation->setRules([

            // Nama wajib diisi minimal 3 karakter
            'name' => 'required|min_length[3]',

            // Email wajib format email
            'email' => 'required|valid_email',

            // Nomor hp minimal 10 digit
            'phone' => 'required|min_length[10]',

            // Alamat minimal 10 karakter
            'address' => 'required|min_length[10]',

            // Metode pembayaran wajib dipilih
            'payment_method' => 'required'
        ]);
        
        // Jalankan validasi
        if (!$validation->withRequest($this->request)->run()) {

            // Kalau validasi gagal
            return $this->response->setJSON([
                'success' => false,

                // Gabungkan semua pesan error
                'message' =>
                    implode(', ', $validation->getErrors())
            ]);
        }
        
        // Hitung subtotal lagi sebelum cart dihapus
        $subtotal = 0;

        // Loop semua item cart
        foreach ($cart as $id => $item) {

            // Cek produk tersedia
            if (isset($this->products[$id])) {

                // Hitung subtotal
                // subtotal += harga × jumlah
                $subtotal +=
                    $this->products[$id]['price']
                    * $item['quantity'];
            }
        }

        // Hitung total + pajak
        $total = $subtotal + ($subtotal * 0.1);
        
        // Simulasi penyimpanan data pesanan
        $orderData = [

            // Generate ID order random
            'order_id' =>
                'ORD' . date('Ymd') . rand(1000, 9999),

            // Ambil data dari form input
            'customer_name' =>
                $this->request->getPost('name'),

            'customer_email' =>
                $this->request->getPost('email'),

            'customer_phone' =>
                $this->request->getPost('phone'),

            'customer_address' =>
                $this->request->getPost('address'),

            'payment_method' =>
                $this->request->getPost('payment_method'),

            // Simpan item cart
            'items' => $cart,

            // Simpan subtotal
            'subtotal' => $subtotal,

            // Simpan pajak
            'tax' => $subtotal * 0.1,

            // Simpan total akhir
            'total' => $total,

            // Status pesanan
            'status' => 'pending',

            // Waktu pembuatan pesanan
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Simpan order ke session
        session()->set('last_order', $orderData);

        // Simpan total terakhir
        session()->set('last_total', $total);
        
        // Hapus cart setelah checkout berhasil
        session()->remove('cart');
        
        // Return response sukses
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pesanan berhasil diproses',

            // Kirim ID order
            'order_id' => $orderData['order_id']
        ]);
    }
    
    // Method halaman sukses checkout
    public function success()
    {
        // Cek apakah ada order terakhir
        if (!session()->get('last_total')) {

            // Kalau tidak ada, redirect ke home
            return redirect()->to('/')
                ->with('error',
                    'Tidak ada pesanan yang diproses');
        }
        
        // Data untuk view success
        $data = [
            'title' => 'Pesanan Berhasil - TriScript',

            // Ambil data order terakhir
            'order' => session()->get('last_order')
        ];
        
        // Tampilkan halaman sukses
        return view('layout/header', $data)
             . view('layout/navbar')
             . view('checkout/success', $data)
             . view('layout/footer');
    }
}