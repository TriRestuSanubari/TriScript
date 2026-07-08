<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="flex flex-wrap justify-between gap-4 mb-6">
        <h1 class="text-4xl font-black">Struk Belanja</h1>
        <div class="flex gap-2">
            <a target="_blank" href="<?= site_url('transactions/' . $transaction['id'] . '/receipt') ?>" class="neo-button bg-white px-4 py-2 rounded-lg">Cetak</a>
            <a href="<?= site_url('transactions/' . $transaction['id'] . '/pdf') ?>" class="neo-button bg-[#F97316] px-4 py-2 rounded-lg">Unduh PDF</a>
        </div>
    </div>
    <div class="bg-white neo-border rounded-xl p-6">
        <div class="grid sm:grid-cols-2 gap-3 mb-6">
            <p><span class="text-gray-500">Invoice</span><br><strong><?= esc($transaction['invoice_number']) ?></strong></p>
            <p><span class="text-gray-500">Tanggal</span><br><strong><?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?></strong></p>
            <p><span class="text-gray-500">Pelanggan</span><br><strong><?= esc($transaction['customer_name']) ?></strong></p>
            <p><span class="text-gray-500">Metode</span><br><strong><?= strtoupper(esc($transaction['payment_method'])) ?></strong></p>
        </div>
        <div class="overflow-x-auto"><table class="w-full">
            <thead><tr class="border-y-4 border-black"><th class="py-3 text-left">Produk</th><th>Qty</th><th class="text-right">Harga</th><th class="text-right">Subtotal</th></tr></thead>
            <tbody><?php foreach ($transaction['details'] as $item): ?><tr class="border-b-2"><td class="py-3"><?= esc($item['product_name']) ?></td><td class="text-center"><?= $item['quantity'] ?></td><td class="text-right"><?= number_format($item['price'], 0, ',', '.') ?></td><td class="text-right"><?= number_format($item['subtotal'], 0, ',', '.') ?></td></tr><?php endforeach; ?></tbody>
        </table></div>
        <div class="mt-6 ml-auto max-w-sm space-y-2">
            <div class="flex justify-between text-xl font-black"><span>Total</span><span>Rp <?= number_format($transaction['total'], 0, ',', '.') ?></span></div>
            <div class="flex justify-between"><span>Uang bayar</span><span>Rp <?= number_format($transaction['payment'], 0, ',', '.') ?></span></div>
            <div class="flex justify-between text-[#22C55E] font-bold"><span>Kembalian</span><span>Rp <?= number_format($transaction['change_money'], 0, ',', '.') ?></span></div>
        </div>
    </div>
</div>
