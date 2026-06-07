<template>
    <section id="fitur" class="py-20 px-6 bg-emerald-50/30 dark:bg-slate-900 transition-colors duration-300 reveal">

        <div class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-12 lg:gap-20 items-center justify-center">

            <div
                class="grid grid-cols-2 gap-3 border-2 border-dashed border-emerald-300/30 dark:border-emerald-700/30 rounded-3xl p-3 w-full max-w-[280px] shrink-0">
                <div v-for="cell in imgCells" :key="cell.label"
                    class="h-[120px] rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-105"
                    :class="cell.bgClass">
                    <i :class="['pi', cell.icon]" class="text-3xl" :style="{ color: cell.color }"></i>
                </div>
            </div>

            <div class="w-full max-w-md">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-bold mb-5">
                    <i class="pi pi-sparkle"></i> Keunggulan Platform
                </div>

                <h2 class="font-display text-4xl lg:text-5xl text-slate-800 dark:text-white mb-8 mt-0 leading-tight">
                    <span class="text-emerald-500">Keuntungan</span> Kelola<br />Keuangan Digital
                </h2>

                <div class="space-y-6">
                    <div v-for="f in featureList" :key="f.title" class="flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform group-hover:scale-110"
                            :class="f.bgClass">
                            <i :class="['pi', f.icon, 'text-lg']" :style="{ color: f.color }"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 dark:text-slate-100 text-base mb-1 mt-0">{{ f.title }}
                            </h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed m-0">{{ f.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
<script setup>
const imgCells = [
    { icon: 'pi-money-bill', color: '#059669', bgClass: 'bg-emerald-500/10 dark:bg-emerald-500/20', label: 'Kas' },
    { icon: 'pi-chart-bar', color: '#6366f1', bgClass: 'bg-indigo-500/10 dark:bg-indigo-500/20', label: 'Laporan' },
    { icon: 'pi-bell', color: '#f59e0b', bgClass: 'bg-amber-500/10 dark:bg-amber-500/20', label: 'Notif' },
    { icon: 'pi-shield', color: '#0ea5e9', bgClass: 'bg-sky-500/10 dark:bg-sky-500/20', label: 'Keamanan' },
];

const featureList = [
    { icon: 'pi-money-bill', title: 'Pencatatan Kas Real-Time', desc: 'Catat setiap transaksi pemasukan & pengeluaran secara langsung.', bgClass: 'bg-emerald-500/10 dark:bg-emerald-500/20', color: '#059669' },
    { icon: 'pi-chart-bar', title: 'Laporan & Analitik Otomatis', desc: 'Laporan harian, mingguan, bulanan — otomatis tanpa perlu input manual.', bgClass: 'bg-indigo-500/10 dark:bg-indigo-500/20', color: '#6366f1' },
    { icon: 'pi-bell', title: 'Notifikasi Anggaran', desc: 'Alert otomatis saat pengeluaran mendekati batas anggaran Anda.', bgClass: 'bg-amber-500/10 dark:bg-amber-500/20', color: '#f59e0b' },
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