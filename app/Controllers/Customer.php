<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class Customer extends BaseController
{
    public function orders()
    {
        if (!session()->get('customer_id')) {
            return redirect()->to('/auth/google');
        }

        $orderModel = new OrderModel();
        $orders = $orderModel->where('customer_id', session()->get('customer_id'))
                             ->orderBy('created_at', 'DESC')
                             ->findAll();

        $data = [
            'title'  => 'Pesanan Saya',
            'orders' => $orders
        ];

        return $this->renderFrontend('frontend/customer_orders', $data);
    }
}
