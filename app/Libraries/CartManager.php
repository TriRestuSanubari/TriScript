<?php

namespace App\Libraries;

class CartManager
{
    protected $session;
    protected $cartKey = 'cart';
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
    }
    
    /**
     * Get all cart items
     */
    public function getCart()
    {
        return $this->session->get($this->cartKey) ?? [];
    }
    
    /**
     * Add item to cart
     */
    public function addItem($productId, $quantity = 1, $productData = [])
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'quantity' => $quantity,
                'product_data' => $productData
            ];
        }
        
        $this->session->set($this->cartKey, $cart);
        return true;
    }
    
    /**
     * Update item quantity
     */
    public function updateItem($productId, $quantity)
    {
        $cart = $this->getCart();
        
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } elseif (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
        }
        
        $this->session->set($this->cartKey, $cart);
        return true;
    }
    
    /**
     * Remove item from cart
     */
    public function removeItem($productId)
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $this->session->set($this->cartKey, $cart);
        }
        
        return true;
    }
    
    /**
     * Clear all cart
     */
    public function clearCart()
    {
        $this->session->remove($this->cartKey);
        return true;
    }
    
    /**
     * Get cart total items count
     */
    public function getTotalItems()
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'quantity'));
    }
    
    /**
     * Calculate subtotal
     */
    public function calculateSubtotal($products)
    {
        $cart = $this->getCart();
        $subtotal = 0;
        
        foreach ($cart as $id => $item) {
            if (isset($products[$id])) {
                $subtotal += $products[$id]['price'] * $item['quantity'];
            }
        }
        
        return $subtotal;
    }
    
    /**
     * Calculate tax (10%)
     */
    public function calculateTax($subtotal)
    {
        return $subtotal * 0.1;
    }
    
    /**
     * Calculate total
     */
    public function calculateTotal($subtotal)
    {
        $tax = $this->calculateTax($subtotal);
        return $subtotal + $tax;
    }
    
    /**
     * Get cart items with full product data
     */
    public function getCartItems($products)
    {
        $cart = $this->getCart();
        $cartItems = [];
        
        foreach ($cart as $id => $item) {
            if (isset($products[$id])) {
                $product = $products[$id];
                $product['quantity'] = $item['quantity'];
                $product['subtotal'] = $product['price'] * $item['quantity'];
                $product['total'] = $product['subtotal'];
                $cartItems[] = $product;
            }
        }
        
        return $cartItems;
    }
    
    /**
     * Validate cart stock (for checkout)
     */
    public function validateStock($products)
    {
        $cart = $this->getCart();
        
        foreach ($cart as $id => $item) {
            if (isset($products[$id])) {
                if ($item['quantity'] > $products[$id]['stock']) {
                    return false;
                }
            }
        }
        
        return true;
    }
    
    /**
     * Get cart summary
     */
    public function getCartSummary($products)
    {
        $subtotal = $this->calculateSubtotal($products);
        $tax = $this->calculateTax($subtotal);
        $total = $subtotal + $tax;
        $items = $this->getCartItems($products);
        
        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'total_items' => $this->getTotalItems()
        ];
    }
    
    /**
     * Apply discount coupon
     */
    public function applyDiscount($code, $subtotal)
    {
        $discounts = [
            'WELCOME10' => 0.10,
            'TRISCRIPT20' => 0.20,
            'FLASH50' => 0.50
        ];
        
        if (isset($discounts[$code])) {
            return $subtotal * $discounts[$code];
        }
        
        return 0;
    }
}
