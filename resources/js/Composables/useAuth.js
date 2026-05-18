import { ref } from 'vue'
import axios from 'axios'

const token = ref(localStorage.getItem('auth_token'))

export function useAuth() {
  const isLoggedIn = () => !!localStorage.getItem('auth_token')

  const login = async (email, password) => {
    const { data } = await axios.post('/api/login', { email, password })
    token.value = data.token
    localStorage.setItem('auth_token', data.token)
  }

  const logout = async () => {
    try {
      await axios.post('/api/logout')
    } catch {}
    token.value = null
    localStorage.removeItem('auth_token')
  }

  return { token, isLoggedIn, login, logout }
}
