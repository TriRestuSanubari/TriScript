<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white neo-border rounded-xl p-8 text-center animate-slide-in">
        <!-- Success Icon -->
        <div class="mb-6">
            <div class="w-24 h-24 bg-[#22C55E] neo-border rounded-full flex items-center justify-center mx-auto">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>
        
        <!-- Success Message -->
        <h1 class="text-4xl font-black mb-4">Pesanan Berhasil! 🎉</h1>
        <p class="text-xl text-gray-600 mb-6">
            Terima kasih telah berbelanja di TriScript
        </p>
        
        <div class="bg-gray-50 neo-border rounded-lg p-6 mb-6 text-left">
            <h2 class="font-bold text-lg mb-3">Detail Pesanan:</h2>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nomor Pesanan:</span>
                    <span class="font-bold">#TRIS<?= date('Ymd') . rand(1000, 9999) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tanggal:</span>
                    <span class="font-bold"><?= date('d F Y H:i') ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Metode Pembayaran:</span>
                    <span class="font-bold">Transfer Bank</span>
                </div>
                <div class="border-t-2 border-black pt-2 mt-2">
                    <div class="flex justify-between font-bold">
                        <span>Total Pembayaran:</span>
                        <span class="text-[#22C55E] text-xl">Rp <?= number_format(session()->get('last_total') ?? 0, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Instructions -->
        <div class="bg-yellow-50 neo-border rounded-lg p-4 mb-6 text-left">
            <h3 class="font-bold mb-2 flex items-center">
                <span class="text-2xl mr-2">✎🗒</span> 
                Instruksi Pembayaran:
            </h3>
            <ul class="space-y-2 text-sm">
                <li>1. Transfer ke rekening BCA 1234567890 a.n TriScript</li>
                <li>2. Konfirmasi pembayaran melalui WhatsApp: 081234567890</li>
                <li>3. Sertakan nomor pesanan saat konfirmasi</li>
                <li>4. Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
            </ul>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="/products" class="neo-button flex-1 bg-[#22C55E] text-black px-6 py-3 rounded-lg font-bold text-center hover:bg-[#F97316] transition-colors">
                Lanjut Belanja →
            </a>
            <a href="/" class="neo-button flex-1 bg-black text-white px-6 py-3 rounded-lg font-bold text-center hover:bg-gray-800 transition-colors">
                Kembali ke Beranda
            </a>
        </div>
        
        <!-- Share Section -->
        <div class="mt-6 pt-6 border-t-4 border-black">
            <p class="text-gray-600 text-sm">
                Simpan nomor pesanan Anda untuk referensi nanti
            </p>
            <button onclick="copyOrderNumber()" class="mt-2 text-[#22C55E] font-bold hover:underline">
                🗐 Salin Nomor Pesanan
            </button>
        </div>
    </div>
</div>

<script>
function copyOrderNumber() {
    const orderNumber = '#TRIS<?= date('Ymd') . rand(1000, 9999) ?>';
    navigator.clipboard.writeText(orderNumber);
    alert('Nomor pesanan ' + orderNumber + ' telah disalin!');
}

// Clear cart from session after showing success page
setTimeout(() => {
    // Optional: Clear cart jika diperlukan
}, 1000);
</script>