import { defineStore } from 'pinia'
import { api } from 'boot/axios'
import axios from 'axios'

// Instancia separada para el csrf-cookie, apunta a la raíz del backend sin /api
const backendApi = axios.create({
  baseURL: import.meta.env.VITE_BACKEND_URL,  // http://127.0.0.1:8000
  withCredentials: true,
  headers: {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
})

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    initialized: false,
    loading: false,
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
    fullName: (state) => state.user?.name ?? '',
  },

  actions: {
    async csrf() {
      await backendApi.get('/sanctum/csrf-cookie')
    },

    async login(credentials) {
      this.loading = true
      try {
        await this.csrf()
        const { data } = await api.post('/login', credentials)
        this.user = data.user
        return this.user
      } finally {
        this.loading = false
      }
    },

    async register(payload) {
      this.loading = true
      try {
        await this.csrf()
        const { data } = await api.post('/register', payload)
        this.user = data.user
        return this.user
      } finally {
        this.loading = false
      }
    },

    async fetchUser() {
      try {
        const { data } = await api.get('/me')
        this.user = data
      } catch {
        this.user = null
      } finally {
        this.initialized = true
      }
    },

    async logout() {
      try {
        await api.post('/logout')
      } finally {
        this.user = null
      }
    },
  },
})
