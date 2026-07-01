<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductCategoryModel;

class Products extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $uploadPath = FCPATH . 'uploads/';

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new ProductCategoryModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        // Join with categories to get category name
        $this->productModel->select('products.*, product_categories.name as category_name');
        $this->productModel->join('product_categories', 'product_categories.id = products.category_id', 'left');
        
        return $this->render('admin/products/index', [
            'title'    => 'Daftar Produk',
            'products' => $this->productModel->orderBy('products.id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/products/form', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => $this->categoryModel->getActive()
        ]);
    }

    public function store()
    {
        $name = $this->request->getPost('name');
        $data = [
            'category_id'       => $this->request->getPost('category_id'),
            'name'              => $name,
            'slug'              => url_title($name, '-', true) . '-' . time(),
            'short_description' => $this->request->getPost('short_description'),
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'stock'             => $this->request->getPost('stock') ?? 0,
            'status'            => $this->request->getPost('status') ?? 1,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        }

        $this->productModel->insert($data);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->render('admin/products/form', [
            'title'      => 'Edit Produk',
            'product'    => $this->productModel->find($id),
            'categories' => $this->categoryModel->getActive()
        ]);
    }

    public function update($id)
    {
        $name = $this->request->getPost('name');
        $data = [
            'category_id'       => $this->request->getPost('category_id'),
            'name'              => $name,
            'slug'              => url_title($name, '-', true) . '-' . time(),
            'short_description' => $this->request->getPost('short_description'),
            'description'       => $this->request->getPost('description'),
            'price'             => $this->request->getPost('price'),
            'stock'             => $this->request->getPost('stock') ?? 0,
            'status'            => $this->request->getPost('status') ?? 1,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        }

        $this->productModel->update($id, $data);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
