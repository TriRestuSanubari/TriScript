<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $category = trim((string) $this->request->getGet('category'));
        $search = trim((string) $this->request->getGet('search'));
        $model = model(ProductModel::class)->withCategory();

        if ($category !== '') {
            $model->where('categories.name', $category);
        }
        if ($search !== '') {
            $model->groupStart()->like('products.name', $search)
                ->orLike('products.description', $search)->groupEnd();
        }

        $data = [
            'title' => 'Produk - TriScript',
            'products' => $model->orderBy('products.created_at', 'DESC')->findAll(),
            'categories' => array_column(model(CategoryModel::class)->orderBy('name')->findAll(), 'name'),
            'selectedCategory' => $category,
            'search' => $search,
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('product/index', $data) . view('layout/footer');
    }

    public function detail($id)
    {
        $model = model(ProductModel::class);
        $product = $model->findWithCategory((int) $id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title' => $product['name'] . ' - TriScript',
            'product' => $product,
            'products' => $model->withCategory()
                ->where('products.category_id', $product['category_id'])->findAll(),
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('product/detail', $data) . view('layout/footer');
    }
}
