<template>
    <section id="kontak" class="cta-section py-20 px-6 lg:px-20 reveal">

        <div class="max-w-6xl mx-auto flex flex-wrap gap-12 items-center">

            <!-- Content -->
            <div class="flex-1 min-w-[260px]">

                <h2 class="font-display text-3xl lg:text-4xl text-white mb-3 mt-0">
                    Kami senang Anda bergabung dalam
                    <br />

                    perjalanan
                    <span class="text-emerald-200">
                        keuangan
                    </span>
                    ini.
                </h2>

                <p class="text-white/80 text-sm leading-relaxed mb-6 max-w-md m-0">
                    Jangan ragu menghubungi kami jika Anda punya pertanyaan
                    atau butuh bantuan. Kami siap membantu setiap langkah
                    perjalanan finansial Anda.
                </p>

                <Button label="Mulai Bergabung" icon="pi pi-arrow-right"
                    class="!bg-white !text-emerald-700 !border-none !rounded-full !px-7 !py-3.5 hover:!bg-emerald-50 transition-all"
                    @click="$emit('open-login')" />
            </div>

            <!-- Illustration -->
            <div class="relative w-[300px] h-[300px]
                       flex-shrink-0
                       mx-auto md:mx-0">

                <!-- Outer Circle -->
                <div class="absolute top-1/2 left-1/2
                           -translate-x-1/2 -translate-y-1/2
                           w-[260px] h-[260px]
                           rounded-full
                           border-2 border-dashed
                           border-white/25">
                </div>

                <!-- Inner Circle -->
                <div class="absolute top-1/2 left-1/2
                           -translate-x-1/2 -translate-y-1/2
                           w-[210px] h-[210px]
                           rounded-full
                           bg-white/10
                           backdrop-blur-sm
                           flex items-center justify-center">

                    <i class="pi pi-wallet
                               text-white/40
                               text-5xl">
                    </i>
                </div>

                <!-- User Badge -->
                <div class="float-badge absolute top-4 right-0
                           flex items-center gap-2
                           p-2.5 pr-4
                           animate-float">

                    <div class="w-8 h-8 rounded-xl
                               bg-emerald-100
                               flex items-center justify-center
                               flex-shrink-0">

                        <i class="pi pi-users
                                   text-emerald-600
                                   text-sm">
                        </i>
                    </div>

                    <div>
                        <div class="font-bold
                                   text-emerald-600
                                   text-base leading-none">
                            50K+
                        </div>

                        <div class="text-xs
                                   text-slate-500
                                   font-semibold">
                            Pengguna
                        </div>
                    </div>
                </div>

                <!-- Consultant Badge -->
                <div class="float-badge absolute bottom-4 right-[-4px]
                           flex items-center gap-2
                           p-2.5 pr-4
                           animate-float-delay">

                    <div class="w-8 h-8 rounded-xl
                               bg-amber-100
                               flex items-center justify-center
                               flex-shrink-0">

                        <i class="pi pi-star-fill
                                   text-amber-500
                                   text-sm">
                        </i>
                    </div>

                    <div>
                        <div class="font-bold
                                   text-amber-600
                                   text-base leading-none">
                            100+
                        </div>

                        <div class="text-xs
                                   text-slate-500
                                   font-semibold">
                            Konsultan
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>
</template>

<script setup>
import Button from 'primevue/button';

defineEmits(['open-login']);
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

/* Sama seperti section Paket Layanan */
.cta-section {
    background: linear-gradient(135deg,
            #047857 0%,
            #059669 55%,
            #10b981 100%);
}

/* Dark Mode Sakai */
:global(.app-dark) .cta-section,
:global(.dark) .cta-section {
    background: linear-gradient(135deg,
            #022c22 0%,
            #064e3b 50%,
            #065f46 100%);
}

.float-badge {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, .15);
    box-shadow: 0 8px 30px rgba(0, 0, 0, .15);
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}

.animate-float-delay {
    animation: float 4s ease-in-out 2s infinite;
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-10px);
    }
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