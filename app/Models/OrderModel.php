<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'order_no',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'total_amount',
        'status',
        'notes',
        'created_at',
        'updated_at',
    ];

    // Timestamps dikelola manual agar lebih fleksibel
    protected $useTimestamps = true;

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /** Daftar order beserta jumlah item, diurutkan terbaru */
    public function getOrderList()
    {
        return $this->select('orders.*, COUNT(order_details.id) AS total_items')
                    ->join('order_details', 'order_details.order_id = orders.id', 'left')
                    ->groupBy('orders.id')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }

    /** Detail order beserta item-itemnya */
    public function getOrderWithDetails(int $id): ?array
    {
        $order = $this->find($id);
        if (! $order) {
            return null;
        }

        $detailModel    = new OrderDetailModel();
        $order['items'] = $detailModel->getByOrderId($id);

        return $order;
    }

    /** Generate nomor order unik */
    public static function generateOrderNo(): string
    {
        return 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));
    }
}
