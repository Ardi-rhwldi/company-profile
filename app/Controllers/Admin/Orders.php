<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class Orders extends BaseController
{
    protected $orderModel;
    protected $orderDetailModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/orders/index', [
            'title'  => 'Daftar Pesanan',
            'orders' => $this->orderModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function detail($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $details = $this->orderDetailModel->where('order_id', $id)->findAll();

        return $this->render('admin/orders/detail', [
            'title'   => 'Detail Pesanan #' . $order['order_no'],
            'order'   => $order,
            'details' => $details,
        ]);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $this->orderModel->update($id, ['status' => $status]);

        return redirect()->to('/admin/orders/detail/' . $id)->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
