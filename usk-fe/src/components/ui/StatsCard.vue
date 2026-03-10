<script setup>
defineProps({
  title: { type: String, required: true },
  value: { type: [String, Number], required: true },
  subtitle: { type: String, default: '' },
  icon: { type: String, default: '' },
  color: { type: String, default: 'primary' },
})

const colorClasses = {
  primary: 'bg-primary-100 text-primary-600',
  green: 'bg-green-100 text-green-600',
  blue: 'bg-blue-100 text-blue-600',
  orange: 'bg-orange-100 text-orange-600',
  red: 'bg-red-100 text-red-600',
  purple: 'bg-purple-100 text-purple-600',
}
</script>

<template>
  <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-6">
    <div class="flex items-center justify-between gap-2 sm:gap-3">
      <div class="min-w-0">
        <p class="text-[11px] leading-tight sm:text-sm font-medium text-gray-500 truncate">{{ title }}</p>
        <p class="mt-0.5 text-xl sm:mt-1 sm:text-3xl font-bold text-gray-900">{{ value }}</p>
        <p v-if="subtitle" class="mt-0.5 text-[11px] sm:mt-1 sm:text-sm text-gray-500 truncate">{{ subtitle }}</p>
      </div>
      <div v-if="icon" :class="['flex h-8 w-8 sm:h-12 sm:w-12 items-center justify-center rounded-lg sm:rounded-xl shrink-0', colorClasses[color] || colorClasses.primary]">
        <svg class="h-4 w-4 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" :d="icon" />
        </svg>
      </div>
    </div>
  </div>
</template>
