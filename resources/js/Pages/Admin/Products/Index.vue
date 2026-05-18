<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { useProductApi } from '@/Composables/useProductApi'
import ConfirmModal from '@/Components/ConfirmModal.vue'

defineOptions({ layout: AdminLayout })

const page = usePage()
const products = computed(() => page.props.products.data)
const categories = computed(() => page.props.categories || [])
const filters = computed(() => page.props.filters || {})

const paginationMeta = computed(() => {
  const { data, ...meta } = page.props.products
  return meta
})

const { deleteProduct } = useProductApi()

const showConfirm = ref(false)
const deletingProduct = ref(null)

const formatPrice = (price) => {
  return Number(price).toLocaleString('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 })
}

const confirmDelete = (product) => {
  deletingProduct.value = product
  showConfirm.value = true
}

const executeDelete = async () => {
  if (!deletingProduct.value) return
  try {
    await deleteProduct(deletingProduct.value.id)
    location.reload()
  } catch {
    alert('Ошибка при удалении товара')
  } finally {
    showConfirm.value = false
    deletingProduct.value = null
  }
}
</script>

<template>
  <Head title="Управление товарами" />

  <div>
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Управление товарами</h1>
      <Link
        href="/admin/products/create"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition"
      >
        + Добавить товар
      </Link>
    </div>

    <form class="mb-6">
      <select
        class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        @change="(e) => $inertia.get('/admin/products', { category_id: e.target.value || undefined }, { preserveState: true, replace: true })"
      >
        <option value="">Все категории</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id" :selected="filters.category_id == cat.id">
          {{ cat.name }}
        </option>
      </select>
    </form>

    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs tracking-wider">
            <tr>
              <th class="px-4 py-3">Название</th>
              <th class="px-4 py-3">Категория</th>
              <th class="px-4 py-3">Цена</th>
              <th class="px-4 py-3 text-right">Действия</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-gray-900">{{ product.name }}</td>
              <td class="px-4 py-3 text-gray-600">{{ product.category?.name }}</td>
              <td class="px-4 py-3 text-gray-900">{{ formatPrice(product.price) }}</td>
              <td class="px-4 py-3 text-right">
                <div class="flex justify-end gap-2">
                  <Link
                    :href="`/admin/products/${product.id}/edit`"
                    class="text-blue-600 hover:text-blue-800 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50 transition"
                  >
                    Редактировать
                  </Link>
                  <button
                    @click="confirmDelete(product)"
                    class="text-red-600 hover:text-red-800 text-xs font-medium px-2 py-1 rounded hover:bg-red-50 transition"
                  >
                    Удалить
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-6 flex justify-center gap-2">
      <Link
        v-for="link in paginationMeta.links"
        :key="link.label"
        :href="link.url || '#'"
        :class="[
          'px-3 py-1.5 rounded text-sm transition',
          link.active ? 'bg-blue-600 text-white' : 'bg-white border text-gray-600 hover:bg-gray-100',
          !link.url ? 'opacity-40 pointer-events-none' : ''
        ]"
        v-html="link.label"
      />
    </div>

    <ConfirmModal
      :show="showConfirm"
      title="Удаление товара"
      :message="`Вы уверены, что хотите удалить «${deletingProduct?.name}»? Это действие нельзя отменить.`"
      @confirm="executeDelete"
      @cancel="showConfirm = false; deletingProduct = null"
    />
  </div>
</template>
