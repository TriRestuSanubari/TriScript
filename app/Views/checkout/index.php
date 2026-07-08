<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-black mb-8 border-l-8 border-[#F97316] pl-4">Checkout</h1>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white neo-border rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-6">Informasi Pemesan</h2>
            <form id="checkoutForm">
                <?= csrf_field() ?>
                <div class="space-y-4">
                    <div>
                        <label class="block font-bold mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= esc($user['name'] ?? '') ?>" required class="neo-input w-full rounded-lg px-4 py-2 bg-white">
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Email</label>
                        <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required class="neo-input w-full rounded-lg px-4 py-2 bg-white">
                    </div>
                    <div>
                        <label class="block font-bold mb-2">No. Telepon</label>
                        <input type="tel" name="phone" value="<?= esc($user['phone'] ?? '') ?>" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="08123456789">
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Alamat Lengkap</label>
                        <textarea name="address" required rows="3" class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="Alamat minimal 10 karakter"></textarea>
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Metode Pembayaran</label>
                        <select name="payment_method" required class="neo-input w-full rounded-lg px-4 py-2 bg-white">
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="cod">Cash on Delivery</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-2">Uang Bayar</label>
                        <input id="payment" type="number" name="payment" min="<?= (int) $total ?>" value="<?= (int) $total ?>" required class="neo-input w-full rounded-lg px-4 py-2 bg-white">
                        <p class="mt-2 text-sm">Kembalian: <strong id="changeMoney">Rp 0</strong></p>
                    </div>
                </div>
            </form>
        </div>
        <div class="bg-white neo-border rounded-xl p-6 h-fit">
            <h2 class="text-2xl font-bold mb-6">Ringkasan Pesanan</h2>
            <div class="space-y-3 max-h-96 overflow-y-auto mb-6">
                <?php foreach($cartItems as $item): ?>
                    <div class="flex justify-between items-center py-2 border-b-2 border-gray-200">
                        <span><strong><?= esc($item['name']) ?></strong> ×<?= $item['quantity'] ?></span>
                        <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="border-t-4 border-black pt-4 space-y-2">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
                <div class="flex justify-between"><span>Pajak (10%)</span><span>Rp <?= number_format($tax, 0, ',', '.') ?></span></div>
                <div class="flex justify-between text-2xl font-black pt-2 border-t-2 border-black">
                    <span>Total</span><span class="text-[#22C55E]">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
            <button id="checkoutButton" onclick="processCheckout()" class="neo-button w-full mt-6 bg-[#22C55E] px-6 py-3 rounded-lg text-lg">Konfirmasi Pesanan →</button>
        </div>
    </div>
</div>
<script>
const transactionTotal = <?= json_encode((float) $total) ?>;
const paymentInput = document.getElementById('payment');
function updateChange() {
    const change = Math.max(0, Number(paymentInput.value) - transactionTotal);
    document.getElementById('changeMoney').textContent = 'Rp ' + change.toLocaleString('id-ID');
}
paymentInput.addEventListener('input', updateChange);
async function processCheckout() {
    const form = document.getElementById('checkoutForm');
    if (!form.reportValidity()) return;
    const button = document.getElementById('checkoutButton');
    button.disabled = true;
    button.textContent = 'Memproses...';
    try {
        const response = await fetch('<?= site_url('checkout/process') ?>', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: new FormData(form)
        });
        const data = await response.json();
        if (!response.ok || !data.success) throw new Error(data.message || 'Checkout gagal.');
        window.location.href = data.redirect;
    } catch (error) {
        alert(error.message);
        button.disabled = false;
        button.textContent = 'Konfirmasi Pesanan →';
    }
}
</script>
