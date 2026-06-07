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
            </div>

            <!-- Form -->
            <div>
                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Nama Lengkap</label>
                <InputText type="text" v-model="name" placeholder="John Doe" class="w-full mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Email</label>
                <InputText type="email" v-model="email" placeholder="email@anda.com" class="w-full mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Password</label>
                <Password v-model="password" placeholder="Min. 8 karakter" :toggleMask="true" :feedback="false" fluid
                    class="mb-4" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2 mt-4">Konfirmasi
                    Password</label>
                <Password v-model="confirmPassword" placeholder="Ulangi password" :toggleMask="true" :feedback="false"
                    fluid class="mb-8" />

                <Button label="Daftar Sekarang" class="w-full" @click="doRegister" />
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

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import Dialog from 'primevue/dialog';

const router = useRouter();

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

const doRegister = () => {
    // TODO: implement register logic
    visible.value = false;
    name.value = '';
    email.value = '';
    password.value = '';
    confirmPassword.value = '';
    router.push('/dashboard');
};

const switchToLogin = () => {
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