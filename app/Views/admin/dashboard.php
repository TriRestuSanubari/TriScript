<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <h1 class="text-4xl font-black border-l-8 border-[#F97316] pl-4">Dashboard Admin</h1>
        <div class="flex gap-2">
            <a href="<?= site_url('admin/products') ?>" class="neo-button bg-[#22C55E] px-4 py-2 rounded-lg">Kelola Produk</a>
            <a href="<?= site_url('admin/transactions') ?>" class="neo-button bg-[#F97316] px-4 py-2 rounded-lg">Laporan</a>
        </div>
    </div>
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white neo-card rounded-xl p-6"><p class="text-gray-500">Jumlah Produk</p><p class="text-4xl font-black"><?= $productCount ?></p></div>
        <div class="bg-white neo-card rounded-xl p-6"><p class="text-gray-500">Jumlah Transaksi</p><p class="text-4xl font-black"><?= $transactionCount ?></p></div>
        <div class="bg-[#22C55E] neo-card rounded-xl p-6"><p>Pendapatan Hari Ini</p><p class="text-3xl font-black">Rp <?= number_format($todayRevenue, 0, ',', '.') ?></p></div>
    </div>
    <div class="grid lg:grid-cols-2 gap-8">
        <div class="bg-white neo-border rounded-xl p-6">
            <h2 class="text-2xl font-black mb-4">Grafik Penjualan 7 Hari</h2>
            <canvas id="salesChart"></canvas>
        </div>
        <div class="bg-white neo-border rounded-xl p-6 overflow-x-auto">
            <h2 class="text-2xl font-black mb-4">Transaksi Terbaru</h2>
            <table class="w-full"><thead><tr><th class="text-left py-2">Invoice</th><th class="text-left">User</th><th class="text-right">Total</th></tr></thead><tbody>
            <?php foreach ($recentTransactions as $row): ?><tr class="border-t-2"><td class="py-3"><?= esc($row['invoice_number']) ?></td><td><?= esc($row['user_name']) ?></td><td class="text-right"><?= number_format($row['total'], 0, ',', '.') ?></td></tr><?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {type:'bar',data:{labels:<?= json_encode($chartLabels) ?>,datasets:[{label:'Pendapatan',data:<?= json_encode($chartValues) ?>,backgroundColor:'#22C55E',borderColor:'#000',borderWidth:3}]},options:{scales:{y:{beginAtZero:true}}}});
</script>
