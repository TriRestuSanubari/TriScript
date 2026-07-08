<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8 animate-slide-in">
        <h1 class="text-3xl font-black mb-2 text-center">Lupa Password</h1>
        <p class="text-center text-gray-600 mb-8">
            Masukkan email Anda untuk mereset password
        </p>
        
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
        
        <?php if(session('errors')): ?><div class="bg-red-100 neo-border rounded-lg p-3 mb-4 text-red-700"><?= esc(implode(' ', session('errors'))) ?></div><?php endif; ?>
        
        <form action="<?= site_url('forgot/process') ?>" method="POST" id="forgotForm">
            <?= csrf_field() ?>
            <div class="space-y-4">
                <div>
                    <label class="block font-bold mb-2">Email Address *</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required
                           class="neo-input w-full rounded-lg px-4 py-2 bg-white" 
                           placeholder="email@example.com">
                </div>
                
                <div class="bg-blue-50 neo-border rounded-lg p-4">
                    <p class="text-sm text-gray-700">
                        <span class="font-bold">Petunjuk:</span><br>
                        1. Masukkan email yang terdaftar<br>
                        2. Kami akan mengirim link reset password<br>
                        3. Link valid selama 1 jam<br>
                        4. Cek folder Spam jika tidak menerima email
                    </p>
                </div>
                
                <button type="submit" class="neo-button w-full bg-[#F97316] text-black px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#22C55E] transition-colors">
                    Kirim Link Reset →
                </button>
                
                <div class="text-center mt-4">
                    <a href="<?= site_url('login') ?>" class="text-gray-600 hover:text-[#22C55E] font-bold">
                        ← Kembali ke Login
                    </a>
                </div>
            </div>
        </form>
        
        <!-- Demo Info -->
        <div class="mt-6 p-4 bg-gray-100 neo-border rounded-lg">
            <p class="text-sm font-bold mb-2">📧 informasi:</p>
            <p class="text-xs text-gray-600">
                - Link reset password akan dikirim ke email yang terdaftar dan berlaku selama 1 jam.<br>
                - Jika email tidak ditemukan di Inbox, silakan periksa folder Spam atau Promosi.
            </p>
        </div>
    </div>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', function(e) {
    const email = document.querySelector('input[name="email"]').value;
    
    if (!email) {
        e.preventDefault();
        alert('Email harus diisi!');
        return false;
    }
    
    if (!email.includes('@') || !email.includes('.')) {
        e.preventDefault();
        alert('Email tidak valid!');
        return false;
    }
    
});
</script>
