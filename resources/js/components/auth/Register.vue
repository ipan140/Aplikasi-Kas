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
                    <i class="pi pi-user-plus text-white text-2xl"></i>
                </div>
                <h2 class="font-display text-3xl font-medium text-slate-900 dark:text-white mb-2">Buat Akun</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Daftar gratis dan mulai kelola keuangan</p>

                <!-- Role badge -->
                <div class="flex items-center justify-center gap-2 mt-3">
                    <span class="text-slate-400 dark:text-slate-500 text-sm">Daftar sebagai</span>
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

            <!-- Success Alert -->
            <div v-if="successMessage"
                class="mb-4 px-4 py-3 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800">
                <p class="text-emerald-600 dark:text-emerald-400 text-sm text-center">{{ successMessage }}</p>
            </div>

            <!-- Form -->
            <div>
                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Nama Lengkap</label>
                <InputText type="text" v-model="name" placeholder="John Doe" class="w-full mb-1"
                    :class="{ 'p-invalid': errors.name }" />
                <small v-if="errors.name" class="text-red-500 block mb-4">{{ errors.name }}</small>
                <div v-else class="mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Email</label>
                <InputText type="email" v-model="email" placeholder="email@gmail.com" class="w-full mb-1"
                    :class="{ 'p-invalid': errors.email }" />
                <small v-if="errors.email" class="text-red-500 block mb-4">{{ errors.email }}</small>
                <div v-else class="mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Password</label>
                <Password v-model="password" placeholder="Min. 8 karakter" :toggleMask="true" :feedback="false" fluid
                    class="mb-1" :class="{ 'p-invalid': errors.password }" />
                <small v-if="errors.password" class="text-red-500 block mb-4">{{ errors.password }}</small>
                <div v-else class="mb-4" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2 mt-4">Konfirmasi
                    Password</label>
                <Password v-model="confirmPassword" placeholder="Ulangi password" :toggleMask="true" :feedback="false"
                    fluid class="mb-1" :class="{ 'p-invalid': errors.confirmPassword }" />
                <small v-if="errors.confirmPassword" class="text-red-500 block mb-4">{{ errors.confirmPassword
                    }}</small>
                <div v-else class="mb-6" />

                <!-- Terms checkbox -->
                <div class="mb-8">
                    <div class="flex items-center gap-2">
                        <Checkbox v-model="agreeTerms" binary id="agreeTerms"
                            :class="{ 'p-invalid': errors.agreeTerms }" />
                        <label for="agreeTerms"
                            class="text-slate-600 dark:text-slate-400 cursor-pointer select-none text-sm">
                            Saya menyetujui
                            <a href="#"
                                class="text-emerald-600 dark:text-emerald-400 font-medium hover:underline">Syarat &
                                Ketentuan</a>
                            yang berlaku
                        </label>
                    </div>
                    <small v-if="errors.agreeTerms" class="text-red-500 block mt-1 ml-6">{{ errors.agreeTerms }}</small>
                </div>

                <Button label="Daftar Sekarang" class="w-full" :loading="isLoading" :disabled="isLoading || !agreeTerms"
                    @click="doRegister" />
            </div>

            <p class="text-center text-slate-500 dark:text-slate-400 text-sm mt-8 mb-0">
                Sudah punya akun?
                <a href="#"
                    class="text-emerald-600 dark:text-emerald-400 font-bold hover:text-emerald-700 dark:hover:text-emerald-300 no-underline transition-colors ml-1"
                    @click.prevent="switchToLogin">
                    Masuk
                </a>
            </p>
        </div>
    </Dialog>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import Checkbox from 'primevue/checkbox';
import Dialog from 'primevue/dialog';
import api from '@/api/axios';
import { useAuthStore } from '@/stores/auth';

// Mengimpor AxiosError untuk pengetikan (typing) error yang lebih aman
import { AxiosError } from 'axios';

const router = useRouter();
const authStore = useAuthStore();

const props = defineProps({
    modelValue: { type: Boolean, default: false }
});

const emit = defineEmits(['update:modelValue', 'open-login']);

const visible = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val)
});

const name = ref('');
const email = ref('');
const password = ref('');
const confirmPassword = ref('');
const agreeTerms = ref(false);
const isLoading = ref(false);
const errorMessage = ref('');
const successMessage = ref('');
const errors = ref<{
    name?: string;
    email?: string;
    password?: string;
    confirmPassword?: string;
    agreeTerms?: string;
}>({});

const resetState = () => {
    errorMessage.value = '';
    successMessage.value = '';
    errors.value = {};
};

const doRegister = async () => {
    resetState();

    // 1. Validasi Frontend Dasar
    if (!agreeTerms.value) {
        errors.value.agreeTerms = 'Anda harus menyetujui syarat & ketentuan.';
        return;
    }

    if (password.value !== confirmPassword.value) {
        errors.value.confirmPassword = 'Konfirmasi password tidak cocok.';
        return;
    }

    isLoading.value = true;

    try {
        // 2. Request ke Backend
        const { data } = await api.post('/api/register', {
            name: name.value,
            email: email.value,
            password: password.value,
            password_confirmation: confirmPassword.value, // Laravel mengharapkan key ini
        });

        // 3. Validasi Response
        if (!data.user || !data.token) {
            throw new Error('Response tidak mengandung data user atau token.');
        }

        // 4. Simpan ke Pinia & LocalStorage
        authStore.setUser(data.user, data.token);

        // 5. Skenario Sukses
        successMessage.value = 'Akun berhasil dibuat! Mengalihkan ke dashboard...';

        // Opsional: Anda bisa menunda pengosongan form agar UI tidak berkedip kosong
        // sebelum pindah halaman, tapi cara Anda sudah oke.
        setTimeout(() => {
            name.value = '';
            email.value = '';
            password.value = '';
            confirmPassword.value = '';
            agreeTerms.value = false;
            
            visible.value = false;
            router.push('/dashboard');
        }, 1200);

    } catch (err: unknown) {
        // 6. Penanganan Error Menggunakan TypeScript Standar
        if (err instanceof AxiosError) {
            if (err.response?.status === 422) {
                // Tangkap error validasi dari Laravel
                const laravelErrors = err.response.data.errors;
                errors.value = {
                    name: laravelErrors?.name?.[0],
                    email: laravelErrors?.email?.[0],
                    password: laravelErrors?.password?.[0],
                };
            } else {
                // Tangkap error API lainnya (500, dll)
                errorMessage.value = err.response?.data?.message || 'Terjadi kesalahan server. Coba lagi.';
            }
        } else if (err instanceof Error) {
            // Tangkap error dari blok `throw new Error(...)` di atas
            errorMessage.value = err.message;
        } else {
            // Fallback terakhir
            errorMessage.value = 'Terjadi kesalahan yang tidak terduga.';
        }
    } finally {
        isLoading.value = false;
    }
};

const switchToLogin = () => {
    resetState();
    visible.value = false;
    emit('open-login');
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