<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-black border-l-8 border-[#22C55E] pl-4">Riwayat Transaksi</h1>
    </div>
    <?php if (!$transactions): ?>
        <div class="bg-white neo-border rounded-xl p-10 text-center">Belum ada transaksi.</div>
    <?php else: ?>
        <div class="bg-white neo-border rounded-xl overflow-x-auto">
            <table class="w-full">
                <thead class="bg-black text-white"><tr><th class="p-4 text-left">Invoice</th><th class="p-4 text-left">Tanggal</th><th class="p-4 text-right">Total</th><th class="p-4">Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($transactions as $row): ?>
                    <tr class="border-b-2 border-black">
                        <td class="p-4 font-bold"><?= esc($row['invoice_number']) ?></td>
                        <td class="p-4"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                        <td class="p-4 text-right">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                        <td class="p-4 text-center"><a class="font-bold text-[#22C55E]" href="<?= site_url('transactions/' . $row['id']) ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
