<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('products', 'Product::index');
$routes->get('product/(:num)', 'Product::detail/$1');

$routes->get('cart', 'Cart::index');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/update', 'Cart::update');
$routes->post('cart/remove', 'Cart::remove');

$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::loginProcess');
$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::registerProcess');
$routes->get('forgot-password', 'Auth::forgot');
$routes->post('forgot/process', 'Auth::forgotProcess');
$routes->get('reset-password/(:segment)', 'Auth::reset/$1');
$routes->post('reset-password', 'Auth::resetProcess');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout/process', 'Checkout::process');
    $routes->get('checkout/success', 'Checkout::success');
    $routes->get('transactions', 'Transactions::index');
    $routes->get('transactions/(:num)', 'Transactions::show/$1');
    $routes->get('transactions/(:num)/receipt', 'Transactions::receipt/$1');
    $routes->get('transactions/(:num)/pdf', 'Transactions::pdf/$1');
});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('products', 'Products::index');
    $routes->get('products/create', 'Products::create');
    $routes->post('products', 'Products::store');
    $routes->get('products/(:num)/edit', 'Products::edit/$1');
    $routes->post('products/(:num)', 'Products::update/$1');
    $routes->post('products/(:num)/delete', 'Products::delete/$1');
    $routes->get('transactions', 'Transactions::index');
});
