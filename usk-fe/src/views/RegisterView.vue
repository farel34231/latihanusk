<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.js'
import appConfig from '@/config/app.js'

const auth = useAuthStore()
const router = useRouter()

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirm = ref('')
const error = ref('')
const loading = ref(false)

function handleRegister() {
  error.value = ''
  if (password.value !== passwordConfirm.value) {
    error.value = 'Password tidak sama'
    return
  }
  loading.value = true
  try {
    auth.register(name.value, email.value, password.value)
    router.push('/')
  } catch (e) {
    error.value = e.message || 'Registrasi gagal'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen min-h-[100dvh] items-center justify-center bg-gray-100 px-3 py-8 sm:px-4">
    <div class="w-full max-w-md">
      <!-- Brand -->
      <div class="mb-6 text-center sm:mb-8">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-600 text-white font-bold text-xl sm:h-14 sm:w-14 sm:text-2xl">
          {{ appConfig.appName.charAt(0) }}
        </div>
        <h1 class="mt-3 text-xl font-bold text-gray-900 sm:mt-4 sm:text-2xl">{{ appConfig.appName }}</h1>
        <p class="mt-1 text-xs text-gray-500 sm:text-sm">{{ appConfig.appTagline }}</p>
      </div>

      <!-- Card -->
      <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h2 class="text-lg font-semibold text-gray-900">Buat akun baru</h2>
        <p class="mt-1 text-sm text-gray-500">Isi data di bawah untuk mendaftar</p>

        <div v-if="error" class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-600">{{ error }}</div>

        <form @submit.prevent="handleRegister" class="mt-6 space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Nama</label>
            <input
              v-model="name"
              type="text"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="Nama lengkap"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input
              v-model="email"
              type="email"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="email@example.com"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input
              v-model="password"
              type="password"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="••••••••"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
            <input
              v-model="passwordConfirm"
              type="password"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="••••••••"
              required
            />
          </div>
          <button
            type="submit"
            :disabled="loading"
            class="w-full rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 disabled:opacity-50 transition-colors"
          >
            {{ loading ? 'Memuat...' : 'Daftar' }}
          </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
          Sudah punya akun?
          <RouterLink to="/login" class="font-medium text-primary-600 hover:text-primary-500">Masuk</RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>
