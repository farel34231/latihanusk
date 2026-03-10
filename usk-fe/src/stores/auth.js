import { ref } from 'vue'
import { defineStore } from 'pinia'
import { users } from '@/data/dummy.js'

/**
 * Auth store using dummy data.
 * Replace the dummy logic with real API calls when connecting to backend.
 */
export const useAuthStore = defineStore('auth', () => {
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
  const token = ref(localStorage.getItem('token') || null)
  const isAuthenticated = ref(!!token.value)

  function login(email, password) {
    // Dummy: accept any email from dummy users with any password
    const found = users.find((u) => u.email === email)
    if (!found) {
      throw new Error('User not found')
    }
    const fakeToken = 'dummy-token-' + Date.now()
    token.value = fakeToken
    user.value = { ...found }
    isAuthenticated.value = true
    localStorage.setItem('token', fakeToken)
    localStorage.setItem('user', JSON.stringify(user.value))
    return { user: user.value, token: fakeToken }
  }

  function register(name, email, password) {
    // Dummy: create a new user locally
    const newUser = { id: Date.now(), name, email, role: 'petugas' }
    const fakeToken = 'dummy-token-' + Date.now()
    token.value = fakeToken
    user.value = newUser
    isAuthenticated.value = true
    localStorage.setItem('token', fakeToken)
    localStorage.setItem('user', JSON.stringify(newUser))
    return { user: newUser, token: fakeToken }
  }

  function logout() {
    token.value = null
    user.value = null
    isAuthenticated.value = false
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  return { user, token, isAuthenticated, login, register, logout }
})
