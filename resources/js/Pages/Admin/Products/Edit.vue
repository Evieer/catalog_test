<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { useProductApi } from '@/Composables/useProductApi'

defineOptions({ layout: AdminLayout })

const page = usePage()
const product = computed(() => page.props.product)
const categories = computed(() => page.props.categories || [])
const { updateProduct } = useProductApi()

const form = useForm({
  name: product.value.name,
  description: product.value.description || '',
  price: product.value.price,
  category_id: product.value.category_id,
})

const submit = async () => {
  form.clearErrors()
  try {
    await updateProduct(product.value.id, form.data())
    window.location.href = '/admin/products'
  } catch (e) {
    if (e.response?.status === 422) {
      form.setError(e.response.data.errors)
    }
  }
}
</script>

<template>
  <Head :title="`Редактирование: ${product.name}`" />

  <div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Редактирование товара</h1>

    <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border p-6 space-y-5">
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Название *</label>
        <input
          id="name"
          v-model="form.name"
          type="text"
          required
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        <span v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</span>
      </div>

      <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Категория *</label>
        <select
          id="category_id"
          v-model="form.category_id"
          required
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >
          <option value="" disabled>Выберите категорию</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <span v-if="form.errors.category_id" class="text-red-500 text-xs mt-1">{{ form.errors.category_id }}</span>
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
        <textarea
          id="description"
          v-model="form.description"
          rows="4"
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        ></textarea>
        <span v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</span>
      </div>

      <div>
        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Цена *</label>
        <input
          id="price"
          v-model="form.price"
          type="number"
          step="0.01"
          min="0.01"
          required
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        <span v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</span>
      </div>

      <div class="flex gap-3 pt-2">
        <button
          type="submit"
          :disabled="form.processing"
          class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg transition disabled:opacity-50"
        >
          Сохранить
        </button>
        <a
          href="/admin/products"
          class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-6 py-2.5 rounded-lg transition text-center"
        >
          Отмена
        </a>
      </div>
    </form>
  </div>
</template>
