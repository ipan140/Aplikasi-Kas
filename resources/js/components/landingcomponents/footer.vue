<template>
    <footer class="footer-section py-12 px-6 lg:px-20">

        <div class="max-w-6xl mx-auto">

            <!-- Top Footer -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">

                <!-- Brand -->
                <div class="lg:col-span-2">

                    <div class="flex items-center gap-3 mb-4">

                        <div
                            class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center">

                            <i class="pi pi-wallet text-white text-lg"></i>

                        </div>

                        <span class="font-display text-2xl text-white">
                            KasKu<span class="text-emerald-100">.</span>
                        </span>

                    </div>

                    <p class="text-white/75 text-sm leading-relaxed max-w-sm m-0">
                        Solusi manajemen keuangan modern untuk UMKM Indonesia.
                        Kelola transaksi, laporan, dan pertumbuhan bisnis
                        dalam satu platform.
                    </p>

                    <!-- Social Media -->
                    <div class="flex gap-3 mt-6">

                        <a href="#" class="social-btn">
                            <i class="pi pi-facebook"></i>
                        </a>

                        <a href="#" class="social-btn">
                            <i class="pi pi-instagram"></i>
                        </a>

                        <a href="#" class="social-btn">
                            <i class="pi pi-linkedin"></i>
                        </a>

                        <a href="#" class="social-btn">
                            <i class="pi pi-twitter"></i>
                        </a>

                    </div>

                </div>

                <!-- Menu -->
                <div v-for="col in footerCols" :key="col.title">

                    <h5 class="footer-title">
                        {{ col.title }}
                    </h5>

                    <ul class="space-y-3 list-none p-0 m-0">

                        <li v-for="link in col.links" :key="link">

                            <a href="#" class="footer-link">

                                {{ link }}

                            </a>

                        </li>

                    </ul>

                </div>

            </div>

            <!-- Bottom -->
            <div class="border-t border-white/15 mt-10 pt-6
                       flex flex-col md:flex-row
                       items-center justify-between gap-4">

                <p class="text-white/60 text-xs m-0">
                    © 2025 KasKu. Semua hak cipta dilindungi.
                </p>

                <div class="flex items-center gap-6 flex-wrap justify-center">

                    <a href="#" class="footer-bottom-link">
                        Privacy Policy
                    </a>

                    <a href="#" class="footer-bottom-link">
                        Terms of Service
                    </a>

                    <a href="#" class="footer-bottom-link">
                        Cookies
                    </a>

                </div>

            </div>

        </div>

    </footer>
</template>

<script setup>
const footerCols = [
    {
        title: 'Produk',
        links: [
            'Fitur',
            'Harga',
            'Integrasi',
            'Roadmap'
        ]
    },
    {
        title: 'Perusahaan',
        links: [
            'Tentang Kami',
            'Blog',
            'Karir',
            'Press'
        ]
    },
    {
        title: 'Bantuan',
        links: [
            'Dokumentasi',
            'API',
            'Status Sistem',
            'Kontak'
        ]
    }
];
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

/* Emerald Gradient */
.footer-section {
    background: linear-gradient(135deg,
            #047857 0%,
            #059669 50%,
            #10b981 100%);
}

.footer-title {
    color: #ffffff;
    font-size: .95rem;
    font-weight: 700;
    margin: 0 0 1rem;
}

.footer-link {
    color: rgba(255, 255, 255, .75);
    font-size: .875rem;
    text-decoration: none;
    transition: all .25s ease;
}

.footer-link:hover {
    color: #ffffff;
    padding-left: 4px;
}

.footer-bottom-link {
    color: rgba(255, 255, 255, .65);
    font-size: .75rem;
    text-decoration: none;
    transition: all .25s ease;
}

.footer-bottom-link:hover {
    color: #ffffff;
}

.social-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .18);
    color: rgba(255, 255, 255, .85);

    display: flex;
    align-items: center;
    justify-content: center;

    transition: all .25s ease;
    text-decoration: none;
}

.social-btn:hover {
    background: rgba(255, 255, 255, .2);
    border-color: rgba(255, 255, 255, .35);
    color: #ffffff;
    transform: translateY(-2px);
}
</style>