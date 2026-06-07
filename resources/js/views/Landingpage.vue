<template>
    <div
        class="mesh-bg min-h-screen bg-emerald-50/50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 overflow-x-hidden font-sans transition-colors duration-300">

        <Navbar @open-login="showLogin = true" />

        <section class="min-h-screen flex items-center px-5 sm:px-8 lg:px-20 py-20 lg:py-24 overflow-hidden relative">
            <div
                class="absolute top-10 right-10 w-[500px] h-[500px] rounded-full border border-emerald-200/40 dark:border-emerald-700/30 pointer-events-none hidden lg:block">
            </div>
            <div
                class="absolute top-20 right-20 w-[360px] h-[360px] rounded-full border border-emerald-300/25 dark:border-emerald-600/20 pointer-events-none hidden lg:block">
            </div>

            <div class="w-full max-w-[1400px] mx-auto grid lg:grid-cols-2 gap-10 lg:gap-20 items-center z-10">

                <!-- Left: Text -->
                <div class="space-y-5 lg:space-y-6 animate-slide-up">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-500/40 bg-emerald-50 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs sm:text-sm font-medium">
                        <i class="pi pi-verified text-xs"></i>
                        <span>Dipercaya 50.000+ Pengguna Indonesia</span>
                    </div>

                    <h1 class="font-display text-[2.4rem] sm:text-5xl md:text-6xl lg:text-[5rem] leading-[1.1]">
                        "Kelola <span class="text-emerald-600 dark:text-emerald-400">Keuangan</span><br />
                        Lebih <span class="text-emerald-500">Cerdas,</span><br />
                        Mudah &amp; Hemat!"
                    </h1>

                    <p class="text-slate-500 dark:text-slate-400 text-base lg:text-lg leading-relaxed max-w-xl">
                        KasKu membantu Anda mencatat pemasukan, pengeluaran, dan kas secara real-time. Laporan otomatis,
                        analitik cerdas, dan notifikasi anggaran — semua dalam satu platform.
                    </p>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <Button label="Dapatkan Akses Gratis" icon="pi pi-send"
                            class="bg-gradient-to-br from-emerald-600 to-emerald-500 border-none rounded-full px-6 py-3 text-sm sm:text-base shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition-transform"
                            @click="showLogin = true" />
                        <Button label="Lihat Demo" icon="pi pi-play-circle"
                            class="p-button-outlined text-emerald-600 dark:text-emerald-400 border-emerald-500/50 hover:bg-emerald-600 hover:text-white rounded-full px-6 py-3 text-sm sm:text-base transition-colors"
                            @click="goTo('cara-kerja')" />
                    </div>

                    <div class="flex flex-wrap gap-5 pt-4 mt-1 border-t border-emerald-100 dark:border-slate-700/50">
                        <div v-for="stat in heroStats" :key="stat.label" class="flex items-center gap-3">
                            <div
                                class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center transition-colors">
                                <i :class="['pi', stat.icon, 'text-emerald-600 dark:text-emerald-400 text-sm']"></i>
                            </div>
                            <div>
                                <div
                                    class="font-bold text-slate-800 dark:text-slate-100 text-sm sm:text-base leading-none transition-colors">
                                    {{ stat.value }}</div>
                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ stat.label }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Hero Card -->
                <div class="relative hero-right flex justify-center items-center mt-8 lg:mt-0">
                    <div
                        class="absolute w-[260px] h-[260px] sm:w-[320px] sm:h-[320px] lg:w-[340px] lg:h-[340px] rounded-full border-2 border-dashed border-emerald-300/50 dark:border-emerald-700/50 hidden sm:block">
                    </div>

                    <div
                        class="w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] lg:w-[500px] lg:h-[500px] rounded-full bg-gradient-to-br from-emerald-400/25 to-emerald-600/20 dark:from-emerald-500/10 dark:to-emerald-800/20 flex items-center justify-center relative z-10 transition-colors">
                        <div
                            class="bg-[#052e16] dark:bg-[#071f13] border border-emerald-500/20 rounded-3xl p-5 sm:p-7 lg:p-8 w-[260px] sm:w-[340px] lg:w-[420px] shadow-[0_30px_80px_rgba(0,0,0,.35)]">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <p
                                        class="text-[10px] text-emerald-400/70 font-semibold uppercase tracking-wider m-0">
                                        Saldo Bulan Ini</p>
                                    <div class="flex items-baseline gap-1.5 mt-1">
                                        <span class="text-white font-bold text-lg sm:text-xl">Rp {{
                                            formatCurrency(saldo) }}</span>
                                        <span class="text-emerald-400 text-[10px] font-bold">↑12.4%</span>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 flex items-center justify-center">
                                    <i class="pi pi-chart-line text-emerald-400 text-sm"></i>
                                </div>
                            </div>

                            <div class="flex items-end gap-1 h-10 sm:h-14 mb-4">
                                <div v-for="(bar, i) in bars" :key="i"
                                    class="flex-1 rounded-t-sm transition-all duration-300"
                                    :class="bar.active ? 'bg-gradient-to-t from-emerald-600 to-emerald-400' : 'bg-white/10'"
                                    :style="{ height: bar.h + '%' }">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-2.5 sm:p-3">
                                    <p class="text-[10px] text-slate-400 font-semibold mb-1 m-0">Pemasukan</p>
                                    <p class="text-emerald-300 font-bold text-xs sm:text-sm m-0">Rp 12,5 Jt</p>
                                </div>
                                <div class="bg-rose-500/10 border border-rose-500/20 rounded-xl p-2.5 sm:p-3">
                                    <p class="text-[10px] text-slate-400 font-semibold mb-1 m-0">Pengeluaran</p>
                                    <p class="text-rose-400 font-bold text-xs sm:text-sm m-0">Rp 7,8 Jt</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating badge: Pengguna -->
                    <div
                        class="absolute top-6 right-0 sm:-right-4 lg:-right-10 flex items-center gap-2 sm:gap-3 p-2.5 pr-4 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-emerald-500/20 animate-float z-20">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <i class="pi pi-users text-emerald-600 dark:text-emerald-400 text-base sm:text-lg"></i>
                        </div>
                        <div>
                            <div
                                class="font-bold text-emerald-600 dark:text-emerald-400 text-base sm:text-lg leading-none m-0">
                                50K+</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold mt-1 m-0">Pengguna
                            </div>
                        </div>
                    </div>

                    <!-- Floating badge: Rating -->
                    <div
                        class="absolute bottom-6 right-0 sm:-right-4 lg:-right-10 flex items-center gap-2 sm:gap-3 p-2.5 pr-4 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-emerald-500/20 animate-float-delay z-20">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-amber-50 dark:bg-amber-500/20 flex items-center justify-center flex-shrink-0 transition-colors">
                            <i class="pi pi-star-fill text-amber-500 dark:text-amber-400 text-base sm:text-lg"></i>
                        </div>
                        <div>
                            <div
                                class="font-bold text-amber-600 dark:text-amber-400 text-base sm:text-lg leading-none m-0">
                                4.9 ★</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold mt-1 m-0">Rating
                                App</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand Strip -->
        <div class="w-full bg-gradient-to-r from-emerald-800 via-emerald-600 to-emerald-800 py-7 sm:py-8 px-5 sm:px-10">
            <div
                class="flex flex-wrap items-center justify-around gap-4 sm:gap-8 max-w-6xl mx-auto opacity-80 hover:opacity-100 transition-opacity">
                <div v-for="brand in brands" :key="brand"
                    class="flex items-center gap-2 sm:gap-3 text-white font-bold text-sm sm:text-base">
                    <i :class="['pi', brandIcon(brand), 'text-base sm:text-lg text-emerald-300']"></i> {{ brand }}
                </div>
            </div>
        </div>

        <!-- <CariFiltur /> -->
        <Keunggulan />
        <SolusiKeuangan />
        <Price />
        <Kontak @open-login="showLogin = true" />
        <Faq />
        <Footer />

        <!-- Auth Dialogs -->
        <Login v-model="showLogin" @open-register="showLogin = false; showRegister = true" />
        <Register v-model="showRegister" @open-login="showRegister = false; showLogin = true" />

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Button from 'primevue/button';

import Navbar from '../components/landingcomponents/Navbar.vue';
import Keunggulan from '../components/landingcomponents/Keunggulan.vue';
import SolusiKeuangan from '../components/landingcomponents/solusikeuangan.vue';
import Price from '../components/landingcomponents/price.vue';
import Kontak from '../components/landingcomponents/Kontak.vue';
import Faq from '../components/landingcomponents/Faq.vue';
import Footer from '../components/landingcomponents/footer.vue';

// Auth components
import Login from '../components/auth/Login.vue';
import Register from '../components/auth/Register.vue';

const showLogin = ref(false);
const showRegister = ref(false);
const saldo = ref(4700000);

const heroStats = [
    { icon: 'pi-users', value: '50K+', label: 'Pengguna Aktif' },
    { icon: 'pi-database', value: 'Rp 2T+', label: 'Transaksi Dikelola' },
    { icon: 'pi-star', value: '4.9★', label: 'Rating' },
];

const bars = [
    { h: 38, active: false }, { h: 52, active: false }, { h: 33, active: false },
    { h: 68, active: false }, { h: 48, active: false }, { h: 78, active: false },
    { h: 62, active: true }, { h: 88, active: false }, { h: 73, active: false },
    { h: 83, active: false }, { h: 58, active: false }, { h: 94, active: false },
];

const brands = ['Tokopedia', 'Gojek', 'BCA', 'Mandiri', 'OVO', 'DANA'];

const brandIcon = (brandName) => {
    const map = {
        Tokopedia: 'pi-shopping-bag',
        Gojek: 'pi-car',
        BCA: 'pi-building',
        Mandiri: 'pi-building',
        OVO: 'pi-wallet',
        DANA: 'pi-credit-card'
    };
    return map[brandName] || 'pi-building';
};

const formatCurrency = (value) => {
    return (value / 1000000).toFixed(1).replace('.', ',') + ' Jt';
};

const goTo = (id) => {
    const element = document.getElementById(id);
    if (element) element.scrollIntoView({ behavior: 'smooth' });
};

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) entry.target.classList.add('in');
            });
        },
        { threshold: 0.12 }
    );
    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
});
</script>

<style scoped>
.font-sans {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.font-display {
    font-family: 'DM Serif Display', serif;
}

.mesh-bg {
    background-image:
        radial-gradient(ellipse 70% 60% at 80% 30%, rgba(16, 185, 129, 0.1) 0%, transparent 65%),
        radial-gradient(ellipse 50% 50% at 10% 80%, rgba(6, 78, 59, 0.05) 0%, transparent 70%);
}

.dark .mesh-bg {
    background-image:
        radial-gradient(ellipse 70% 60% at 80% 30%, rgba(16, 185, 129, 0.15) 0%, transparent 65%),
        radial-gradient(ellipse 50% 50% at 10% 80%, rgba(6, 78, 59, 0.2) 0%, transparent 70%);
}

.animate-slide-up {
    animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}

.animate-float-delay {
    animation: float 4s ease-in-out 2s infinite;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }
}

@media (max-width: 1024px) {
    .hero-right {
        transform: none;
    }
}

@media (max-width: 640px) {
    .hero-right {
        transform: none;
        margin-top: 1.5rem;
    }

    .font-display {
        line-height: 1.15;
    }
}
</style>