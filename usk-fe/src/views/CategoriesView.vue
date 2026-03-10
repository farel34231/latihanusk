<script setup>
import { ref, reactive } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import DataTable from '@/components/ui/DataTable.vue'
import Modal from '@/components/ui/Modal.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { categories as dummyCategories } from '@/data/dummy.js'

const items = ref([...dummyCategories])
const showModal = ref(false)
const isEdit = ref(false)
const form = reactive({ id: null, name_category: '' })
const showDeleteModal = ref(false)
const deleteTarget = ref(null)

const columns = [{ key: 'name_category', label: 'Nama Kategori' }]

function openCreate() {
  isEdit.value = false
  form.id = null
  form.name_category = ''
  showModal.value = true
}

function openEdit(row) {
  isEdit.value = true
  form.id = row.id
  form.name_category = row.name_category
  showModal.value = true
}

function save() {
  if (!form.name_category.trim()) return
  if (isEdit.value) {
    const idx = items.value.findIndex((i) => i.id === form.id)
    if (idx !== -1) items.value[idx].name_category = form.name_category
  } else {
    items.value.push({
      id: Date.now(),
      name_category: form.name_category,
      created_at: new Date().toISOString().slice(0, 10),
    })
  }
  showModal.value = false
}

function handleDelete(row) {
  deleteTarget.value = row
  showDeleteModal.value = true
}

function confirmDelete() {
  if (deleteTarget.value) {
    items.value = items.value.filter((i) => i.id !== deleteTarget.value.id)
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
          <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Kategori</h2>
          <p class="mt-1 text-xs sm:text-sm text-gray-500">Kelola kategori produk</p>
        </div>
        <button
          @click="openCreate"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 transition-colors w-full sm:w-auto"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Tambah Kategori
        </button>
      </div>

      <DataTable :columns="columns" :rows="items" @edit="openEdit" @delete="handleDelete" />

      <Modal :show="showModal" :title="isEdit ? 'Edit Kategori' : 'Tambah Kategori'" @close="showModal = false">
        <form @submit.prevent="save" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Nama Kategori</label>
            <input
              v-model="form.name_category"
              type="text"
              class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none"
              placeholder="Masukkan nama kategori"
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
        title="Hapus Kategori"
        :message="`Apakah Anda yakin ingin menghapus kategori &quot;${deleteTarget?.name_category ?? ''}&quot;?`"
        confirm-text="Hapus"
        @confirm="confirmDelete"
        @cancel="showDeleteModal = false"
      />
    </div>
  </AppLayout>
</template>
