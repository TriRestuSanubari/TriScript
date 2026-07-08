<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-black mb-8 border-l-8 border-[#F97316] pl-4">Keranjang Belanja</h1>
    
    <?php if(empty($cartItems)): ?>
        <div class="text-center py-12">
            <div class="text-6xl mb-4">🛒</div>
            <p class="text-xl text-gray-600 mb-4">Keranjang belanja masih kosong</p>
            <a href="<?= site_url('products') ?>" class="neo-button inline-block bg-[#22C55E] text-black px-8 py-3 rounded-lg font-bold">
                Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white neo-border rounded-xl overflow-hidden">
            <!-- Cart Items -->
            <div class="divide-y-4 divide-black">
                <?php foreach($cartItems as $item): ?>
                    <div class="cart-item p-6">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex items-center gap-4 flex-1">
                                <div class="text-4xl"><?= product_image($item['image'], 'w-16 h-16 object-cover rounded-lg') ?></div>
                                <div>
                                    <h3 class="font-bold text-xl"><?= $item['name'] ?></h3>
                                    <p class="text-gray-600">Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <form action="<?= site_url('cart/update') ?>" method="POST" class="flex items-center gap-2">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <button type="button" onclick="updateQuantity(this, -1)" class="neo-button w-8 h-8 flex items-center justify-center bg-gray-200 rounded-lg font-bold">-</button>
                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="w-16 text-center neo-input rounded-lg py-1" onchange="this.form.submit()">
                                    <button type="button" onclick="updateQuantity(this, 1)" class="neo-button w-8 h-8 flex items-center justify-center bg-gray-200 rounded-lg font-bold">+</button>
                                </form>
                                
                                <div class="text-right min-w-[120px]">
                                    <p class="font-bold text-lg">Rp <?= number_format($item['total'], 0, ',', '.') ?></p>
                                </div>
                                
                                <form action="<?= site_url('cart/remove') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="text-red-600 font-bold hover:text-red-800">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Cart Summary -->
            <div class="bg-gray-50 p-6 border-t-4 border-black">
                <div class="max-w-md ml-auto">
                    <div class="flex justify-between mb-3">
                        <span class="font-bold">Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between mb-3">
                        <span class="font-bold">Pajak (10%)</span>
                        <span>Rp <?= number_format($tax, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-2xl font-black pt-3 border-t-4 border-black">
                        <span>Total</span>
                        <span class="text-[#22C55E]">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    
                    <div class="mt-6">
                        <a href="<?= site_url('checkout') ?>" class="neo-button block text-center bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] transition-colors">
                            Lanjut ke Pembayaran →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateQuantity(button, delta) {
    const form = button.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    let newValue = parseInt(input.value) + delta;
    if (newValue >= 1) {
        input.value = newValue;
        form.submit();
    }
}
</script>
