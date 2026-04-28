<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import Layout from '../../components/Layout.vue'

const authStore = useAuthStore()
const categories = ref([])
const loading = ref(false)
const showModal = ref(false)
const editingCategory = ref(null)

const form = ref({
  name: '',
  description: '',
  color: '#3B82F6',
})

const fetchCategories = async () => {
  loading.value = true
  const response = await fetch('/api/categories', {
    headers: {
      'Authorization': `Bearer ${authStore.token}`
    }
  })
  if (response.ok) {
    categories.value = await response.json()
  }
  loading.value = false
}

const openCreateModal = () => {
  editingCategory.value = null
  form.value = {
    name: '',
    description: '',
    color: '#3B82F6',
  }
  showModal.value = true
}

const openEditModal = (category) => {
  editingCategory.value = category
  form.value = { ...category }
  showModal.value = true
}

const handleSubmit = async () => {
  try {
    const url = editingCategory.value 
      ? `/api/categories/${editingCategory.value.id}`
      : '/api/categories'
    
    const method = editingCategory.value ? 'PUT' : 'POST'

    const response = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${authStore.token}`,
      },
      body: JSON.stringify(form.value),
    })

    if (response.ok) {
      showModal.value = false
      fetchCategories()
    }
  } catch (error) {
    alert('Failed to save category')
  }
}

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this category?')) {
    const response = await fetch(`/api/categories/${id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
      },
    })

    if (response.ok) {
      fetchCategories()
    }
  }
}

onMounted(() => {
  fetchCategories()
})
</script>

<template>
  <Layout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Categories</h1>
        <button
          @click="openCreateModal"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium"
        >
          + Add Category
        </button>
      </div>

      <!-- Categories Grid -->
      <div v-if="!loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="category in categories"
          :key="category.id"
          class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition"
        >
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-3">
              <div 
                class="w-12 h-12 rounded-lg"
                :style="{ backgroundColor: category.color }"
              ></div>
              <div>
                <h3 class="text-lg font-bold text-gray-800">{{ category.name }}</h3>
                <p class="text-sm text-gray-600">{{ category.items_count || 0 }} items</p>
              </div>
            </div>
          </div>

          <p class="text-sm text-gray-600 mb-4">{{ category.description }}</p>

          <div class="flex gap-2">
            <button
              @click="openEditModal(category)"
              class="flex-1 px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium"
            >
              Edit
            </button>
            <button
              @click="handleDelete(category.id)"
              class="flex-1 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium"
            >
              Delete
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="text-gray-600 mt-4">Loading categories...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!loading && categories.length === 0" class="text-center py-12">
        <div class="text-6xl mb-4">🏷️</div>
        <h3 class="text-xl font-bold text-gray-700 mb-2">No categories yet</h3>
        <p class="text-gray-500 mb-4">Create categories to organize your items</p>
        <button
          @click="openCreateModal"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium"
        >
          Create First Category
        </button>
      </div>

      <!-- Modal -->
      <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
          <h2 class="text-2xl font-bold text-gray-800 mb-6">
            {{ editingCategory ? 'Edit Category' : 'Create Category' }}
          </h2>

          <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
              <input
                v-model="form.name"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
              <textarea
                v-model="form.description"
                rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              ></textarea>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
              <input
                v-model="form.color"
                type="color"
                class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer"
              />
            </div>

            <div class="flex gap-3 pt-4">
              <button
                type="button"
                @click="showModal = false"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
              >
                {{ editingCategory ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Layout>
</template>
