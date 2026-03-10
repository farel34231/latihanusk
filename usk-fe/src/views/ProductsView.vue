<script setup>
import { ref, reactive } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { products as dummyProducts, categories } from '@/data/dummy.js'

const items = ref([...dummyProducts])
const showModal = ref(false)
const isEdit = ref(false)
const form = reactive({ id: null, name: '', category_id: '', stock: 0 })
const showDeleteModal = ref(false)
const deleteTarget = ref(null)

const columns = [
  { key: 'name', label: 'Nama Produk' },
  { key: 'category_name', label: 'Kategori' },
  { key: 'stock', label: 'Stok' },
]

// Flatten category name for display
const rows = ref(
  items.value.map((p) => ({
    ...p,
    category_name: p.category?.name_category || '-',
  })),
)

function refreshRows() {
  rows.value = items.value.map((p) => ({
    ...p,
    category_name: p.category?.name_category || '-',
  }))
}

function openCreate() {
  isEdit.value = false
  form.id = null
  form.name = ''
  form.category_id = ''
  form.stock = 0
  showModal.value = true
}

function openEdit(row) {
  isEdit.value = true
  form.id = row.id
  form.name = row.name
  form.category_id = row.category_id
  form.stock = row.stock
  showModal.value = true
}

function save() {
  if (!form.name.trim() || !form.category_id) return
  const cat = categories.find((c) => c.id === Number(form.category_id))
  if (isEdit.value) {
    const idx = items.value.findIndex((i) => i.id === form.id)
    if (idx !== -1) {
      items.value[idx] = {
        ...items.value[idx],
        name: form.name,
        category_id: Number(form.category_id),
        category: cat ? { name_category: cat.name_category } : { name_category: '-' },
        stock: Number(form.stock),
      }
    }
  } else {
    items.value.push({
      id: Date.now(),
      name: form.name,
      category_id: Number(form.category_id),
      category: cat ? { name_category: cat.name_category } : { name_category: '-' },
      stock: Number(form.stock),
    })
  }
  refreshRows()
  showModal.value = false
}

function handleDelete(row) {
  deleteTarget.value = row
  showDeleteModal.value = true
}

function confirmDelete() {
  if (deleteTarget.value) {
    items.value = items.value.filter((i) => i.id !== deleteTarget.value.id)
    refreshRows()
  }
  showDeleteModal.value = false
  deleteTarget.value = null
}
</script>

<template>
  <AppLayout>
    <div class="space-y-6">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Produk</h2>
          <p class="mt-1 text-xs sm:text-sm text-gray-500">Kelola daftar produk warehouse</p>
        </div>
        <button
          @click="openCreate"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 transition-colors w-full sm:w-auto"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Tambah Produk
        </button>
      </div>

      <DataTable :columns="columns" :rows="rows" @edit="openEdit" @delete="handleDelete">
        <template #cell-stock="{ value }">
          <span
            :class="[
              'rounded-full px-2.5 py-0.5 text-xs font-medium',
              value < 20 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700',
            ]"
          >
            {{ value }} unit
          </span>
        </template>
      </DataTable>

      <Modal :show="showModal" :title="isEdit ? 'Edit Produk' : 'Tambah Produk'" @close="showModal = false">
        <form @submit.prevent="save" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input
              v-model="form.name"
              type="text"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="Masukkan nama produk"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Kategori</label>
            <select
              v-model="form.category_id"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              required
            >
              <option value="" disabled>Pilih kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                {{ cat.name_category }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Stok</label>
            <input
              v-model.number="form.stock"
              type="number"
              min="0"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="0"
            />
          </div>
        </form>
        <template #footer>
          <button
            @click="showModal = false"
            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 active:bg-gray-100 transition-colors"
          >
            Batal
          </button>
          <button
            @click="save"
            class="rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 active:bg-primary-800 transition-colors"
          >
            {{ isEdit ? 'Simpan' : 'Tambah' }}
          </button>
        </template>
      </Modal>

      <ConfirmModal
        :show="showDeleteModal"
        title="Hapus Produk"
        :message="`Apakah Anda yakin ingin menghapus produk &quot;${deleteTarget?.name ?? ''}&quot;?`"
        confirm-text="Hapus"
        @confirm="confirmDelete"
        @cancel="showDeleteModal = false"
      />
    </div>
  </AppLayout>
</template>
