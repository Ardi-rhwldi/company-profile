<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'image',
        'stock',
        'status',
    ];

    protected $useTimestamps = true;

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /** Semua produk aktif beserta nama kategori */
    public function getActiveWithCategory()
    {
        return $this->select('products.*, product_categories.name AS category_name')
                    ->join('product_categories', 'product_categories.id = products.category_id', 'left')
                    ->where('products.status', 1)
                    ->orderBy('products.created_at', 'DESC')
                    ->findAll();
    }

    /** Detail produk aktif berdasarkan slug */
    public function findActiveBySlug(string $slug)
    {
        return $this->select('products.*, product_categories.name AS category_name')
                    ->join('product_categories', 'product_categories.id = products.category_id', 'left')
                    ->where('products.slug', $slug)
                    ->where('products.status', 1)
                    ->first();
    }

    /** Semua produk (admin) beserta nama kategori */
    public function getAllWithCategory()
    {
        return $this->select('products.*, product_categories.name AS category_name')
                    ->join('product_categories', 'product_categories.id = products.category_id', 'left')
                    ->orderBy('products.created_at', 'DESC')
                    ->findAll();
    }
}
