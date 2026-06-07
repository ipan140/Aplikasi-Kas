<template>
    <nav class="landing-nav" :class="{ 'is-dark': isDark }">
        <div class="nav-inner">

            <router-link to="/" class="nav-logo">
                <div class="logo-icon">
                    <i class="pi pi-wallet"></i>
                </div>
                <span class="logo-text">
                    Kas<span class="logo-accent">Ku</span><span class="logo-dot">.</span>
                </span>
            </router-link>

            <Menubar :model="menuItems" class="nav-menubar hidden md:flex">
                <template #item="{ item, props }">
                    <a :href="item.url" v-bind="props.action" class="nav-menu-item">
                        <i v-if="item.icon" :class="['pi', item.icon, 'nav-menu-icon']"></i>
                        <span>{{ item.label }}</span>
                    </a>
                </template>
            </Menubar>

            <div class="nav-actions">
                <Button :icon="isDark ? 'pi pi-sun' : 'pi pi-moon'" text rounded class="btn-theme-toggle"
                    :aria-label="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                    v-tooltip.bottom="isDark ? 'Mode Terang' : 'Mode Gelap'" @click="toggleDarkMode" />

                <Button icon="pi pi-bars" text rounded class="nav-hamburger md:hidden" @click="mobileMenuVisible = true"
                    aria-label="Menu" />

                <!-- Kalau sudah login tampilkan nama + dropdown -->
                <template v-if="authStore.isLoggedIn">
                    <Button :label="authStore.user?.name ?? 'User'" icon="pi pi-user" iconPos="left"
                        class="btn-masuk hidden md:inline-flex" rounded @click="toggleUserMenu" aria-haspopup="true"
                        aria-controls="user_menu_nav" />
                    <Menu ref="userMenu" id="user_menu_nav" :model="userMenuItems" popup>
                        <template #start>
                            <div
                                class="flex items-center gap-3 px-3 py-3 border-b border-surface-200 dark:border-surface-700">
                                <Avatar :label="authStore.user?.name?.charAt(0).toUpperCase() ?? 'U'" shape="circle"
                                    class="flex-shrink-0" />
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold m-0 truncate">
                                        {{ authStore.user?.name }}
                                    </p>
                                    <p class="text-xs text-surface-500 m-0 truncate">
                                        {{ authStore.user?.email }}
                                    </p>
                                </div>
                            </div>
                        </template>
                    </Menu>
                </template>

                <!-- Kalau belum login tampilkan tombol Masuk -->
                <Button v-else label="Masuk" icon="pi pi-sign-in" class="btn-masuk hidden md:inline-flex" rounded
                    @click="$emit('open-login')" />
            </div>
        </div>

        <Drawer v-model:visible="mobileMenuVisible" position="right" class="mobile-drawer" :style="{ width: '300px' }">
            <template #header>
                <div class="drawer-header">
                    <div class="logo-icon logo-icon--sm">
                        <i class="pi pi-wallet"></i>
                    </div>
                    <span class="logo-text">Kas<span class="logo-accent">Ku</span><span class="logo-dot">.</span></span>
                </div>
            </template>

            <div class="mobile-menu">
                <a v-for="item in menuItems" :key="item.label" :href="item.url" class="mobile-menu-item"
                    @click="mobileMenuVisible = false">
                    <span class="mobile-menu-icon-wrap">
                        <i :class="['pi', item.icon]"></i>
                    </span>
                    <span>{{ item.label }}</span>
                </a>
            </div>

            <div class="drawer-bottom-actions">
                <div class="drawer-theme-row">
                    <span class="drawer-theme-label">
                        <i :class="['pi', isDark ? 'pi-moon' : 'pi-sun']"></i>
                        {{ isDark ? 'Mode Gelap' : 'Mode Terang' }}
                    </span>
                    <ToggleSwitch v-model="isDark" @change="applyTheme" class="theme-switch" />
                </div>

                <!-- Mobile: sudah login -->
                <template v-if="authStore.isLoggedIn">
                    <div class="mobile-user-info">
                        <Avatar :label="authStore.user?.name?.charAt(0).toUpperCase() ?? 'U'" shape="circle"
                            class="flex-shrink-0" />
                        <div class="min-w-0">
                            <p class="text-sm font-semibold m-0 truncate text-surface-900 dark:text-white">
                                {{ authStore.user?.name }}
                            </p>
                            <p class="text-xs text-surface-500 m-0 truncate">
                                {{ authStore.user?.email }}
                            </p>
                        </div>
                    </div>
                    <Button label="Dashboard" icon="pi pi-th-large" class="btn-masuk-mobile w-full justify-center"
                        rounded @click="() => { mobileMenuVisible = false; router.push('/dashboard') }" />
                    <Button label="Keluar" icon="pi pi-sign-out" severity="danger" outlined
                        class="w-full justify-center" rounded
                        @click="() => { mobileMenuVisible = false; doLogout() }" />
                </template>

                <!-- Mobile: belum login -->
                <Button v-else label="Masuk Sekarang" icon="pi pi-sign-in"
                    class="btn-masuk-mobile w-full justify-center" rounded
                    @click="() => { mobileMenuVisible = false; $emit('open-login'); }" />
            </div>
        </Drawer>
    </nav>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import Button from 'primevue/button';
import Menubar from 'primevue/menubar';
import Drawer from 'primevue/drawer';
import ToggleSwitch from 'primevue/toggleswitch';
import Menu from 'primevue/menu';
import Avatar from 'primevue/avatar';
import { useAuthStore } from '@/stores/auth';

defineEmits(['open-login']);

const router = useRouter();
const authStore = useAuthStore();

const mobileMenuVisible = ref(false);
const isDark = ref(false);
const userMenu = ref();

const menuItems = ref([
    { label: 'Fitur', icon: 'pi-sparkles', url: '#fitur' },
    { label: 'Cara Kerja', icon: 'pi-desktop', url: '#cara-kerja' },
    { label: 'Harga', icon: 'pi-tag', url: '#harga' },
    { label: 'FAQ', icon: 'pi-question-circle', url: '#faq' },
    { label: 'Kontak', icon: 'pi-envelope', url: '#kontak' },
]);

const userMenuItems = computed(() => [
    {
        label: authStore.user?.name ?? 'User',
        items: [
            {
                label: 'Dashboard',
                icon: 'pi pi-th-large',
                command: () => router.push('/dashboard')
            },
            {
                label: 'Profil Saya',
                icon: 'pi pi-id-card',
                command: () => router.push('/profile')
            },
            { separator: true },
            {
                label: 'Keluar',
                icon: 'pi pi-sign-out',
                command: () => doLogout()
            }
        ]
    }
]);

const toggleUserMenu = (event: Event) => {
    userMenu.value.toggle(event);
};

const doLogout = async () => {
    await authStore.logout();
    router.push('/');
};

function applyTheme() {
    const html = document.documentElement;
    if (isDark.value) {
        html.classList.add('app-dark', 'p-dark');
    } else {
        html.classList.remove('app-dark', 'p-dark');
    }
    localStorage.setItem('kasku-theme', isDark.value ? 'dark' : 'light');
}

function toggleDarkMode() {
    isDark.value = !isDark.value;
    applyTheme();
}

onMounted(() => {
    const saved = localStorage.getItem('kasku-theme');
    if (saved) {
        isDark.value = saved === 'dark';
    } else {
        isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    applyTheme();
});
</script>

<style scoped>
/* ── Nav Shell ───────────────────────────────────────────── */
.landing-nav {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid #d1fae5;
    box-shadow: 0 1px 12px rgba(16, 185, 129, 0.06);
    transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
}

.landing-nav.is-dark {
    background: rgba(30, 41, 59, 0.95) !important;
    border-bottom-color: rgba(16, 185, 129, 0.15) !important;
    box-shadow: 0 1px 16px rgba(0, 0, 0, 0.3) !important;
}

.nav-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 1.5rem;
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}

/* ── Logo ────────────────────────────────────────────────── */
.nav-logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    flex-shrink: 0;
}

.logo-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #10b981, #047857);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 16px rgba(16, 185, 129, 0.4);
    transition: box-shadow 0.3s;
}

.landing-nav.is-dark .logo-icon {
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.55);
}

.logo-icon .pi {
    color: #fff;
    font-size: 0.85rem;
}

.logo-icon--sm {
    width: 30px;
    height: 30px;
    border-radius: 8px;
}

.logo-text {
    font-family: 'DM Serif Display', serif;
    font-size: 1.25rem;
    color: #065f46;
    letter-spacing: -0.3px;
    transition: color 0.3s;
}

.landing-nav.is-dark .logo-text {
    color: #a7f3d0;
}

.logo-accent {
    color: #10b981;
}

.logo-dot {
    color: #34d399;
}

/* ── Menubar ─────────────────────────────────────────────── */
:deep(.nav-menubar) {
    background: transparent;
    border: none;
    padding: 0;
    box-shadow: none;
    flex: 1;
    justify-content: center;
}

:deep(.nav-menubar .p-menubar-root-list) {
    gap: 0.25rem;
}

.nav-menu-item {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.5rem 0.85rem;
    color: #475569;
    font-weight: 600;
    font-size: 0.88rem;
    text-decoration: none;
    border-radius: 8px;
    transition: color 0.2s, background 0.2s;
}

.landing-nav.is-dark .nav-menu-item {
    color: #94a3b8;
}

.nav-menu-item:hover {
    color: #059669;
    background: rgba(16, 185, 129, 0.1);
}

.landing-nav.is-dark .nav-menu-item:hover {
    color: #34d399;
    background: rgba(16, 185, 129, 0.12);
}

.nav-menu-icon {
    font-size: 0.75rem;
    opacity: 0.65;
}

/* ── Right Actions ───────────────────────────────────────── */
.nav-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-shrink: 0;
}

:deep(.btn-theme-toggle) {
    color: #64748b;
    width: 36px;
    height: 36px;
    transition: color 0.2s, background 0.2s;
}

:deep(.btn-theme-toggle:hover) {
    color: #059669;
    background: rgba(16, 185, 129, 0.1);
}

.landing-nav.is-dark :deep(.btn-theme-toggle) {
    color: #94a3b8;
}

.landing-nav.is-dark :deep(.btn-theme-toggle:hover) {
    color: #34d399;
    background: rgba(16, 185, 129, 0.15);
}

:deep(.nav-hamburger) {
    color: #64748b;
    width: 36px;
    height: 36px;
}

:deep(.nav-hamburger:hover) {
    color: #059669;
    background: rgba(16, 185, 129, 0.1);
}

.landing-nav.is-dark :deep(.nav-hamburger) {
    color: #94a3b8;
}

:deep(.btn-masuk),
:deep(.btn-masuk-mobile) {
    background: linear-gradient(135deg, #059669, #10b981);
    border: none;
    color: #fff;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 0.5rem 1.25rem;
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
    transition: transform 0.2s, box-shadow 0.2s;
}

:deep(.btn-masuk:hover),
:deep(.btn-masuk-mobile:hover) {
    transform: translateY(-2px);
    box-shadow: 0 4px 24px rgba(16, 185, 129, 0.5);
}

/* ── Mobile User Info ────────────────────────────────────── */
.mobile-user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    background: rgba(16, 185, 129, 0.06);
    border: 1px solid rgba(16, 185, 129, 0.12);
}

/* ── Mobile Drawer ───────────────────────────────────────── */
:deep(.mobile-drawer) {
    background: #ffffff;
}

:global(.app-dark) :deep(.mobile-drawer) {
    background: #1e293b;
    border-left: 1px solid rgba(16, 185, 129, 0.2);
}

:deep(.mobile-drawer .p-drawer-header) {
    padding: 1.25rem;
    border-bottom: 1px solid #d1fae5;
    background: #ffffff;
}

:global(.app-dark) :deep(.mobile-drawer .p-drawer-header) {
    background: #1e293b;
    border-bottom-color: rgba(16, 185, 129, 0.15);
}

:deep(.mobile-drawer .p-drawer-content) {
    padding: 1rem 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0;
    background: #ffffff;
}

:global(.app-dark) :deep(.mobile-drawer .p-drawer-content) {
    background: #1e293b;
}

.drawer-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.mobile-menu {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    flex: 1;
}

.mobile-menu-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: #475569;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    border-radius: 10px;
    transition: color 0.2s, background 0.2s;
}

:global(.app-dark) .mobile-menu-item {
    color: #94a3b8;
}

.mobile-menu-item:hover {
    color: #059669;
    background: rgba(16, 185, 129, 0.08);
}

:global(.app-dark) .mobile-menu-item:hover {
    color: #34d399;
    background: rgba(16, 185, 129, 0.12);
}

.mobile-menu-icon-wrap {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: rgba(16, 185, 129, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.mobile-menu-icon-wrap .pi {
    color: #10b981;
    font-size: 0.875rem;
}

.drawer-bottom-actions {
    margin-top: auto;
    padding-top: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    border-top: 1px solid #d1fae5;
}

:global(.app-dark) .drawer-bottom-actions {
    border-top-color: rgba(16, 185, 129, 0.15);
}

.drawer-theme-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    background: rgba(16, 185, 129, 0.06);
    border: 1px solid rgba(16, 185, 129, 0.12);
}

:global(.app-dark) .drawer-theme-row {
    background: rgba(16, 185, 129, 0.06);
    border-color: rgba(16, 185, 129, 0.15);
}

.drawer-theme-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: #475569;
}

:global(.app-dark) .drawer-theme-label {
    color: #94a3b8;
}

.drawer-theme-label .pi {
    color: #10b981;
}

:deep(.theme-switch.p-toggleswitch-checked .p-toggleswitch-slider) {
    background: linear-gradient(135deg, #059669, #10b981) !important;
}

@media screen and (min-width: 768px) {
    :deep(.nav-hamburger) {
        display: none !important;
    }
}

@media screen and (max-width: 767px) {
    :deep(.nav-menubar) {
        display: none !important;
    }

    :deep(.btn-masuk) {
        display: none !important;
    }
}
</style>