<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $returnType = 'array';
    protected $allowedFields = [
        'invoice_number', 'user_id', 'customer_name', 'customer_email',
        'customer_phone', 'customer_address', 'payment_method',
        'total', 'payment', 'change_money', 'created_at',
    ];
    protected $useTimestamps = false;

    public function withUser()
    {
        return $this->select('transactions.*, users.name AS user_name')
            ->join('users', 'users.id = transactions.user_id');
    }

    public function findWithDetails(int $id): ?array
    {
        $transaction = $this->withUser()->where('transactions.id', $id)->first();
        if ($transaction) {
            $transaction['details'] = model(TransactionDetailModel::class)
                ->where('transaction_id', $id)->findAll();
        }
        return $transaction;
    }
}
