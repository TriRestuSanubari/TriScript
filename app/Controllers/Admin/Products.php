<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        $search = trim((string) $this->request->getGet('search'));
        $model = model(ProductModel::class)->withCategory();
        if ($search !== '') {
            $model->like('products.name', $search);
        }
        $data = [
            'title' => 'Kelola Produk - TriScript',
            'products' => $model->orderBy('products.id', 'DESC')->findAll(),
            'search' => $search,
        ];
        return $this->render('admin/products/index', $data);
    }

    public function create()
    {
        return $this->render('admin/products/form', [
            'title' => 'Tambah Produk - TriScript',
            'product' => null,
            'categories' => model(CategoryModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function store()
    {
        return $this->save();
    }

    public function edit($id)
    {
        $product = model(ProductModel::class)->find((int) $id);
        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }
        return $this->render('admin/products/form', [
            'title' => 'Edit Produk - TriScript',
            'product' => $product,
            'categories' => model(CategoryModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function update($id)
    {
        return $this->save((int) $id);
    }

    public function delete($id)
    {
        $model = model(ProductModel::class);
        $product = $model->find((int) $id);
        if ($product) {
            $model->delete((int) $id);
            $this->removeImage($product['image']);
        }
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }

    private function save(?int $id = null)
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[150]',
            'category_id' => 'required|is_natural_no_zero',
            'description' => 'permit_empty|max_length[5000]',
            'price' => 'required|decimal|greater_than[0]',
            'stock' => 'required|is_natural',
            'image' => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $model = model(ProductModel::class);
        $old = $id ? $model->find($id) : null;
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'category_id' => (int) $this->request->getPost('category_id'),
            'description' => trim((string) $this->request->getPost('description')),
            'price' => (float) $this->request->getPost('price'),
            'stock' => (int) $this->request->getPost('stock'),
            'image' => $old['image'] ?? '📦',
        ];
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $name = $image->getRandomName();
            $image->move(FCPATH . 'uploads/products', $name);
            $this->removeImage($old['image'] ?? null);
            $data['image'] = $name;
        }
        $id ? $model->update($id, $data) : $model->insert($data);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil disimpan.');
    }

    private function removeImage(?string $image): void
    {
        if ($image && preg_match('/^[a-zA-Z0-9._-]+$/', $image)) {
            $path = FCPATH . 'uploads/products/' . $image;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    private function render(string $view, array $data): string
    {
        return view('layout/header', $data) . view('layout/navbar')
            . view($view, $data) . view('layout/footer');
    }
}
