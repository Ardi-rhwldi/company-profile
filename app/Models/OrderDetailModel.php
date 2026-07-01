<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderDetailModel extends Model
{
    protected $table      = 'order_details';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'order_id',
        'product_id',
        'product_name',
        'qty',
        'price',
        'subtotal',
    ];

    // Tabel ini tidak memiliki kolom timestamps
    protected $useTimestamps = false;

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /** Ambil semua item berdasarkan order_id */
    public function getByOrderId(int $orderId): array
    {
        return $this->select('order_details.*, products.image AS product_image')
                    ->join('products', 'products.id = order_details.product_id', 'left')
                    ->where('order_details.order_id', $orderId)
                    ->findAll();
    }

    /**
     * Simpan banyak item sekaligus. (menggunakan fungsi bawaan CI4 Model)
     */
}
