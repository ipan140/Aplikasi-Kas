<template>
    <section
        class="py-20 px-6 lg:px-20 bg-white dark:bg-slate-900 transition-colors duration-300 min-h-[50vh] flex flex-col justify-center items-center text-center">

        <div class="w-full max-w-4xl">
            <h2 class="font-display text-4xl text-slate-800 dark:text-white mb-8">
                Cari Fitur Keuangan
            </h2>

            <div
                class="flex max-w-[520px] mx-auto bg-white dark:bg-slate-800 rounded-full border border-slate-200 dark:border-slate-700 shadow-lg overflow-hidden focus-within:ring-2 focus-within:ring-emerald-500">
                <i class="pi pi-search text-slate-400 dark:text-slate-500 ml-5 my-auto"></i>
                <InputText v-model="searchQ" placeholder="Cari fitur, laporan, atau panduan..."
                    class="flex-1 !border-none !bg-transparent text-slate-700 dark:text-white !py-4 focus:!ring-0" />
                <Button label="Cari" class="!bg-emerald-600 !border-none !px-8" />
            </div>

            <div class="flex flex-wrap justify-center gap-2.5 mt-6">
                <span v-for="tag in quickTags" :key="tag"
                    class="px-4 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 border border-emerald-100 dark:border-emerald-800 cursor-pointer">
                    {{ tag }}
                </span>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';

const searchQ = ref('');
const quickTags = [
    'Laporan Keuangan', 'Catat Kas', 'Anggaran',
    'Multi-user', 'Ekspor PDF', 'Integrasi Akuntansi'
];
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}
</style>