<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-green-100 neo-border rounded-lg p-4 mb-6 text-green-700 font-bold animate-slide-in">
            ✓ <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Product Image Section -->
        <div class="neo-border bg-white rounded-xl p-8 sticky top-24">
            <div class="text-center">
                <div class="text-9xl mb-4"><?= product_image($product['image'], 'w-full max-h-96 object-cover rounded-lg') ?></div>
                <div class="mt-4 flex gap-2 justify-center">
                    <div class="w-16 h-16 bg-gray-100 neo-border rounded-lg flex items-center justify-center text-2xl">
                        <?= $product['image'] ?>
                    </div>
                    <div class="w-16 h-16 bg-gray-100 neo-border rounded-lg flex items-center justify-center text-2xl opacity-60">
                        <?= $product['image'] ?>
                    </div>
                    <div class="w-16 h-16 bg-gray-100 neo-border rounded-lg flex items-center justify-center text-2xl opacity-60">
                        <?= $product['image'] ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Info Section -->
        <div class="space-y-6">
            <div class="bg-white neo-border rounded-xl p-6">
                <div class="mb-4">
                    <div class="inline-block bg-[#22C55E] px-3 py-1 neo-border rounded-lg text-sm font-bold mb-3">
                        <?= $product['category'] ?>
                    </div>
                    <h1 class="text-4xl font-black mb-2"><?= esc($product['name']) ?></h1>
                    <div class="text-3xl font-black text-[#22C55E] mb-4">
                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                    </div>
                </div>
                
                <div class="border-t-4 border-black pt-4 mb-4">
                    <h2 class="font-bold text-lg mb-2">Deskripsi Produk</h2>
                    <p class="text-gray-700 leading-relaxed">
                        <?= esc($product['description']) ?>
                    </p>
                </div>
                
                <div class="border-t-4 border-black pt-4 mb-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-bold">Ketersediaan:</span>
                            <span class="text-[#22C55E] ml-2">✓ Tersedia</span>
                        </div>
                        <div>
                            <span class="font-bold">Stok:</span>
                            <span class="ml-2"><?= $product['stock'] ?> item</span>
                        </div>
                        <div>
                            <span class="font-bold">SKU:</span>
                            <span class="ml-2">TRIS<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div>
                            <span class="font-bold">Berat:</span>
                            <span class="ml-2">±250gr</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add to Cart Section -->
            <div class="bg-white neo-border rounded-xl p-6">
                <form action="<?= site_url('cart/add') ?>" method="POST" id="addToCartForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="flex items-center gap-4 mb-4">
                        <label class="font-bold">Jumlah:</label>
                        <div class="flex items-center border-4 border-black rounded-lg">
                            <button type="button" onclick="updateQuantity(-1)" class="w-10 h-10 font-bold text-xl hover:bg-gray-100">
                                -
                            </button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>" 
                                   class="w-16 text-center border-0 focus:outline-none font-bold">
                            <button type="button" onclick="updateQuantity(1)" class="w-10 h-10 font-bold text-xl hover:bg-gray-100">
                                +
                            </button>
                        </div>
                        <span class="text-sm text-gray-600">Stok: <?= $product['stock'] ?></span>
                    </div>
                    
                    <div class="bg-gray-50 p-4 neo-border rounded-lg mb-4">
                        <div class="flex justify-between mb-2">
                            <span>Harga item</span>
                            <span>Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t-2 border-black pt-2">
                            <span>Total</span>
                            <span class="text-[#22C55E]" id="totalPrice">
                                Rp <?= number_format($product['price'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="neo-button flex-1 bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] transition-colors">
                            + Tambah ke Keranjang
                        </button>
                        <button type="button" onclick="buyNow()" class="neo-button flex-1 bg-black text-white px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] hover:text-black transition-colors">
                            Beli Sekarang →
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Share Section -->
            <div class="bg-white neo-border rounded-xl p-4">
                <p class="text-center text-gray-600 text-sm">
                    Bagikan produk ini ke temanmu! 
                    <a href="#" class="text-[#22C55E] font-bold hover:underline">↪ Share</a>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Related Products Section -->
    <div class="mt-12">
        <h2 class="text-2xl font-black mb-6 border-l-8 border-[#F97316] pl-4">Produk Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php 
            // Get random related products (excluding current)
            $relatedProducts = array_filter($products ?? [], function($p) use ($product) {
                return $p['id'] != $product['id'] && $p['category'] == $product['category'];
            });
            $relatedProducts = array_slice($relatedProducts, 0, 4);
            ?>
            <?php foreach($relatedProducts as $relProduct): ?>
                <div class="product-card bg-white rounded-xl p-4">
                    <a href="<?= site_url('product/' . $relProduct['id']) ?>">
                        <div class="text-5xl text-center mb-3"><?= product_image($relProduct['image']) ?></div>
                        <h3 class="font-bold text-center mb-2"><?= esc($relProduct['name']) ?></h3>
                        <p class="text-center text-[#22C55E] font-bold">
                            Rp <?= number_format($relProduct['price'], 0, ',', '.') ?>
                        </p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
const price = <?= $product['price'] ?>;
const maxStock = <?= $product['stock'] ?>;

function updateQuantity(delta) {
    const input = document.getElementById('quantity');
    let newValue = parseInt(input.value) + delta;
    
    if (newValue < 1) newValue = 1;
    if (newValue > maxStock) newValue = maxStock;
    
    input.value = newValue;
    updateTotalPrice(newValue);
}

function updateTotalPrice(quantity) {
    const total = price * quantity;
    document.getElementById('totalPrice').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
}

function buyNow() {
    const form = document.getElementById('addToCartForm');
    
    // Kita buat input tambahan buat ngasih tau Controller kalau kita mau checkout
    const checkoutInput = document.createElement('input');
    checkoutInput.type = 'hidden';
    checkoutInput.name = 'go_to_checkout';
    checkoutInput.value = 'true';
    
    form.appendChild(checkoutInput);
    
    // Langsung submit form-nya secara normal (POST)
    form.submit();
    }

// Kalau pakai db
// function buyNow() {
//     const quantity = document.getElementById('quantity').value;
//     const form = document.getElementById('addToCartForm');
//     const formData = new FormData(form);
    
//     fetch('/cart/add', {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => response.json())
//     .then(data => {
//         if(data.success) {
//             if(confirm('Produk ditambahkan ke keranjang! Lanjut ke checkout?')) {
//                 window.location.href = '/checkout';
//             }
//         } else {
//             alert('Gagal menambahkan produk');
//         }
//     });
// }

// Prevent form submission if quantity exceeds stock
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    const quantity = parseInt(document.getElementById('quantity').value);
    if (quantity > maxStock) {
        e.preventDefault();
        alert('Jumlah melebihi stok yang tersedia!');
        return false;
    }
});
</script>
