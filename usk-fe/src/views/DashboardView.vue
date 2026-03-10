<script setup>
import { ref } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import StatsCard from '@/components/ui/StatsCard.vue'
import { products, categories, suppliers, transactionsIn, transactionsOut } from '@/data/dummy.js'

const stats = ref([
  {
    title: 'Total Produk',
    value: products.length,
    subtitle: `${products.reduce((sum, p) => sum + p.stock, 0)} unit total stok`,
    icon: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    color: 'primary',
  },
  {
    title: 'Kategori',
    value: categories.length,
    subtitle: 'Jenis kategori',
    icon: 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z',
    color: 'blue',
  },
  {
    title: 'Supplier',
    value: suppliers.length,
    subtitle: 'Mitra pemasok aktif',
    icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
    color: 'green',
  },
  {
    title: 'Transaksi Masuk',
    value: transactionsIn.length,
    subtitle: `${transactionsIn.reduce((s, t) => s + t.qty, 0)} unit masuk`,
    icon: 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5',
    color: 'orange',
  },
])

const recentIn = ref(transactionsIn.slice(-5).reverse())
const recentOut = ref(transactionsOut.slice(-5).reverse())
</script>

<template>
  <AppLayout>
    <div class="space-y-6">
      <!-- Page title -->
      <div>
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Dashboard</h2>
        <p class="mt-1 text-xs sm:text-sm text-gray-500">Ringkasan data warehouse</p>
      </div>

      <!-- Stats cards -->
      <div class="grid grid-cols-2 gap-2 sm:gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatsCard
          v-for="(stat, i) in stats"
          :key="i"
          :title="stat.title"
          :value="stat.value"
          :subtitle="stat.subtitle"
          :icon="stat.icon"
          :color="stat.color"
        />
      </div>

      <!-- Recent transactions -->
      <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Recent inbound -->
        <div class="rounded-xl border border-gray-200 bg-white">
          <div class="border-b border-gray-200 px-4 py-3 sm:px-6 sm:py-4">
            <h3 class="text-sm font-semibold text-gray-900 sm:text-base">Transaksi Masuk Terbaru</h3>
          </div>
          <div class="divide-y divide-gray-100">
            <div v-for="tx in recentIn" :key="tx.id" class="flex items-center justify-between px-4 py-3 sm:px-6 gap-3">
              <div class="min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ tx.product.name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ tx.supplier.name }} &middot; {{ tx.datetime }}</p>
              </div>
              <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">
                +{{ tx.qty }}
              </span>
            </div>
          </div>
        </div>

        <!-- Recent outbound -->
        <div class="rounded-xl border border-gray-200 bg-white">
          <div class="border-b border-gray-200 px-4 py-3 sm:px-6 sm:py-4">
            <h3 class="text-sm font-semibold text-gray-900 sm:text-base">Transaksi Keluar Terbaru</h3>
          </div>
          <div class="divide-y divide-gray-100">
            <div v-for="tx in recentOut" :key="tx.id" class="flex items-center justify-between px-4 py-3 sm:px-6 gap-3">
              <div class="min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ tx.product.name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ tx.destination }} &middot; {{ tx.datetime }}</p>
              </div>
              <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">
                -{{ tx.qty }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Low stock alert -->
      <div class="rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-4 py-3 sm:px-6 sm:py-4">
          <h3 class="text-sm font-semibold text-gray-900 sm:text-base">Stok Rendah</h3>
          <p class="text-xs text-gray-500">Produk dengan stok di bawah 20 unit</p>
        </div>
        <div class="divide-y divide-gray-100">
          <div
            v-for="p in products.filter((p) => p.stock < 20)"
            :key="p.id"
            class="flex items-center justify-between px-4 py-3 sm:px-6 gap-3"
          >
            <div>
              <p class="text-sm font-medium text-gray-900">{{ p.name }}</p>
              <p class="text-xs text-gray-500">{{ p.category.name_category }}</p>
            </div>
            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700">
              {{ p.stock }} unit
            </span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
