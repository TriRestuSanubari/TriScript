<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8">
        <h1 class="text-3xl font-black mb-2 text-center">Login</h1>
        <p class="text-center text-gray-600 mb-8">Masuk ke akun TriScript Anda</p>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700 font-bold">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-100 neo-border rounded-lg p-3 mb-4 text-green-700 font-bold">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <form action="<?= site_url('login/process') ?>" method="POST">
            <?= csrf_field() ?>
            <?php if(session('errors')): ?><div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700"><?= esc(implode(' ', session('errors'))) ?></div><?php endif; ?>
            <div class="space-y-4">
                <div>
                    <label class="block font-bold mb-2">Email</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="user@triscript.com">
                    <p class="text-sm text-gray-500 mt-1">Demo: user@triscript.com</p>
                </div>
                
                <div>
                    <label class="block font-bold mb-2">Password</label>
                    <input type="password" name="password" required class="neo-input w-full rounded-lg px-4 py-2 bg-white" placeholder="password">
                    <p class="text-sm text-gray-500 mt-1">Demo: mau password?? cium dulu</p>
                </div>
                
                <div class="flex justify-between items-center">
                    <label class="flex items-center">
                        <input type="checkbox" class="mr-2"> Ingat saya
                    </label>
                    <a href="<?= site_url('forgot-password') ?>" class="text-[#F97316] font-bold hover:underline">Lupa password?</a>
                </div>
                
                <button type="submit" class="neo-button w-full bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] transition-colors">
                    Login →
                </button>
            </div>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600">Belum punya akun? <a href="<?= site_url('register') ?>" class="text-[#22C55E] font-bold hover:underline">Daftar sekarang</a></p>
        </div>
    </div>
</div>
