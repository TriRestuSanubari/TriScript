<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Beranda - TriScript',
            'categories' => model(CategoryModel::class)->orderBy('name')->findAll(),
            'featuredProducts' => model(ProductModel::class)->withCategory()
                ->where('products.stock >', 0)->orderBy('products.id', 'DESC')->findAll(4),
        ];
        return view('layout/header', $data) . view('layout/navbar')
            . view('home/index', $data) . view('layout/footer');
    }

    public function about()
    {
        $data = ['title' => 'Tentang - TriScript'];
        return view('layout/header', $data) . view('layout/navbar')
            . view('home/about') . view('layout/footer');
    }
}
