<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductCategoryModel extends Model
{
    protected $table      = 'product_categories';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'status',
    ];

    protected $useTimestamps = true;

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /** Ambil semua kategori aktif */
    public function getActive()
    {
        return $this->where('status', 1)->orderBy('name', 'ASC')->findAll();
    }

    /** Cari berdasarkan slug */
    public function findBySlug(string $slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
