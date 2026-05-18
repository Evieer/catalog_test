<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import PublicLayout from '@/Layouts/PublicLayout.vue'

defineOptions({ layout: PublicLayout })

const page = usePage()
const product = computed(() => page.props.product)

const formatPrice = (price) => {
  return Number(price).toLocaleString('ru-RU', { style: 'currency', currency: 'RUB', minimumFractionDigits: 0 })
}
</script>

<template>
  <Head :title="product.name" />

  <div class="max-w-3xl mx-auto">
    <Link href="/" class="text-sm text-blue-600 hover:text-blue-800 mb-4 inline-block">&larr; Назад к каталогу</Link>

    <div class="bg-white rounded-xl shadow-sm border p-6">
      <div class="text-sm text-blue-600 font-medium mb-2">{{ product.category?.name }}</div>
      <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ product.name }}</h1>
      <p class="text-gray-600 mb-6 leading-relaxed">{{ product.description || 'Описание отсутствует.' }}</p>
      <div class="text-2xl font-bold text-gray-900">{{ formatPrice(product.price) }}</div>
    </div>
  </div>
</template>
