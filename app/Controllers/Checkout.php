<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;
use Midtrans\Config;
use Midtrans\Snap;

class Checkout extends BaseController
{
    public function __construct()
    {
        // Load Midtrans Configuration from .env
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION') === 'true';
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        if (!session()->get('customer_id')) {
            return redirect()->to('/auth/google')->with('error', 'Silakan login terlebih dahulu untuk checkout.');
        }

        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/shop')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $total = array_sum(array_column($cart, 'subtotal'));

        $data = [
            'title' => 'Checkout',
            'cart'  => $cart,
            'total' => $total
        ];

        return $this->renderFrontend('frontend/checkout', $data);
    }

    public function process()
    {
        if (!session()->get('customer_id')) {
            return redirect()->to('/auth/google');
        }

        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/shop');
        }

        $totalAmount = array_sum(array_column($cart, 'subtotal'));
        $orderNo = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        $orderModel = new OrderModel();
        $orderDetailModel = new OrderDetailModel();

        // 1. Insert Order
        $orderData = [
            'order_no'         => $orderNo,
            'customer_id'      => session()->get('customer_id'),
            'customer_name'    => $this->request->getPost('name') ?: session()->get('customer_name'),
            'customer_phone'   => $this->request->getPost('phone'),
            'customer_address' => $this->request->getPost('address'),
            'total_amount'     => $totalAmount,
            'status'           => 'pending',
            'notes'            => $this->request->getPost('notes'),
        ];

        $orderId = $orderModel->insert($orderData);

        // 2. Insert Order Details
        $itemsForMidtrans = [];
        foreach ($cart as $item) {
            $orderDetailModel->insert([
                'order_id'     => $orderId,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'qty'          => $item['qty'],
                'price'        => $item['price'],
                'subtotal'     => $item['subtotal'],
            ]);

            // Stock deduction moved to Payment webhook upon successful payment

            $itemsForMidtrans[] = [
                'id'       => $item['id'],
                'price'    => $item['price'],
                'quantity' => $item['qty'],
                'name'     => substr($item['name'], 0, 50)
            ];
        }

        // 3. Request Midtrans Snap Token
        $transaction = [
            'transaction_details' => [
                'order_id'     => $orderNo,
                'gross_amount' => $totalAmount,
            ],
            'customer_details' => [
                'first_name' => $orderData['customer_name'],
                'email'      => session()->get('customer_email'),
                'phone'      => $orderData['customer_phone'],
            ],
            'item_details' => $itemsForMidtrans
        ];

        try {
            $snapToken = Snap::getSnapToken($transaction);
            
            // Clear cart
            session()->remove('cart');

            return view('frontend/payment_process', [
                'title'     => 'Proses Pembayaran',
                'snapToken' => $snapToken,
                'orderNo'   => $orderNo,
                'clientKey' => env('MIDTRANS_CLIENT_KEY')
            ]);

        } catch (\Exception $e) {
            return redirect()->to('/cart')->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
}
