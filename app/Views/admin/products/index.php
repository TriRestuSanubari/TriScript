<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-wrap justify-between gap-4 mb-8">
        <h1 class="text-4xl font-black">Kelola Produk</h1>
        <a href="<?= site_url('admin/products/create') ?>" class="neo-button bg-[#22C55E] px-5 py-2 rounded-lg">+ Tambah Produk</a>
    </div>
    <?php if(session('success')): ?><div class="bg-green-100 neo-border p-3 rounded-lg mb-4"><?= esc(session('success')) ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="bg-red-100 neo-border p-3 rounded-lg mb-4"><?= esc(session('error')) ?></div><?php endif; ?>
    <form class="flex gap-2 mb-6"><input class="neo-input px-4 py-2 rounded-lg" name="search" value="<?= esc($search) ?>" placeholder="Cari produk"><button class="neo-button bg-black text-white px-5 rounded-lg">Cari</button></form>
    <div class="bg-white neo-border rounded-xl overflow-x-auto">
        <table class="w-full"><thead class="bg-black text-white"><tr><th class="p-4 text-left">Produk</th><th>Kategori</th><th class="text-right">Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($products as $row): ?><tr class="border-b-2 border-black">
            <td class="p-4"><div class="flex items-center gap-3"><span class="text-3xl"><?= product_image($row['image'], 'w-12 h-12 object-cover rounded') ?></span><strong><?= esc($row['name']) ?></strong></div></td>
            <td class="text-center"><?= esc($row['category'] ?? '-') ?></td><td class="text-right">Rp <?= number_format($row['price'], 0, ',', '.') ?></td><td class="text-center"><?= $row['stock'] ?></td>
            <td><div class="flex justify-center gap-3"><a class="font-bold text-blue-600" href="<?= site_url('admin/products/' . $row['id'] . '/edit') ?>">Edit</a><form action="<?= site_url('admin/products/' . $row['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Hapus produk ini?')"><?= csrf_field() ?><button class="font-bold text-red-600">Hapus</button></form></div></td>
        </tr><?php endforeach; ?>
        </tbody></table>
    </div>
</div>
