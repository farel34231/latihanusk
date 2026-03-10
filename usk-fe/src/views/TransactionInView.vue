<script setup>
import { ref, reactive } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { transactionsIn as dummyData, products, suppliers } from '@/data/dummy.js'

const items = ref([...dummyData])
const showModal = ref(false)
const isEdit = ref(false)
const form = reactive({ id: null, product_id: '', supplier_id: '', qty: 1, datetime: '' })
const showDeleteModal = ref(false)
const deleteTarget = ref(null)

const columns = [
  { key: 'product_name', label: 'Produk' },
  { key: 'qty', label: 'Jumlah' },
  { key: 'supplier_name', label: 'Supplier' },
  { key: 'datetime', label: 'Tanggal' },
]

const rows = ref(buildRows())

function buildRows() {
  return items.value.map((t) => ({
    ...t,
    product_name: t.product?.name || '-',
    supplier_name: t.supplier?.name || '-',
  }))
}

function refreshRows() {
  rows.value = buildRows()
}

function openCreate() {
  isEdit.value = false
  form.id = null
  form.product_id = ''
  form.supplier_id = ''
  form.qty = 1
  form.datetime = new Date().toISOString().slice(0, 16).replace('T', ' ')
  showModal.value = true
}

function openEdit(row) {
  isEdit.value = true
  form.id = row.id
  form.product_id = row.product_id
  form.supplier_id = row.supplier_id
  form.qty = row.qty
  form.datetime = row.datetime
  showModal.value = true
}

function save() {
  if (!form.product_id || !form.supplier_id || !form.qty) return
  const prod = products.find((p) => p.id === Number(form.product_id))
  const sup = suppliers.find((s) => s.id === Number(form.supplier_id))

  if (isEdit.value) {
    const idx = items.value.findIndex((i) => i.id === form.id)
    if (idx !== -1) {
      items.value[idx] = {
        ...items.value[idx],
        product_id: Number(form.product_id),
        product: prod ? { name: prod.name } : { name: '-' },
        supplier_id: Number(form.supplier_id),
        supplier: sup ? { name: sup.name } : { name: '-' },
        qty: Number(form.qty),
        datetime: form.datetime,
      }
    }
  } else {
    items.value.push({
      id: Date.now(),
      product_id: Number(form.product_id),
      product: prod ? { name: prod.name } : { name: '-' },
      supplier_id: Number(form.supplier_id),
      supplier: sup ? { name: sup.name } : { name: '-' },
      qty: Number(form.qty),
      datetime: form.datetime,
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
          <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Transaksi Masuk</h2>
          <p class="mt-1 text-xs sm:text-sm text-gray-500">Catat barang masuk ke warehouse</p>
        </div>
        <button
          @click="openCreate"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 transition-colors w-full sm:w-auto"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Tambah Transaksi
        </button>
      </div>

      <DataTable :columns="columns" :rows="rows" @edit="openEdit" @delete="handleDelete">
        <template #cell-qty="{ value }">
          <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-700">
            +{{ value }}
          </span>
        </template>
      </DataTable>

      <Modal :show="showModal" :title="isEdit ? 'Edit Transaksi Masuk' : 'Tambah Transaksi Masuk'" @close="showModal = false">
        <form @submit.prevent="save" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Produk</label>
            <select
              v-model="form.product_id"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              required
            >
              <option value="" disabled>Pilih produk</option>
              <option v-for="p in products" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Supplier</label>
            <select
              v-model="form.supplier_id"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              required
            >
              <option value="" disabled>Pilih supplier</option>
              <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
            <input
              v-model.number="form.qty"
              type="number"
              min="1"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              required
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal & Waktu</label>
            <input
              v-model="form.datetime"
              type="datetime-local"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              required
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
        title="Hapus Transaksi"
        message="Apakah Anda yakin ingin menghapus transaksi masuk ini?"
        confirm-text="Hapus"
        @confirm="confirmDelete"
        @cancel="showDeleteModal = false"
      />
    </div>
  </AppLayout>
</template>
