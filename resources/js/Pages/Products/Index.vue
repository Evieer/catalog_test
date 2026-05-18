<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import PublicLayout from '@/Layouts/PublicLayout.vue'

defineOptions({ layout: PublicLayout })

const page = usePage()
const products = computed(() => page.props.products.data)
const categories = computed(() => page.props.categories || [])
const filters = computed(() => page.props.filters || {})

const paginationMeta = computed(() => {
  const { data, ...meta } = page.props.products
  return meta
})

const formatPrice = (price) => {
  return Number(price).toLocaleString('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 })
}
</script>

<template>
  <Head title="Каталог товаров" />

  <div>
    <form class="mb-6 flex flex-wrap gap-3 items-end">
      <div>
        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Категория</label>
        <select
          id="category"
          class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          @change="(e) => $inertia.get('/', { category_id: e.target.value || undefined }, { preserveState: true, replace: true })"
        >
          <option value="">Все категории</option>
          <option
            v-for="cat in categories"
            :key="cat.id"
            :value="cat.id"
            :selected="filters.category_id == cat.id"
          >{{ cat.name }}</option>
        </select>
      </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <Link
        v-for="product in products"
        :key="product.id"
        :href="`/product/${product.id}`"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md hover:border-blue-200 transition block"
      >
        <div class="text-xs text-blue-600 font-medium mb-1">{{ product.category?.name }}</div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ product.name }}</h3>
        <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ product.description }}</p>
        <span class="text-lg font-bold text-gray-900">{{ formatPrice(product.price) }}</span>
      </Link>
    </div>

    <div class="mt-8 flex justify-center gap-2">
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
  </div>
</template>
