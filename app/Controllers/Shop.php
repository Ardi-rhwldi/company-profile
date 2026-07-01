<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductCategoryModel;

class Shop extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new ProductCategoryModel();
    }

    public function index()
    {
        $categoryId = $this->request->getGet('category');
        
        $this->productModel->where('status', 1);
        if ($categoryId) {
            $this->productModel->where('category_id', $categoryId);
        }

        $data = [
            'title'      => 'Shop',
            'products'   => $this->productModel->orderBy('id', 'DESC')->findAll(),
            'categories' => $this->categoryModel->getActive(),
        ];

        return $this->renderFrontend('frontend/shop', $data);
    }

    public function detail($slug)
    {
        $product = $this->productModel->where('slug', $slug)->where('status', 1)->first();
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get related products
        $related = $this->productModel->where('category_id', $product['category_id'])
                                      ->where('id !=', $product['id'])
                                      ->where('status', 1)
                                      ->limit(4)
                                      ->findAll();

        $data = [
            'title'   => $product['name'],
            'product' => $product,
            'related' => $related,
        ];

        return $this->renderFrontend('frontend/product_detail', $data);
    }
}
