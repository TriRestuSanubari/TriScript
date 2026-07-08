<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $sales = $db->table('transactions')
            ->select('DATE(created_at) AS sale_date, SUM(total) AS revenue, COUNT(*) AS total_transactions')
            ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-6 days')))
            ->groupBy('DATE(created_at)')->orderBy('sale_date')->get()->getResultArray();
        $today = $db->table('transactions')->selectSum('total')
            ->where('created_at >=', date('Y-m-d 00:00:00'))->get()->getRowArray();
        $data = [
            'title' => 'Dashboard Admin - TriScript',
            'productCount' => model(ProductModel::class)->countAllResults(),
            'transactionCount' => model(TransactionModel::class)->countAllResults(),
            'todayRevenue' => (float) ($today['total'] ?? 0),
            'recentTransactions' => model(TransactionModel::class)->withUser()
                ->orderBy('transactions.created_at', 'DESC')->findAll(5),
            'chartLabels' => array_column($sales, 'sale_date'),
            'chartValues' => array_map('floatval', array_column($sales, 'revenue')),
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('admin/dashboard', $data) . view('layout/footer');
    }
}
