<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-black mb-8 border-l-8 border-[#F97316] pl-4">Checkout</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Shipping Form -->
        <div class="bg-white neo-border rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-6">Informasi Pengiriman</h2>
            
            <form id="checkoutForm">
                <div class="space-y-4">
                    <div>
                        <label class="block font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="John Doe">
                    </div>
                    
                    <div>
                        <label class="block font-bold mb-2">Email</label>
                        <input type="email" name="email" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="john@example.com">
                    </div>
                    
                    <div>
                        <label class="block font-bold mb-2">No. Telepon</label>
                        <input type="tel" name="phone" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="08123456789">
                    </div>
                    
                    <div>
                        <label class="block font-bold mb-2">Alamat Lengkap</label>
                        <textarea name="address" required rows="3" class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="Jl. Contoh No. 123, Jakarta"></textarea>
                    </div>
                    
                    <div>
                        <label class="block font-bold mb-2">Metode Pembayaran</label>
                        <select name="payment_method" required class="neo-input w-full rounded-lg px-4 py-2 bg-white">
                            <option value="transfer">Transfer Bank</option>
                            <option value="cod">Cash on Delivery</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div class="bg-white neo-border rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-6">Ringkasan Pesanan</h2>
            
            <div class="space-y-3 max-h-96 overflow-y-auto mb-6">
                <?php foreach($cartItems as $item): ?>
                    <div class="flex justify-between items-center py-2 border-b-2 border-gray-200">
                        <div>
                            <span class="font-bold"><?= $item['name'] ?></span>
                            <span class="text-gray-600"> x<?= $item['quantity'] ?></span>
                        </div>
                        <span>Rp <?= number_format($item['total'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="border-t-4 border-black pt-4 space-y-2">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between">
                    <span>Pajak (10%)</span>
                    <span>Rp <?= number_format($tax, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between text-2xl font-black pt-2 border-t-2 border-black">
                    <span>Total</span>
                    <span class="text-[#22C55E]">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
            
            <button onclick="processCheckout()" class="neo-button w-full mt-6 bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] transition-colors">
                Konfirmasi Pesanan →
            </button>
        </div>
    </div>
</div>

<script>
function processCheckout() {
    const form = document.getElementById('checkoutForm');
    const formData = new FormData(form);
    
    fetch('/checkout/process', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            window.location.href = '/checkout/success';
        } else {
            alert('Error: ' + JSON.stringify(data.message));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memproses pesanan');
    });
}
</script>