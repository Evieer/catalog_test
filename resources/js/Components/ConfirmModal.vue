<script setup>
defineProps({
  show: Boolean,
  title: { type: String, default: 'Подтверждение' },
  message: { type: String, default: '' },
})

defineEmits(['confirm', 'cancel'])
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" @click="$emit('cancel')"></div>
    <div class="relative bg-white rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
      <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ title }}</h3>
      <p class="text-sm text-gray-600 mb-6">{{ message }}</p>
      <div class="flex justify-end gap-3">
        <button
          @click="$emit('cancel')"
          class="px-4 py-2 text-sm bg-gray-200 hover:bg-gray-300 rounded-lg transition"
        >
          Отмена
        </button>
        <button
          @click="$emit('confirm')"
          class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg transition"
        >
          Удалить
        </button>
      </div>
    </div>
  </div>
</template>
