<template>
    <!-- Course/Package Cards -->
    <section id="cara-kerja" class="course-section py-20 px-6 lg:px-20">

        <div class="max-w-6xl mx-auto">

            <!-- Header -->
            <div class="w-full flex justify-center mb-12">
                <div class="text-center max-w-2xl">

                    <p class="badge-pill mb-4">
                        <i class="pi pi-th-large text-xs"></i>
                        Paket Layanan
                    </p>

                    <h2 class="font-display text-4xl text-white text-center mb-3 mt-0">
                        Solusi Keuangan Populer
                    </h2>

                    <p class="text-white/80 text-sm text-center leading-relaxed m-0">
                        Pilih paket yang sesuai kebutuhan bisnis Anda —
                        dari UMKM hingga perusahaan besar.
                    </p>

                </div>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">

                <div v-for="(c, i) in courseCards" :key="i" class="card-white text-left overflow-hidden reveal
                           bg-white dark:bg-slate-800
                           border border-slate-200 dark:border-slate-700
                           rounded-[18px]
                           shadow-[0_4px_24px_rgba(0,0,0,.07)]
                           hover:-translate-y-[5px]
                           hover:shadow-[0_14px_40px_rgba(0,0,0,.12)]
                           transition-all duration-300
                           flex flex-col" :style="{ transitionDelay: (i * .1) + 's' }">

                    <div class="h-36 flex items-center justify-center relative" :style="{ background: c.thumbBg }">

                        <i :class="'pi ' + c.icon + ' text-white/25 text-6xl'">
                        </i>

                        <span
                            class="absolute bottom-2 right-2 text-white text-xs font-bold px-2.5 py-1 rounded-full bg-white/20">
                            {{ c.users }} 👥
                        </span>
                    </div>

                    <div class="p-5 flex flex-col flex-1">

                        <p
                            class="text-emerald-600 dark:text-emerald-400 font-bold text-xs uppercase tracking-wide mb-1 mt-0">
                            {{ c.category }}
                        </p>

                        <h4 class="font-bold text-slate-800 dark:text-white text-lg mb-2 mt-0">
                            {{ c.title }}
                        </h4>

                        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed flex-1 m-0">
                            {{ c.desc }}
                        </p>

                        <div class="flex items-center justify-between mt-auto pt-5">

                            <span class="font-bold text-emerald-600 dark:text-emerald-400 text-xl">
                                {{ c.price }}
                            </span>

                            <Button label="Pilih"
                                class="!bg-gradient-to-br !from-emerald-600 !to-emerald-500 !border-none !rounded-full !px-4 !py-1.5 !text-xs" />
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- Stat Strip -->
    <div class="bg-white dark:bg-slate-900 py-12 px-6 lg:px-20 border-b border-emerald-50 dark:border-slate-800 reveal">

        <div class="max-w-5xl mx-auto">

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">

                <div v-for="s in statStrip" :key="s.label">

                    <div class="font-display text-4xl text-emerald-600 dark:text-emerald-400 mb-2">
                        {{ s.value }}
                    </div>

                    <div class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                        {{ s.label }}
                    </div>

                </div>

            </div>

        </div>
    </div>
</template>

<script setup>
import Button from 'primevue/button';

const courseCards = [
    {
        category: 'UMKM',
        title: 'Kas Harian',
        desc: 'Cocok untuk toko kecil & warung. Catat pemasukan & pengeluaran harian dengan mudah.',
        price: 'Gratis',
        users: '1.2K',
        icon: 'pi-store',
        thumbBg: 'linear-gradient(135deg,#064e3b,#065f46)'
    },
    {
        category: 'Bisnis',
        title: 'Manajemen Anggaran',
        desc: 'Kelola anggaran bulanan, lacak realisasi vs rencana secara otomatis dan akurat.',
        price: 'Rp 99K',
        users: '876',
        icon: 'pi-chart-bar',
        thumbBg: 'linear-gradient(135deg,#0f172a,#1e3a5f)'
    },
    {
        category: 'Enterprise',
        title: 'Laporan Komprehensif',
        desc: 'Laporan keuangan lengkap: arus kas, neraca, laba-rugi. Siap untuk audit & pajak.',
        price: 'Rp 299K',
        users: '432',
        icon: 'pi-file-edit',
        thumbBg: 'linear-gradient(135deg,#3b0764,#6b21a8)'
    }
];

const statStrip = [
    {
        value: '50K+',
        label: 'Pengguna Aktif'
    },
    {
        value: 'Rp 2T+',
        label: 'Total Transaksi'
    },
    {
        value: '1 Jt+',
        label: 'Transaksi/Bulan'
    },
    {
        value: '99.9%',
        label: 'Uptime Sistem'
    }
];
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

.course-section {
    background: linear-gradient(135deg,
            #047857 0%,
            #059669 55%,
            #10b981 100%);
}

:global(.app-dark) .course-section,
:global(.dark) .course-section {
    background: linear-gradient(135deg,
            #022c22 0%,
            #064e3b 50%,
            #065f46 100%);
}

.badge-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .15);
    border: 1px solid rgba(255, 255, 255, .3);
    color: rgba(255, 255, 255, .95);
    font-size: .77rem;
    font-weight: 700;
}

.card-white {
    min-height: 320px;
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