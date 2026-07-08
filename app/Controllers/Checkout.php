<?php

namespace App\Controllers;

use App\Libraries\CartManager;
use App\Models\ProductModel;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;
use App\Models\UserModel;
use Throwable;

class Checkout extends BaseController
{
    private CartManager $cart;

    public function __construct()
    {
        $this->cart = new CartManager();
    }

    public function index()
    {
        $summary = $this->summary();
        if (!$summary['items']) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }
        $user = model(UserModel::class)->find((int) session('user_id'));
        $data = ['title' => 'Checkout - TriScript', 'cartItems' => $summary['items'], 'user' => $user] + $summary;
        return view('layout/header', $data) . view('layout/navbar')
            . view('checkout/index', $data) . view('layout/footer');
    }

    public function process()
    {
        if (!$this->validate([
            'name' => 'required|min_length[3]|max_length[150]',
            'email' => 'required|valid_email|max_length[191]',
            'phone' => 'required|min_length[10]|max_length[20]',
            'address' => 'required|min_length[10]|max_length[2000]',
            'payment_method' => 'required|in_list[cash,transfer,cod,qris]',
            'payment' => 'required|decimal|greater_than[0]',
        ])) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false, 'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $summary = $this->summary();
        if (!$summary['items']) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Keranjang kosong.']);
        }
        $payment = (float) $this->request->getPost('payment');
        if ($payment < $summary['total']) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false, 'message' => 'Uang bayar kurang Rp ' . number_format($summary['total'] - $payment, 0, ',', '.'),
            ]);
        }

        $db = db_connect();
        $db->transBegin();
        try {
            foreach ($summary['items'] as $item) {
                $db->table('products')->where('id', $item['id'])
                    ->where('stock >=', $item['quantity'])
                    ->set('stock', 'stock - ' . (int) $item['quantity'], false)->update();
                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException("Stok {$item['name']} tidak mencukupi.");
                }
            }

            $invoice = 'TRIS-' . date('Ymd-His') . '-' . random_int(100, 999);
            $transactionId = model(TransactionModel::class)->insert([
                'invoice_number' => $invoice,
                'user_id' => (int) session('user_id'),
                'customer_name' => trim((string) $this->request->getPost('name')),
                'customer_email' => strtolower((string) $this->request->getPost('email')),
                'customer_phone' => trim((string) $this->request->getPost('phone')),
                'customer_address' => trim((string) $this->request->getPost('address')),
                'payment_method' => (string) $this->request->getPost('payment_method'),
                'total' => $summary['total'],
                'payment' => $payment,
                'change_money' => $payment - $summary['total'],
                'created_at' => date('Y-m-d H:i:s'),
            ], true);

            $details = [];
            foreach ($summary['items'] as $item) {
                $details[] = [
                    'transaction_id' => $transactionId,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ];
            }
            model(TransactionDetailModel::class)->insertBatch($details);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi tidak dapat disimpan.');
            }
            $db->transCommit();

            $this->cart->clearCart();
            session()->set('last_transaction_id', $transactionId);
            return $this->response->setJSON([
                'success' => true, 'message' => 'Pesanan berhasil diproses.',
                'redirect' => site_url('checkout/success'),
            ]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Checkout gagal: {message}', ['message' => $e->getMessage()]);
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function success()
    {
        $id = (int) session('last_transaction_id');
        $transaction = model(TransactionModel::class)->findWithDetails($id);
        if (!$transaction || (int) $transaction['user_id'] !== (int) session('user_id')) {
            return redirect()->to('/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }
        $data = ['title' => 'Pesanan Berhasil - TriScript', 'order' => $transaction];
        return view('layout/header', $data) . view('layout/navbar')
            . view('checkout/success', $data) . view('layout/footer');
    }

    private function summary(): array
    {
        $cart = $this->cart->getCart();
        if (!$cart) {
            return ['items' => [], 'subtotal' => 0, 'tax' => 0, 'total' => 0, 'total_items' => 0];
        }
        $products = array_column(model(ProductModel::class)->whereIn('id', array_keys($cart))->findAll(), null, 'id');
        return $this->cart->getCartSummary($products);
    }
}
