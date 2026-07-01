<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Cart extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        
        $data = [
            'title' => 'Keranjang Belanja',
            'cart'  => $cart,
            'total' => $this->calculateTotal($cart)
        ];

        return $this->renderFrontend('frontend/cart', $data);
    }

    public function add()
    {
        $productId = $this->request->getPost('product_id');
        $qty       = (int) $this->request->getPost('qty');

        if ($qty < 1) $qty = 1;

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if ($product) {
            $cart = session()->get('cart') ?? [];
            
            // Check if product already in cart
            $found = false;
            $currentCartQty = 0;
            foreach ($cart as $item) {
                if ($item['id'] == $product['id']) {
                    $currentCartQty = $item['qty'];
                    break;
                }
            }

            if ($product['stock'] < ($currentCartQty + $qty)) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi. Sisa stok: ' . $product['stock'] . ($currentCartQty > 0 ? ' (Di keranjang: ' . $currentCartQty . ')' : ''));
            }
            
            foreach ($cart as &$item) {
                if ($item['id'] == $product['id']) {
                    $item['qty'] += $qty;
                    $item['subtotal'] = $item['qty'] * $item['price'];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $cart[] = [
                    'id'       => $product['id'],
                    'name'     => $product['name'],
                    'price'    => $product['price'],
                    'image'    => $product['image'],
                    'qty'      => $qty,
                    'subtotal' => $product['price'] * $qty
                ];
            }

            session()->set('cart', $cart);
            return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang.');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart') ?? [];
        
        foreach ($cart as $key => $item) {
            if ($item['id'] == $id) {
                unset($cart[$key]);
                break;
            }
        }

        session()->set('cart', array_values($cart));
        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->remove('cart');
        return redirect()->to('/cart')->with('success', 'Keranjang dikosongkan.');
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
