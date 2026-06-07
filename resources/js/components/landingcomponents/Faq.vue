<template>
    <section id="faq" class="bg-white dark:bg-slate-900 py-16 px-6 lg:px-20 reveal transition-colors duration-300">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-10">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-bold mb-3">
                    <i class="pi pi-question-circle"></i> FAQ
                </div>
                <h2 class="font-display text-4xl text-slate-800 dark:text-white m-0">Pertanyaan Umum</h2>
            </div>

            <div class="space-y-4">
                <div v-for="(f, i) in faqs" :key="i"
                    class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden hover:border-emerald-500/50 dark:hover:border-emerald-500/50 transition-all duration-300">

                    <button
                        class="w-full bg-transparent border-none cursor-pointer flex items-center justify-between p-5 text-left gap-4 transition-colors"
                        @click="openFaq = openFaq === i ? null : i">
                        <span class="font-semibold text-slate-700 dark:text-slate-200 text-sm">{{ f.q }}</span>
                        <i
                            :class="['pi text-emerald-500 text-xs transition-transform duration-300', openFaq === i ? 'pi-minus' : 'pi-plus']"></i>
                    </button>

                    <div class="overflow-hidden transition-all duration-300 ease-in-out"
                        :class="openFaq === i ? 'max-h-40 opacity-100' : 'max-h-0 opacity-0'">
                        <div class="px-5 pb-5 pt-0">
                            <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed m-0">{{ f.a }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';

const openFaq = ref(null);

const faqs = [
    { q: 'Apakah data keuangan saya aman?', a: 'Ya, dilindungi enkripsi AES-256 standar bank + backup otomatis harian di server Indonesia.' },
    { q: 'Bisa untuk beberapa bisnis sekaligus?', a: 'Bisa! Paket Pro & Enterprise mendukung buku kas tak terbatas dalam satu akun.' },
    { q: 'Apakah ada biaya tersembunyi?', a: 'Tidak ada. Paket Starter sepenuhnya gratis tanpa batas waktu.' },
    { q: 'Bagaimana cara ekspor laporan?', a: 'Ekspor ke Excel atau PDF dengan satu klik dari dashboard kapanpun Anda mau.' },
    { q: 'Apakah bisa diakses dari ponsel?', a: 'Ya! Tersedia versi web responsif dan aplikasi mobile iOS & Android.' },
];
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

/* Animasi Reveal */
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