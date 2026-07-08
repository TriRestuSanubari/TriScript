<nav class="bg-white border-b-4 border-black sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?= site_url('/') ?>" class="text-2xl font-black tracking-tighter">
                    Tri<span class="text-[#22C55E]">Script</span>
                </a>
                <div class="ml-10 hidden md:flex space-x-8">
                    <a href="<?= site_url('/') ?>" class="text-black font-bold hover:text-[#22C55E]">Beranda</a>
                    <a href="<?= site_url('products') ?>" class="text-black font-bold hover:text-[#22C55E]">Produk</a>
                    <a href="<?= site_url('about') ?>" class="text-black font-bold hover:text-[#22C55E]">Tentang</a>
                </div>
            </div>

            <!-- Cart & Auth -->
            <div class="flex items-center space-x-4">
                
                <!-- Cart -->
                <a href="<?= site_url('cart') ?>" class="relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 21v-6"/>
                    </svg>

                    <?php 
                    $cart = session()->get('cart');
                    $cartCount = $cart ? array_sum(array_column($cart, 'quantity')) : 0;
                    ?>
                    <?php if($cartCount > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-[#F97316] text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center border-2 border-black">
                            <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- USER -->
                <?php if(session()->get('isLoggedIn')): ?>
                    <div class="relative">

                        <button onclick="toggleDropdown()"
                            class="bg-[#22C55E] text-black px-4 py-2 rounded-lg font-bold border-4 border-black">
                            <?= session()->get('username') ?>
                        </button>

                        <!-- DROPDOWN -->
                        <div id="dropdownMenu"
                             class="absolute right-0 mt-2 w-48 bg-white border-4 border-black rounded-lg shadow-lg hidden">
                            <?php if(session('role') === 'admin'): ?>
                                <a href="<?= site_url('admin') ?>" class="block px-4 py-2 font-bold hover:bg-[#22C55E]">Dashboard</a>
                            <?php endif; ?>
                            <a href="<?= site_url('transactions') ?>" class="block px-4 py-2 font-bold hover:bg-[#22C55E]">Riwayat</a>
                            <form action="<?= site_url('logout') ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full text-left px-4 py-2 font-bold hover:bg-[#F97316]">Logout</button>
                            </form>
                        </div>

                    </div>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>"
                       class="bg-black text-white px-4 py-2 rounded-lg font-bold border-4 border-black hover:bg-[#22C55E] hover:text-black">
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- SCRIPT -->
<script>
function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    menu.classList.toggle("hidden");
}

// klik di luar = nutup dropdown
window.addEventListener("click", function(e) {
    const button = e.target.closest("button");
    const menu = document.getElementById("dropdownMenu");

    if (menu && !button && !menu.contains(e.target)) {
        menu.classList.add("hidden");
    }
});
</script>
