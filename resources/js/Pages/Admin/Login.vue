<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import { useAuth } from '@/Composables/useAuth'

defineOptions({ layout: false })

const { isLoggedIn, login } = useAuth()
const error = ref('')

onMounted(() => {
  if (isLoggedIn()) {
    window.location.href = '/admin/products'
  }
})

const form = useForm({
  email: '',
  password: '',
})

const submit = async () => {
  error.value = ''
  try {
    await login(form.email, form.password)
    window.location.href = '/admin/products'
  } catch (e) {
    error.value = e.response?.data?.message || 'Неверный логин или пароль'
  }
}
</script>

<template>
  <Head title="Вход в админ-панель" />

  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
      <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Вход в админ-панель</h1>

      <div v-if="error" class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
        {{ error }}
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Пароль</label>
          <input
            id="password"
            v-model="form.password"
            type="password"
            required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <button
          type="submit"
          :disabled="form.processing"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition disabled:opacity-50"
        >
          Войти
        </button>
      </form>

      <a href="/" class="block text-center text-sm text-gray-500 hover:text-blue-600 mt-4 transition">На главную</a>
    </div>
  </div>
</template>
