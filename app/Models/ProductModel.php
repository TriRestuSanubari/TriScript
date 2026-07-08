<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $returnType = 'array';
    protected $allowedFields = ['category_id', 'name', 'description', 'price', 'stock', 'image'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[150]',
        'category_id' => 'required|is_natural_no_zero',
        'description' => 'permit_empty|max_length[5000]',
        'price' => 'required|decimal|greater_than[0]',
        'stock' => 'required|is_natural',
    ];

    public function withCategory()
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id', 'left');
    }

    public function findWithCategory(int $id): ?array
    {
        return $this->withCategory()->where('products.id', $id)->first();
    }
}
