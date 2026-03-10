<script setup>
import { useAuthStore } from '@/stores/auth.js'
import { useRouter } from 'vue-router'

defineEmits(['toggle-sidebar'])

const auth = useAuthStore()
const router = useRouter()

function handleLogout() {
  auth.logout()
  router.push('/login')
}
</script>

<template>
  <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-gray-200 bg-white px-3 sm:h-16 sm:gap-4 sm:px-6 lg:px-8">
    <!-- Mobile menu button -->
    <button
      class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 active:bg-gray-200 transition-colors lg:hidden"
      @click="$emit('toggle-sidebar')"
    >
      <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
      </svg>
    </button>

    <div class="flex-1" />

    <!-- User info -->
    <div v-if="auth.isAuthenticated" class="flex items-center gap-2 sm:gap-3">
      <div class="text-right hidden sm:block">
        <p class="text-sm font-medium text-gray-700">{{ auth.user?.name }}</p>
        <p class="text-xs text-gray-500 capitalize">{{ auth.user?.role }}</p>
      </div>
      <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-100 text-primary-600 font-semibold text-xs sm:h-9 sm:w-9 sm:text-sm">
        {{ auth.user?.name?.charAt(0)?.toUpperCase() }}
      </div>
      <button
        @click="handleLogout"
        class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600 active:bg-gray-200 transition-colors"
        title="Logout"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
      </button>
    </div>
  </header>
</template>
