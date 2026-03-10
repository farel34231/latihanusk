<script setup>
defineProps({
  columns: { type: Array, required: true },
  rows: { type: Array, required: true },
  emptyText: { type: String, default: 'Tidak ada data.' },
})
defineEmits(['edit', 'delete'])
</script>

<template>
  <!-- Desktop: Table view -->
  <div class="hidden sm:block overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
          <th
            v-for="col in columns"
            :key="col.key"
            class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider"
          >
            {{ col.label }}
          </th>
          <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <tr v-if="rows.length === 0">
          <td :colspan="columns.length + 2" class="px-4 py-8 text-center text-sm text-gray-500">
            {{ emptyText }}
          </td>
        </tr>
        <tr v-for="(row, index) in rows" :key="row.id" class="hover:bg-gray-50 transition-colors">
          <td class="px-4 py-3 text-sm text-gray-600">{{ index + 1 }}</td>
          <td v-for="col in columns" :key="col.key" class="px-4 py-3 text-sm text-gray-700">
            <slot :name="'cell-' + col.key" :row="row" :value="row[col.key]">
              {{ row[col.key] }}
            </slot>
          </td>
          <td class="px-4 py-3 text-right">
            <div class="flex items-center justify-end gap-1">
              <button
                @click="$emit('edit', row)"
                class="rounded-lg p-2 text-primary-600 hover:bg-primary-50 active:bg-primary-100 transition-colors"
                title="Edit"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                </svg>
              </button>
              <button
                @click="$emit('delete', row)"
                class="rounded-lg p-2 text-red-600 hover:bg-red-50 active:bg-red-100 transition-colors"
                title="Hapus"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Mobile: Card view -->
  <div class="sm:hidden space-y-2">
    <div v-if="rows.length === 0" class="rounded-xl border border-gray-200 bg-white px-4 py-8 text-center text-sm text-gray-500">
      {{ emptyText }}
    </div>
    <div
      v-for="(row, index) in rows"
      :key="row.id"
      class="rounded-xl border border-gray-200 bg-white p-3"
    >
      <div class="flex items-start justify-between">
        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gray-100 text-xs font-medium text-gray-500">{{ index + 1 }}</span>
        <div class="flex items-center gap-0">
          <button
            @click="$emit('edit', row)"
            class="rounded-lg p-2.5 text-primary-600 hover:bg-primary-50 active:bg-primary-100 transition-colors"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
            </svg>
          </button>
          <button
            @click="$emit('delete', row)"
            class="rounded-lg p-2.5 text-red-600 hover:bg-red-50 active:bg-red-100 transition-colors"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
          </button>
        </div>
      </div>
      <div class="mt-2 space-y-1.5">
        <div v-for="col in columns" :key="col.key">
          <p class="text-xs font-medium text-gray-400 uppercase">{{ col.label }}</p>
          <div class="text-sm text-gray-900">
            <slot :name="'cell-' + col.key" :row="row" :value="row[col.key]">
              {{ row[col.key] }}
            </slot>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
