<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8 animate-slide-in">
        <h1 class="text-3xl font-black mb-2 text-center">Daftar Akun</h1>
        <p class="text-center text-gray-600 mb-8">Bergabung dengan TriScript sekarang</p>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700 font-bold">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session('errors')): ?><div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700"><?= esc(implode(' ', session('errors'))) ?></div><?php endif; ?>
        <form action="<?= site_url('register/process') ?>" method="POST" id="registerForm">
            <?= csrf_field() ?>
            <div class="space-y-4">
                <div>
                    <label class="block font-bold mb-2">Username *</label>
                    <input type="text" name="username" value="<?= esc(old('username')) ?>" required
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="username_anda">
                    <p class="text-xs text-gray-500 mt-1">Minimal 3 karakter</p>
                </div>
                
                <div>
                    <label class="block font-bold mb-2">Email *</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="email@example.com">
                </div>
                
                <div>
                    <label class="block font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= esc(old('full_name')) ?>"
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="John Doe">
                </div>
                
                <div>
                    <label class="block font-bold mb-2">No. Telepon</label>
                    <input type="tel" name="phone" value="<?= esc(old('phone')) ?>"
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="08123456789">
                </div>
                
                <div>
                    <label class="block font-bold mb-2">Password *</label>
                    <input type="password" name="password" required 
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="********">
                    <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                </div>
                
                <div>
                    <label class="block font-bold mb-2">Konfirmasi Password *</label>
                    <input type="password" name="confirm_password" required 
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="********">
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="terms" required class="mr-2 w-5 h-5">
                    <label for="terms" class="text-sm">
                        Saya menyetujui 
                        <a href="#" class="text-[#22C55E] font-bold hover:underline">Syarat & Ketentuan</a> 
                        dan 
                        <a href="#" class="text-[#22C55E] font-bold hover:underline">Kebijakan Privasi</a>
                    </label>
                </div>
                
                <button type="submit" class="neo-button w-full bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#F97316] transition-colors">
                    Daftar Sekarang →
                </button>
            </div>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-gray-600">Sudah punya akun? 
                <a href="<?= site_url('login') ?>" class="text-[#22C55E] font-bold hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.querySelector('input[name="password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok!');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('Password minimal 6 karakter!');
        return false;
    }
});
</script>
