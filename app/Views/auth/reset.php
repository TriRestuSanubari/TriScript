<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8">
        <h1 class="text-3xl font-black mb-6 text-center">Reset Password</h1>
        <?php if(session('errors')): ?><div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700"><?= esc(implode(' ', session('errors'))) ?></div><?php endif; ?>
        <form action="<?= site_url('reset-password') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token) ?>">
            <div>
                <label class="block font-bold mb-2">Password Baru</label>
                <input class="neo-input w-full rounded-lg px-4 py-2" type="password" name="password" required minlength="6">
            </div>
            <div>
                <label class="block font-bold mb-2">Konfirmasi Password</label>
                <input class="neo-input w-full rounded-lg px-4 py-2" type="password" name="confirm_password" required minlength="6">
            </div>
            <button class="neo-button w-full bg-[#22C55E] px-6 py-3 rounded-lg" type="submit">Simpan Password</button>
        </form>
    </div>
</div>
