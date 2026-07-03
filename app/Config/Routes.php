<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Home
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');

// Products
$routes->get('/products', 'Product::index');
$routes->get('/product/(:any)', 'Product::detail/$1');

// Cart
$routes->get('/cart', 'Cart::index');
$routes->post('/cart/add', 'Cart::add');
$routes->post('/cart/update', 'Cart::update');
$routes->post('/cart/remove', 'Cart::remove');

// Checkout
$routes->get('/checkout', 'Checkout::index');
$routes->post('/checkout/process', 'Checkout::process');
$routes->get('/checkout/success', 'Checkout::success');

// Auth
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::loginProcess');
$routes->get('/register', 'Auth::register');
$routes->post('/register/process', 'Auth::registerProcess');
$routes->get('/logout', 'Auth::logout');
$routes->get('/forgot-password', 'Auth::forgot');
$routes->post('/forgot/process', 'Auth::forgotProcess');

// Static pages
$routes->get('/about', 'Home::about');