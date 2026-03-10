<script setup>
defineProps({
  show: { type: Boolean, required: true },
  title: { type: String, default: 'Konfirmasi' },
  message: { type: String, default: 'Apakah Anda yakin?' },
  confirmText: { type: String, default: 'Hapus' },
  cancelText: { type: String, default: 'Batal' },
  variant: { type: String, default: 'danger' }, // danger | warning
})
defineEmits(['confirm', 'cancel'])
</script>

<template>
  <Teleport to="body">
    <Transition name="confirm-modal">
      <div v-if="show" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/50" @click="$emit('cancel')" />

        <!-- Modal -->
        <div class="relative w-full max-w-md rounded-t-2xl sm:rounded-xl bg-white shadow-xl safe-bottom">
          <div class="px-5 pt-6 pb-2 sm:px-6 sm:pt-8 text-center">
            <!-- Icon -->
            <div
              :class="[
                'mx-auto flex h-12 w-12 items-center justify-center rounded-full',
                variant === 'danger' ? 'bg-red-100' : 'bg-orange-100',
              ]"
            >
              <svg
                class="h-6 w-6"
                :class="variant === 'danger' ? 'text-red-600' : 'text-orange-600'"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.5"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"
                />
              </svg>
            </div>

            <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ title }}</h3>
            <p class="mt-2 text-sm text-gray-500">{{ message }}</p>
          </div>

          <!-- Actions -->
          <div class="flex flex-col-reverse sm:flex-row sm:justify-center gap-2 px-5 pb-5 pt-4 sm:px-6 sm:pb-6">
            <button
              @click="$emit('cancel')"
              class="w-full sm:w-auto rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 active:bg-gray-100 transition-colors"
            >
              {{ cancelText }}
            </button>
            <button
              @click="$emit('confirm')"
              :class="[
                'w-full sm:w-auto rounded-lg px-5 py-2.5 text-sm font-medium text-white transition-colors',
                variant === 'danger'
                  ? 'bg-red-600 hover:bg-red-700 active:bg-red-800'
                  : 'bg-orange-600 hover:bg-orange-700 active:bg-orange-800',
              ]"
            >
              {{ confirmText }}
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.confirm-modal-enter-active,
.confirm-modal-leave-active {
  transition: opacity 0.2s ease;
}
.confirm-modal-enter-from,
.confirm-modal-leave-to {
  opacity: 0;
}
</style>
