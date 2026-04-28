import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useAuthStore } from './auth'

export const useItemsStore = defineStore('items', () => {
  const items = ref([])
  const loading = ref(false)
  const pagination = ref({})

  const fetchItems = async (params = {}) => {
    loading.value = true
    const authStore = useAuthStore()

    const queryString = new URLSearchParams(params).toString()
    const response = await fetch(`/api/items?${queryString}`, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
      },
    })

    if (response.ok) {
      const data = await response.json()
      items.value = data.data
      pagination.value = {
        current_page: data.current_page,
        last_page: data.last_page,
        per_page: data.per_page,
        total: data.total,
      }
    }

    loading.value = false
  }

  const createItem = async (itemData) => {
    const authStore = useAuthStore()

    const response = await fetch('/api/items', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${authStore.token}`,
      },
      body: JSON.stringify(itemData),
    })

    if (!response.ok) {
      throw new Error('Failed to create item')
    }

    await fetchItems()
  }

  const updateItem = async (id, itemData) => {
    const authStore = useAuthStore()

    const response = await fetch(`/api/items/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${authStore.token}`,
      },
      body: JSON.stringify(itemData),
    })

    if (!response.ok) {
      throw new Error('Failed to update item')
    }

    await fetchItems()
  }

  const deleteItem = async (id) => {
    const authStore = useAuthStore()

    const response = await fetch(`/api/items/${id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
      },
    })

    if (!response.ok) {
      throw new Error('Failed to delete item')
    }

    await fetchItems()
  }

  return {
    items,
    loading,
    pagination,
    fetchItems,
    createItem,
    updateItem,
    deleteItem,
  }
})
