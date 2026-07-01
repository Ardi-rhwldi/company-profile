<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductCategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new ProductCategoryModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/categories/index', [
            'title'      => 'Kategori Produk',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function store()
    {
        $name = $this->request->getPost('name');
        $data = [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status') ?? 1,
        ];

        $this->categoryModel->insert($data);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->render('admin/categories/form', [
            'title'    => 'Edit Kategori',
            'category' => $this->categoryModel->find($id),
        ]);
    }

    public function update($id)
    {
        $name = $this->request->getPost('name');
        $data = [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status') ?? 1,
        ];

        $this->categoryModel->update($id, $data);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
