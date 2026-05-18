<script setup>
import { router, Link } from '@inertiajs/vue3'
import { useAuth } from '@/Composables/useAuth'

const { isLoggedIn, logout } = useAuth()

const handleLogout = async () => {
  await logout()
  router.visit('/login')
}
</script>

<template>
  <div class="min-h-screen bg-gray-100">
    <header class="bg-gray-900 text-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-6">
          <Link href="/admin/products" class="text-lg font-semibold hover:text-gray-300 transition">Админ-панель</Link>
          <nav class="flex gap-4 text-sm">
            <Link href="/admin/products" class="hover:text-gray-300 transition">Управление товарами</Link>
          </nav>
        </div>
        <div class="flex items-center gap-4">
          <Link href="/" class="text-sm text-gray-400 hover:text-white transition">На сайт</Link>
          <button @click="handleLogout" class="text-sm px-3 py-1.5 bg-red-600 hover:bg-red-700 rounded transition">Выйти</button>
        </div>
      </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 py-6">
      <slot />
    </main>
  </div>
</template>
