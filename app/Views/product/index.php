<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <h1 class="text-4xl font-black mb-4 md:mb-0">Produk Kami</h1>
        
        <!-- Filter & Search -->
        <div class="flex flex-col sm:flex-row gap-4">
            <form method="GET" class="flex gap-2">
                <select name="category" class="neo-input rounded-lg px-4 py-2 bg-white" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $selectedCategory == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" value="<?= $search ?>" placeholder="Cari produk..." class="neo-input rounded-lg px-4 py-2 bg-white">
                <button type="submit" class="neo-button bg-black text-white px-6 py-2 rounded-lg font-bold">Cari</button>
            </form>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if(empty($products)): ?>
            <div class="col-span-full text-center py-12">
                <p class="text-xl text-gray-600">Tidak ada produk ditemukan</p>
            </div>
        <?php else: ?>
            <?php foreach($products as $product): ?>
                <div class="product-card bg-white rounded-xl p-6">
                    <a href="<?= site_url('product/' . $product['id']) ?>">
                        <div class="text-7xl mb-4 text-center"><?= product_image($product['image']) ?></div>
                        <h3 class="font-bold text-xl mb-2"><?= esc($product['name']) ?></h3>
                        <p class="text-gray-600 mb-3"><?= esc($product['category']) ?></p>
                        <div class="text-2xl font-black text-[#22C55E] mb-4">
                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        </div>
                    </a>
                    <div class="flex gap-2">
                        <a href="<?= site_url('product/' . $product['id']) ?>" class="neo-button bg-gray-200 text-black px-4 py-2 rounded-lg text-sm font-bold text-center flex-1 hover:bg-gray-300">
                            Detail
                        </a>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="neo-button bg-[#F97316] text-black px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#22C55E] flex-1">
                            + Keranjang
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function addToCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);
    
    formData.append(document.querySelector('meta[name="csrf-name"]').content, document.querySelector('meta[name="csrf-hash"]').content);
    fetch('<?= site_url('cart/add') ?>', {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('✓ Produk ditambahkan ke keranjang!');
            location.reload();
        } else {
            alert('Gagal menambahkan produk');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Sukses');
    });
}
</script>
