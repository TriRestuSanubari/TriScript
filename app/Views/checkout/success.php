<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8 text-center animate-slide-in">
        <div class="w-24 h-24 bg-[#22C55E] neo-border rounded-full flex items-center justify-center mx-auto mb-6 text-5xl">✓</div>
        <h1 class="text-4xl font-black mb-4">Pesanan Berhasil!</h1>
        <p class="text-xl text-gray-600 mb-6">Transaksi telah tersimpan di database.</p>
        <div class="bg-gray-50 neo-border rounded-lg p-6 mb-6 text-left space-y-3">
            <div class="flex justify-between"><span>Nomor:</span><strong><?= esc($order['invoice_number']) ?></strong></div>
            <div class="flex justify-between"><span>Total:</span><strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></div>
            <div class="flex justify-between"><span>Uang bayar:</span><strong>Rp <?= number_format($order['payment'], 0, ',', '.') ?></strong></div>
            <div class="flex justify-between text-xl border-t-2 border-black pt-3"><span>Kembalian:</span><strong class="text-[#22C55E]">Rp <?= number_format($order['change_money'], 0, ',', '.') ?></strong></div>
        </div>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="<?= site_url('transactions/' . $order['id']) ?>" class="neo-button flex-1 bg-[#F97316] px-6 py-3 rounded-lg">Lihat Struk</a>
            <a href="<?= site_url('products') ?>" class="neo-button flex-1 bg-[#22C55E] px-6 py-3 rounded-lg">Lanjut Belanja</a>
        </div>
    </div>
</div>
