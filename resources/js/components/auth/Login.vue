<template>
    <Dialog v-model:visible="visible" modal :pt="{
        root: { class: 'rounded-[56px] p-[0.3rem] bg-gradient-to-b from-emerald-500 to-transparent w-full max-w-2xl mx-4 shadow-2xl' },
        header: { class: 'hidden' },
        content: { class: 'p-0 rounded-[53px]' },
        mask: { class: 'bg-slate-900/50 dark:bg-slate-950/80 backdrop-blur-sm transition-all duration-300' }
    }">
        <div class="bg-white dark:bg-slate-900 rounded-[53px] py-16 px-16 sm:px-28">
            <!-- Icon & Heading -->
            <div class="text-center mb-8">
                <div
                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-emerald-500/30">
                    <i class="pi pi-wallet text-white text-2xl"></i>
                </div>
                <h2 class="font-display text-3xl font-medium text-slate-900 dark:text-white mb-2">Selamat Datang!</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Masuk untuk melanjutkan</p>

                <!-- Role badge -->
                <div class="flex items-center justify-center gap-2 mt-3">
                    <span class="text-slate-400 dark:text-slate-500 text-sm">Masuk sebagai</span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 text-sm font-medium">
                        <i class="pi pi-user text-xs"></i>
                        Pengguna
                    </span>
                </div>
            </div>

            <!-- Error Alert -->
            <div v-if="errorMessage"
                class="mb-4 px-4 py-3 rounded-2xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                <p class="text-red-600 dark:text-red-400 text-sm text-center">{{ errorMessage }}</p>
            </div>

            <!-- Form -->
            <div>
                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Email</label>
                <InputText type="email" v-model="email" placeholder="email@anda.com" class="w-full mb-1"
                    :class="{ 'p-invalid': errors.email }" />
                <small v-if="errors.email" class="text-red-500 block mb-4">{{ errors.email }}</small>
                <div v-else class="mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Password</label>
                <Password v-model="password" placeholder="Password" :toggleMask="true" :feedback="false" fluid
                    class="mb-1" :class="{ 'p-invalid': errors.password }" />
                <small v-if="errors.password" class="text-red-500 block mb-4">{{ errors.password }}</small>
                <div v-else class="mb-4" />

                <div class="flex items-center justify-between mt-2 mb-8 gap-4">
                    <div class="flex items-center gap-2">
                        <Checkbox v-model="rememberMe" binary id="rememberMe" />
                        <label for="rememberMe" class="text-slate-600 dark:text-slate-400 cursor-pointer select-none">
                            Ingat saya
                        </label>
                    </div>
                    <span
                        class="text-emerald-600 dark:text-emerald-400 font-medium cursor-pointer hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors">
                        Lupa password?
                    </span>
                </div>

                <Button label="Masuk Sekarang" class="w-full" :loading="isLoading" :disabled="isLoading"
                    @click="doLogin" />
            </div>

            <p class="text-center text-slate-500 dark:text-slate-400 text-sm mt-8 mb-0">
                Belum punya akun?
                <a href="#"
                    class="text-emerald-600 dark:text-emerald-400 font-bold hover:text-emerald-700 dark:hover:text-emerald-300 no-underline transition-colors ml-1"
                    @click.prevent="switchToRegister">
                    Daftar Gratis
                </a>
            </p>
        </div>
    </Dialog>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
// Asumsi: File ini berisi konfigurasi axios (interceptors) yang kita buat tadi
import api from '@/api/axios'; 
import { useAuthStore } from '@/stores/auth';

// Mengimpor AxiosError untuk pengetikan (typing) error yang lebih baik
import { AxiosError } from 'axios'; 

const router = useRouter();
const authStore = useAuthStore();

const props = defineProps({
    modelValue: { type: Boolean, default: false }
});

const emit = defineEmits(['update:modelValue', 'open-register']);

const visible = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val)
});

const email = ref('');
const password = ref('');
const rememberMe = ref(false);
const isLoading = ref(false);
const errorMessage = ref('');
const errors = ref<{ email?: string; password?: string }>({});

const resetState = () => {
    errorMessage.value = '';
    errors.value = {};
};

const doLogin = async () => {
    resetState();
    isLoading.value = true;

    try {
        const { data } = await api.post('/api/login', {
            email: email.value,
            password: password.value,
            // Opsional: Kirimkan rememberMe jika backend Anda memprosesnya
            // remember: rememberMe.value 
        });

        // PENTING: Pastikan authStore ini menyimpan token ke localStorage 
        // dengan nama key 'auth_token' agar terbaca oleh axios interceptor
        authStore.setUser(data.user, data.token);

        // Bersihkan form
        email.value = '';
        password.value = '';
        rememberMe.value = false;
        
        // Tutup modal
        visible.value = false;

        // Pindah halaman
        router.push('/dashboard');

    } catch (err: unknown) {
        // Pengecekan tipe error bawaan Axios untuk TypeScript yang lebih aman
        if (err instanceof AxiosError) {
            if (err.response?.status === 422) {
                const laravelErrors = err.response.data.errors;
                errors.value = {
                    email: laravelErrors?.email?.[0],
                    password: laravelErrors?.password?.[0],
                };
            } else if (err.response?.status === 401) {
                errorMessage.value = 'Email atau password salah.';
            } else {
                errorMessage.value = err.response?.data?.message || 'Terjadi kesalahan server. Coba lagi.';
            }
        } else {
            errorMessage.value = 'Terjadi kesalahan yang tidak terduga.';
        }
    } finally {
        isLoading.value = false;
    }
};

const switchToRegister = () => {
    resetState();
    visible.value = false;
    emit('open-register');
};
</script>

<style scoped>
.font-display {
    font-family: 'DM Serif Display', serif;
}

.pi-eye {
    transform: scale(1.6);
    margin-right: 1rem;
}

.pi-eye-slash {
    transform: scale(1.6);
    margin-right: 1rem;
}
</style>