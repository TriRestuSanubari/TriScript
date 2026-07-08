<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class Transactions extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Riwayat Transaksi - TriScript',
            'transactions' => model(TransactionModel::class)
                ->where('user_id', (int) session('user_id'))->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('transactions/index', $data) . view('layout/footer');
    }

    public function show($id)
    {
        $transaction = $this->authorized((int) $id);
        if (!$transaction) {
            return redirect()->to('/transactions')->with('error', 'Transaksi tidak ditemukan.');
        }
        $data = ['title' => 'Struk ' . $transaction['invoice_number'], 'transaction' => $transaction];
        return view('layout/header', $data) . view('layout/navbar')
            . view('transactions/show', $data) . view('layout/footer');
    }

    public function receipt($id)
    {
        $transaction = $this->authorized((int) $id);
        if (!$transaction) {
            return $this->response->setStatusCode(404);
        }
        return view('transactions/receipt', compact('transaction'));
    }

    public function pdf($id)
    {
        $transaction = $this->authorized((int) $id);
        if (!$transaction) {
            return $this->response->setStatusCode(404);
        }
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return redirect()->to("/transactions/{$id}/receipt")
                ->with('error', 'Paket PDF belum terpasang; gunakan menu cetak browser.');
        }
        $pdf = new \Dompdf\Dompdf();
        $pdf->loadHtml(view('transactions/receipt', compact('transaction')));
        $pdf->setPaper('A5', 'portrait');
        $pdf->render();
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $transaction['invoice_number'] . '.pdf"')
            ->setBody($pdf->output());
    }

    private function authorized(int $id): ?array
    {
        $transaction = model(TransactionModel::class)->findWithDetails($id);
        if (!$transaction) {
            return null;
        }
        if (session('role') !== 'admin' && (int) $transaction['user_id'] !== (int) session('user_id')) {
            return null;
        }
        return $transaction;
    }
}
