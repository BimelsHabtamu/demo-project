import { defineStore } from 'pinia'
import { ref } from 'vue'

const jsonHeaders = (token = null) => ({
  'Content-Type': 'application/json',
  'Accept': 'application/json',
  ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
})

const parseError = async (response, fallback) => {
  try {
    const data = await response.json()
    // Laravel validation errors: { errors: { field: ['msg'] } }
    if (data.errors) {
      const first = Object.values(data.errors)[0]
      return Array.isArray(first) ? first[0] : first
    }
    return data.message || fallback
  } catch {
    return fallback
  }
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(localStorage.getItem('token'))

  const login = async (credentials) => {
    const response = await fetch('/api/login', {
      method: 'POST',
      headers: jsonHeaders(),
      body: JSON.stringify(credentials),
    })

    if (!response.ok) {
      throw new Error(await parseError(response, 'Login failed'))
    }

    const data = await response.json()
    user.value = data.user
    token.value = data.token
    localStorage.setItem('token', data.token)
  }

  const register = async (userData) => {
    const response = await fetch('/api/register', {
      method: 'POST',
      headers: jsonHeaders(),
      body: JSON.stringify(userData),
    })

    if (!response.ok) {
      throw new Error(await parseError(response, 'Registration failed'))
    }

    const data = await response.json()
    user.value = data.user
    token.value = data.token
    localStorage.setItem('token', data.token)
  }

  const logout = async () => {
    await fetch('/api/logout', {
      method: 'POST',
      headers: jsonHeaders(token.value),
    })

    user.value = null
    token.value = null
    localStorage.removeItem('token')
  }

  const fetchUser = async () => {
    if (!token.value) return

    const response = await fetch('/api/me', {
      headers: jsonHeaders(token.value),
    })

    if (response.ok) {
      user.value = await response.json()
    }
  }

  return {
    user,
    token,
    login,
    register,
    logout,
    fetchUser,
  }
})
