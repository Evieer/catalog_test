<script setup>
import { Link } from '@inertiajs/vue3'
import { useAuth } from '@/Composables/useAuth'

const { isLoggedIn } = useAuth()
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <header class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <Link href="/" class="text-xl font-bold text-gray-800 hover:text-blue-600 transition">Каталог товаров</Link>
        <nav class="flex gap-4 text-sm">
          <Link href="/" class="text-gray-600 hover:text-blue-600 transition">Главная</Link>
          <Link v-if="isLoggedIn()" href="/admin/products" class="text-gray-600 hover:text-blue-600 transition">Админ-панель</Link>
          <Link v-else href="/login" class="text-gray-600 hover:text-blue-600 transition">Админ-панель</Link>
        </nav>
      </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 py-6">
      <slot />
    </main>
  </div>
</template>
