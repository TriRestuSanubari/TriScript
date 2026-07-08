<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table = 'transaction_details';
    protected $returnType = 'array';
    protected $allowedFields = [
        'transaction_id', 'product_id', 'product_name', 'quantity', 'price', 'subtotal',
    ];
    protected $useTimestamps = false;
}
