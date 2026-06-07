<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useLayout } from '@/layout/composables/layout'
import { useAuthStore } from '@/stores/auth'
import AppConfigurator from './AppConfigurator.vue'
import Menu from 'primevue/menu'
import Avatar from 'primevue/avatar'

const { toggleMenu, toggleDarkMode, isDarkTheme } = useLayout()
const authStore = useAuthStore()
const router = useRouter()

const menu = ref()

const userMenuItems = computed(() => [
  {
    label: authStore.user?.name ?? 'User',
    items: [
      {
        label: 'Profil Saya',
        icon: 'pi pi-id-card',
        command: () => router.push('/profile')
      },
      {
        label: 'Pengaturan',
        icon: 'pi pi-cog',
        command: () => router.push('/settings')
      },
      {
        separator: true
      },
      {
        label: 'Keluar',
        icon: 'pi pi-sign-out',
        class: 'text-red-500',
        command: () => doLogout()
      }
    ]
  }
])

const toggleUserMenu = (event: Event) => {
  menu.value.toggle(event)
}

const doLogout = async () => {
  try {
    await authStore.logout()
  } catch (e) {
    // Tetap redirect meski logout API gagal
    // (misal token sudah expired)
  } finally {
    router.push('/')
  }
}
</script>

<template>
  <div class="layout-topbar">
    <div class="layout-topbar-logo-container">
      <button class="layout-menu-button layout-topbar-action" @click="toggleMenu">
        <i class="pi pi-bars"></i>
      </button>
      <router-link to="/" class="layout-topbar-logo">
        <svg viewBox="0 0 54 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd"
            d="M17.1637 19.2467C17.1566 19.4033 17.1529 19.561 17.1529 19.7194C17.1529 25.3503 21.7203 29.915 27.3546 29.915C32.9887 29.915 37.5561 25.3503 37.5561 19.7194C37.5561 19.5572 37.5524 19.3959 37.5449 19.2355C38.5617 19.0801 39.5759 18.9013 40.5867 18.6994L40.6926 18.6782C40.7191 19.0218 40.7326 19.369 40.7326 19.7194C40.7326 27.1036 34.743 33.0896 27.3546 33.0896C19.966 33.0896 13.9765 27.1036 13.9765 19.7194C13.9765 19.374 13.9896 19.0316 14.0154 18.6927L14.0486 18.6994C15.0837 18.9062 16.1223 19.0886 17.1637 19.2467ZM33.3284 11.4538C31.6493 10.2396 29.5855 9.52381 27.3546 9.52381C25.1195 9.52381 23.0524 10.2421 21.3717 11.4603C20.0078 11.3232 18.6475 11.1387 17.2933 10.907C19.7453 8.11308 23.3438 6.34921 27.3546 6.34921C31.36 6.34921 34.9543 8.10844 37.4061 10.896C36.0521 11.1292 34.692 11.3152 33.3284 11.4538ZM43.826 18.0518C43.881 18.6003 43.9091 19.1566 43.9091 19.7194C43.9091 28.8568 36.4973 36.2642 27.3546 36.2642C18.2117 36.2642 10.8 28.8568 10.8 19.7194C10.8 19.1615 10.8276 18.61 10.8816 18.0663L7.75383 17.4411C7.66775 18.1886 7.62354 18.9488 7.62354 19.7194C7.62354 30.6102 16.4574 39.4388 27.3546 39.4388C38.2517 39.4388 47.0855 30.6102 47.0855 19.7194C47.0855 18.9439 47.0407 18.1789 46.9536 17.4267L43.826 18.0518ZM44.2613 9.54743L40.9084 10.2176C37.9134 5.95821 32.9593 3.1746 27.3546 3.1746C21.7442 3.1746 16.7856 5.96385 13.7915 10.2305L10.4399 9.56057C13.892 3.83178 20.1756 0 27.3546 0C34.5281 0 40.8075 3.82591 44.2613 9.54743Z"
            fill="var(--primary-color)" />
        </svg>
        <span>SAKAI</span>
      </router-link>
    </div>

    <div class="layout-topbar-actions">
      <div class="layout-config-menu">
        <button type="button" class="layout-topbar-action" @click="toggleDarkMode">
          <i :class="['pi', { 'pi-moon': isDarkTheme, 'pi-sun': !isDarkTheme }]"></i>
        </button>
        <div class="relative">
          <button v-styleclass="{
            selector: '@next',
            enterFromClass: 'hidden',
            enterActiveClass: 'p-anchored-overlay-enter-active',
            leaveToClass: 'hidden',
            leaveActiveClass: 'p-anchored-overlay-leave-active',
            hideOnOutsideClick: true,
          }" type="button" class="layout-topbar-action layout-topbar-action-highlight">
            <i class="pi pi-palette"></i>
          </button>
          <AppConfigurator />
        </div>
      </div>

      <!-- User Button -->
      <button type="button" class="layout-topbar-action" @click="toggleUserMenu" aria-haspopup="true"
        aria-controls="user_menu">
        <i class="pi pi-user"></i>
      </button>

      <Menu ref="menu" id="user_menu" :model="userMenuItems" popup>
        <template #start>
          <div class="flex items-center gap-3 px-3 py-3 border-b border-surface-200 dark:border-surface-700">
            <Avatar :label="authStore.user?.name?.charAt(0).toUpperCase() ?? 'U'" shape="circle"
              class="flex-shrink-0 bg-emerald-500 text-white" />
            <div class="min-w-0">
              <p class="text-sm font-semibold m-0 truncate">
                {{ authStore.user?.name ?? 'User' }}
              </p>
              <p class="text-xs text-surface-500 m-0 truncate">
                {{ authStore.user?.email ?? '' }}
              </p>
            </div>
          </div>
        </template>
      </Menu>
    </div>
  </div>
</template>