<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class Transactions extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Laporan Transaksi - TriScript',
            'transactions' => model(TransactionModel::class)->withUser()
                ->orderBy('transactions.created_at', 'DESC')->findAll(),
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('admin/transactions/index', $data) . view('layout/footer');
    }
}
