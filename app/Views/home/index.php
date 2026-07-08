<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-white via-[#F9FAFB] to-white neo-border rounded-xl mb-16 p-12 overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-6xl md:text-7xl font-black mb-4 tracking-tighter">
                Makanan & Minuman
                <span class="text-[#22C55E] block">Berani & Unik</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl">
                Nikmati pengalaman belanja dengan gaya Neo-Brutal yang berbeda dari yang lain
            </p>
            <a href="<?= site_url('products') ?>" class="neo-button inline-block bg-[#F97316] text-black px-8 py-4 rounded-lg text-lg font-bold hover:bg-[#22C55E] transition-colors">
                Belanja Sekarang →
            </a>
        </div>
        <div class="absolute right-0 top-0 opacity-10">
            <div class="text-9xl">🍔</div>
        </div>
    </div>
    
    <!-- Categories -->
    <div class="mb-16">
        <h2 class="text-3xl font-black mb-8 border-l-8 border-[#F97316] pl-4">Kategori Produk</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach($categories as $category): ?>
                <a href="<?= site_url('products') ?>?category=<?= urlencode($category['name']) ?>" class="neo-card bg-white rounded-xl p-6 text-center transition-all">
                    <div class="text-5xl mb-3"><?= $category['icon'] ?></div>
                    <h3 class="font-bold text-lg"><?= $category['name'] ?></h3>
                    <p class="text-sm text-gray-600 mt-2">Lihat produk →</p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Featured Products -->
    <div>
        <h2 class="text-3xl font-black mb-8 border-l-8 border-[#22C55E] pl-4">Produk Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($featuredProducts as $product): ?>
                <div class="product-card bg-white rounded-xl p-6">
                    <div class="text-6xl mb-4"><?= product_image($product['image']) ?></div>
                    <h3 class="font-bold text-lg mb-2"><?= esc($product['name']) ?></h3>
                    <p class="text-gray-600 mb-3"><?= esc($product['category']) ?></p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-black">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        <button onclick="addToCart(<?= $product['id'] ?>)" class="neo-button bg-[#22C55E] text-black px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#F97316]">
                            +
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    const csrfName = document.querySelector('meta[name="csrf-name"]').content;
    const csrfHash = document.querySelector('meta[name="csrf-hash"]').content;
    fetch('<?= site_url('cart/add') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: new URLSearchParams({product_id: productId, quantity: 1, [csrfName]: csrfHash})
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Produk ditambahkan ke keranjang!');
            location.reload();
        }
    });
}
</script>
