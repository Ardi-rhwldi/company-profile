<?php

namespace App\Controllers;

use App\Models\OrderModel;
use Midtrans\Config;
use Midtrans\Notification;

class Payment extends BaseController
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION') === 'true';
    }

    public function notification()
    {
        try {
            $notif = new Notification();
            
            // Signature verification
            $signatureKey = hash('sha512', 
                $notif->order_id . 
                $notif->status_code . 
                $notif->gross_amount . 
                Config::$serverKey
            );
            
            if ($signatureKey !== $notif->signature_key) {
                return $this->response->setStatusCode(403)
                    ->setJSON(['status' => 'error', 'message' => 'Invalid signature']);
            }
            
            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $order_id = $notif->order_id;
            $fraud = $notif->fraud_status;

            $orderModel = new OrderModel();
            $order = $orderModel->where('order_no', $order_id)->first();

            if (!$order) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Order not found']);
            }

            $statusChangedToProcessed = false;

            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $orderModel->update($order['id'], ['status' => 'pending']);
                    } else {
                        $orderModel->update($order['id'], ['status' => 'processed']);
                        $statusChangedToProcessed = true;
                    }
                }
            } else if ($transaction == 'settlement') {
                $orderModel->update($order['id'], ['status' => 'processed']);
                $statusChangedToProcessed = true;
            } else if ($transaction == 'pending') {
                $orderModel->update($order['id'], ['status' => 'pending']);
            } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $orderModel->update($order['id'], ['status' => 'cancelled']);
            }

            // Deduct stock if payment is successfully processed and was not processed before
            if ($statusChangedToProcessed && $order['status'] !== 'processed' && $order['status'] !== 'completed') {
                $orderDetailModel = new \App\Models\OrderDetailModel();
                $productModel = new \App\Models\ProductModel();
                
                $details = $orderDetailModel->where('order_id', $order['id'])->findAll();
                foreach ($details as $item) {
                    $product = $productModel->find($item['product_id']);
                    if ($product) {
                        $newStock = max(0, $product['stock'] - $item['qty']);
                        $productModel->update($product['id'], ['stock' => $newStock]);
                    }
                }
            }

            return $this->response->setJSON(['status' => 'success']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
