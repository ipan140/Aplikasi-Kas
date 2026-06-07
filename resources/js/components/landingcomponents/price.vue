<template>
    <section id="harga"
        class="py-20 px-6 lg:px-20 transition-colors duration-300 bg-emerald-50/30 dark:bg-slate-900 reveal">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-12">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-bold mb-3">
                    <i class="pi pi-tag"></i> HARGA
                </div>
                <h2 class="font-display text-4xl text-slate-800 dark:text-white mb-2">Paket yang <span
                        class="text-emerald-500">Fleksibel</span></h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Mulai gratis, upgrade kapanpun Anda butuh lebih
                    banyak fitur.</p>

                <div
                    class="inline-flex items-center gap-1 mt-6 bg-white dark:bg-slate-800 rounded-full p-1 shadow-sm border border-slate-200 dark:border-slate-700">
                    <button @click="annual = false"
                        :class="['px-5 py-2 rounded-full text-sm font-semibold transition-all border-none cursor-pointer', !annual ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white']">
                        Bulanan
                    </button>
                    <button @click="annual = true"
                        :class="['px-5 py-2 rounded-full text-sm font-semibold transition-all border-none cursor-pointer', annual ? 'bg-emerald-600 text-white shadow-lg' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white']">
                        Tahunan <span class="text-emerald-500 text-[10px] ml-1">-20%</span>
                    </button>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 items-start">
                <div v-for="(p, i) in plans" :key="i"
                    :class="[p.featured ? 'bg-slate-800 dark:bg-slate-800 border-2 border-emerald-500 scale-105 shadow-2xl' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700', 'p-7 rounded-[20px] relative transition-all duration-300']"
                    :style="{ transitionDelay: (i * .1) + 's' }">

                    <div v-if="p.featured" class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                        <span
                            class="bg-gradient-to-r from-emerald-500 to-emerald-400 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-lg">⭐
                            Paling Populer</span>
                    </div>

                    <p
                        :class="['font-bold uppercase tracking-wider text-xs mb-3 mt-2', p.featured ? 'text-emerald-400' : 'text-slate-400']">
                        {{ p.name }}</p>

                    <div class="flex items-baseline gap-1 mb-1">
                        <span class="text-sm text-slate-400">Rp</span>
                        <span
                            :class="['text-4xl font-display font-bold', p.featured ? 'text-white' : 'text-slate-800 dark:text-white']">{{
                            annual ? p.ya : p.y }}</span>
                        <span class="text-slate-500 dark:text-slate-400 text-sm">/bln</span>
                    </div>

                    <p :class="['text-sm mb-6', p.featured ? 'text-slate-300' : 'text-slate-500 dark:text-slate-400']">
                        {{ p.desc }}</p>

                    <ul class="space-y-3 mb-8 list-none p-0 m-0">
                        <li v-for="f in p.features" :key="f"
                            :class="['flex items-start gap-2 text-sm', p.featured ? 'text-slate-300' : 'text-slate-600 dark:text-slate-300']">
                            <i
                                :class="['pi pi-check mt-0.5 text-xs', p.featured ? 'text-emerald-400' : 'text-emerald-500']"></i>
                            {{ f }}
                        </li>
                    </ul>

                    <Button label="Pilih Paket"
                        :class="p.featured ? '!bg-gradient-to-br !from-emerald-600 !to-emerald-500 !border-none !rounded-full w-full' : '!bg-transparent !text-emerald-600 !border-emerald-500 !border !rounded-full w-full hover:!bg-emerald-600 hover:!text-white'" />
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';
import Button from 'primevue/button';

const annual = ref(false);
const plans = [
    { name: 'Starter', y: '0', ya: '0', featured: false, desc: 'Ideal untuk perorangan & freelancer.', features: ['1 buku kas', '50 transaksi/bulan', 'Laporan dasar', 'Export PDF', 'Support email'] },
    { name: 'Pro', y: '99K', ya: '79K', featured: true, desc: 'Untuk UMKM dan bisnis kecil berkembang.', features: ['Buku kas tak terbatas', 'Transaksi tak terbatas', 'Laporan + analitik', 'Multi-user 5 anggota', 'Integrasi Excel/PDF', 'Support 24/7'] },
    { name: 'Enterprise', y: '299K', ya: '239K', featured: false, desc: 'Untuk perusahaan dan tim besar.', features: ['Semua fitur Pro', 'Multi-cabang', 'API akses penuh', 'Custom role & permission', 'Account manager'] },
];
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

.reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity .65s ease, transform .65s ease;
}

.reveal.in {
    opacity: 1;
    transform: translateY(0);
}
</style>