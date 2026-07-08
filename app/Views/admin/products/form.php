<div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-black mb-8"><?= $product ? 'Edit' : 'Tambah' ?> Produk</h1>
    <?php if(session('errors')): ?><div class="bg-red-100 neo-border p-4 rounded-lg mb-4"><ul><?php foreach(session('errors') as $error): ?><li>• <?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form class="bg-white neo-border rounded-xl p-6 space-y-4" action="<?= $product ? site_url('admin/products/' . $product['id']) : site_url('admin/products') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div><label class="block font-bold mb-2">Nama</label><input class="neo-input w-full px-4 py-2 rounded-lg" name="name" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required></div>
        <div><label class="block font-bold mb-2">Kategori</label><select class="neo-input w-full px-4 py-2 rounded-lg" name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>" <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option><?php endforeach; ?></select></div>
        <div><label class="block font-bold mb-2">Deskripsi</label><textarea class="neo-input w-full px-4 py-2 rounded-lg" name="description" rows="4"><?= esc(old('description', $product['description'] ?? '')) ?></textarea></div>
        <div class="grid grid-cols-2 gap-4"><div><label class="block font-bold mb-2">Harga</label><input class="neo-input w-full px-4 py-2 rounded-lg" type="number" name="price" min="1" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required></div><div><label class="block font-bold mb-2">Stok</label><input class="neo-input w-full px-4 py-2 rounded-lg" type="number" name="stock" min="0" value="<?= esc(old('stock', $product['stock'] ?? '0')) ?>" required></div></div>
        <div><label class="block font-bold mb-2">Gambar (JPG/PNG/WebP, maks. 2 MB)</label><input class="neo-input w-full px-4 py-2 rounded-lg" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*"><?php if($product): ?><div class="mt-3 text-5xl"><?= product_image($product['image'], 'w-24 h-24 object-cover rounded') ?></div><?php endif; ?></div>
        <div class="flex gap-3 pt-3"><button class="neo-button bg-[#22C55E] px-6 py-3 rounded-lg">Simpan</button><a class="neo-button bg-gray-200 px-6 py-3 rounded-lg" href="<?= site_url('admin/products') ?>">Batal</a></div>
    </form>
</div>
