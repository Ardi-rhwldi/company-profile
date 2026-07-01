<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===================== FRONTEND =====================
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/services', 'Home::services');
$routes->get('/gallery', 'Home::gallery');
$routes->get('/contact', 'Home::contact');

// ===================== E-COMMERCE FRONTEND =====================
$routes->get('/shop', 'Shop::index');
$routes->get('/shop/product/(:segment)', 'Shop::detail/$1');

$routes->get('/cart', 'Cart::index');
$routes->post('/cart/add', 'Cart::add');
$routes->get('/cart/remove/(:segment)', 'Cart::remove/$1');
$routes->get('/cart/clear', 'Cart::clear');

$routes->get('/checkout', 'Checkout::index');
$routes->post('/checkout/process', 'Checkout::process');

$routes->post('/payment/notification', 'Payment::notification'); // Midtrans Webhook

// ===================== GOOGLE AUTH =====================
$routes->get('/auth/google', 'Auth::googleLogin');
$routes->get('/auth/callback', 'Auth::googleCallback');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/customer/orders', 'Customer::orders');

// ===================== ADMIN AUTH =====================
$routes->get('/admin/login', 'Admin\Auth::login');
$routes->post('/admin/login', 'Admin\Auth::loginProcess');
$routes->get('/admin/logout', 'Admin\Auth::logout');

// ===================== ADMIN (protected) =====================
$routes->group('/admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Company
    $routes->get('company', 'Admin\Company::index');
    $routes->post('company/update', 'Admin\Company::update');

    // Services
    $routes->get('services', 'Admin\Services::index');
    $routes->get('services/create', 'Admin\Services::create');
    $routes->post('services/store', 'Admin\Services::store');
    $routes->get('services/edit/(:num)', 'Admin\Services::edit/$1');
    $routes->post('services/update/(:num)', 'Admin\Services::update/$1');
    $routes->get('services/delete/(:num)', 'Admin\Services::delete/$1');

    // Gallery
    $routes->get('gallery', 'Admin\Gallery::index');
    $routes->get('gallery/create', 'Admin\Gallery::create');
    $routes->post('gallery/store', 'Admin\Gallery::store');
    $routes->get('gallery/edit/(:num)', 'Admin\Gallery::edit/$1');
    $routes->post('gallery/update/(:num)', 'Admin\Gallery::update/$1');
    $routes->get('gallery/delete/(:num)', 'Admin\Gallery::delete/$1');

    // E-Commerce: Categories
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/create', 'Admin\Categories::create');
    $routes->post('categories/store', 'Admin\Categories::store');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->get('categories/delete/(:num)', 'Admin\Categories::delete/$1');

    // E-Commerce: Products
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/create', 'Admin\Products::create');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Products::delete/$1');

    // E-Commerce: Orders
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/detail/(:num)', 'Admin\Orders::detail/$1');
    $routes->post('orders/update_status/(:num)', 'Admin\Orders::updateStatus/$1');

    // Users
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');
});
