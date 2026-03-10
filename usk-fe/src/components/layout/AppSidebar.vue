<script setup>
import { computed } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import appConfig from '@/config/app.js'

defineProps({
  open: Boolean,
})
defineEmits(['close'])

const route = useRoute()

const iconMap = {
  dashboard:
    'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4',
  category: 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z',
  product: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
  supplier:
    'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
  inbound:
    'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5',
  outbound:
    'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12M12 16.5V3',
}

const navItems = computed(() => appConfig.navigation)
</script>

<template>
  <aside
    :class="[
      'fixed inset-y-0 left-0 z-40 flex w-[85vw] max-w-64 flex-col bg-sidebar transition-transform duration-300 lg:w-64 lg:max-w-none lg:translate-x-0 safe-top',
      open ? 'translate-x-0' : '-translate-x-full',
    ]"
  >
    <!-- Brand -->
    <div class="flex h-16 items-center gap-3 px-5 sm:h-[72px] sm:px-6">
      <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-500 text-white font-bold text-lg">
        {{ appConfig.appName.charAt(0) }}
      </div>
      <div class="min-w-0">
        <h1 class="text-white font-semibold text-base leading-tight truncate">{{ appConfig.appName }}</h1>
        <p class="text-slate-400 text-[11px] leading-tight mt-0.5 truncate">{{ appConfig.appTagline }}</p>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-2 flex-1 space-y-0.5 px-2 sm:mt-4 sm:space-y-1 sm:px-3 overflow-y-auto overscroll-contain -webkit-overflow-scrolling-touch">
      <RouterLink
        v-for="item in navItems"
        :key="item.path"
        :to="item.path"
        :class="[
          'flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-colors active:scale-[0.98] sm:py-2.5',
          route.path === item.path || (item.path !== '/' && route.path.startsWith(item.path))
            ? 'bg-sidebar-active text-white'
            : 'text-slate-300 hover:bg-sidebar-hover hover:text-white',
        ]"
        @click="$emit('close')"
      >
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" :d="iconMap[item.icon] || iconMap.dashboard" />
        </svg>
        {{ item.name }}
      </RouterLink>
    </nav>

    <!-- Footer -->
    <div class="border-t border-slate-700 mx-3 sm:mx-4 mt-2">
      <p class="text-xs text-slate-500 text-center py-4">&copy; 2026 {{ appConfig.appName }}</p>
    </div>
  </aside>
</template>
