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
            </div>

            <!-- Form -->
            <div>
                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Email</label>
                <InputText type="email" v-model="email" placeholder="email@anda.com" class="w-full mb-6" />

                <label class="block text-slate-900 dark:text-white text-lg font-medium mb-2">Password</label>
                <Password v-model="password" placeholder="Password" :toggleMask="true" :feedback="false" fluid
                    class="mb-4" />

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

                <Button label="Masuk Sekarang" class="w-full" @click="doLogin" />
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

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import Checkbox from 'primevue/checkbox';
import Dialog from 'primevue/dialog';

const router = useRouter();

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

const doLogin = () => {
    // TODO: implement real login logic / auth check
    visible.value = false;
    email.value = '';
    password.value = '';
    rememberMe.value = false;
    router.push('/dashboard');
};

const switchToRegister = () => {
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