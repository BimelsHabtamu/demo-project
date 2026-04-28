<script setup>
import { ref, onMounted } from 'vue'
import { useItemsStore } from '../../stores/items'
import { useAuthStore } from '../../stores/auth'
import Layout from '../../components/Layout.vue'

const itemsStore = useItemsStore()
const authStore = useAuthStore()

const showModal = ref(false)
const editingItem = ref(null)
const form = ref({
  name: '',
  description: '',
  status: 'active',
  value: 0,
  quantity: 0,
  category_id: null,
})

const filters = ref({
  search: '',
  status: '',
  page: 1,
})

const categories = ref([])

const fetchCategories = async () => {
  const response = await fetch('/api/categories', {
    headers: {
      'Authorization': `Bearer ${authStore.token}`
    }
  })
  if (response.ok) {
    categories.value = await response.json()
  }
}

const openCreateModal = () => {
  editingItem.value = null
  form.value = {
    name: '',
    description: '',
    status: 'active',
    value: 0,
    quantity: 0,
    category_id: null,
  }
  showModal.value = true
}

const openEditModal = (item) => {
  editingItem.value = item
  form.value = { ...item }
  showModal.value = true
}

const handleSubmit = async () => {
  try {
    if (editingItem.value) {
      await itemsStore.updateItem(editingItem.value.id, form.value)
    } else {
      await itemsStore.createItem(form.value)
    }
    showModal.value = false
  } catch (error) {
    alert('Failed to save item')
  }
}

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this item?')) {
    await itemsStore.deleteItem(id)
  }
}

const handleSearch = () => {
  itemsStore.fetchItems(filters.value)
}

onMounted(() => {
  itemsStore.fetchItems()
  fetchCategories()
})
</script>

<template>
  <Layout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Items</h1>
        <button
          @click="openCreateModal"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium"
        >
          + Add Item
        </button>
      </div>

      <!-- Filters -->
      <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200">
        <div class="flex gap-4">
          <input
            v-model="filters.search"
            @input="handleSearch"
            placeholder="Search items..."
            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          />
          <select
            v-model="filters.status"
            @change="handleSearch"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>

      <!-- Items Grid -->
      <div v-if="!itemsStore.loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="item in itemsStore.items"
          :key="item.id"
          class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition"
        >
          <div class="flex items-start justify-between mb-4">
            <div>
              <h3 class="text-lg font-bold text-gray-800">{{ item.name }}</h3>
              <p class="text-sm text-gray-600 mt-1">{{ item.description }}</p>
            </div>
            <span
              :class="[
                'px-3 py-1 rounded-full text-xs font-medium',
                item.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'
              ]"
            >
              {{ item.status }}
            </span>
          </div>

          <div class="space-y-2 mb-4">
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Value:</span>
              <span class="font-medium text-gray-800">${{ item.value }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Quantity:</span>
              <span class="font-medium text-gray-800">{{ item.quantity }}</span>
            </div>
            <div v-if="item.category" class="flex justify-between text-sm">
              <span class="text-gray-600">Category:</span>
              <span class="font-medium text-gray-800">{{ item.category.name }}</span>
            </div>
          </div>

          <div class="flex gap-2">
            <button
              @click="openEditModal(item)"
              class="flex-1 px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium"
            >
              Edit
            </button>
            <button
              @click="handleDelete(item.id)"
              class="flex-1 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium"
            >
              Delete
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="itemsStore.loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="text-gray-600 mt-4">Loading items...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!itemsStore.loading && itemsStore.items.length === 0" class="text-center py-12">
        <div class="text-6xl mb-4">📦</div>
        <h3 class="text-xl font-bold text-gray-700 mb-2">No items yet</h3>
        <p class="text-gray-500 mb-4">Get started by creating your first item</p>
        <button
          @click="openCreateModal"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium"
        >
          Create First Item
        </button>
      </div>

      <!-- Modal -->
      <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
          <h2 class="text-2xl font-bold text-gray-800 mb-6">
            {{ editingItem ? 'Edit Item' : 'Create Item' }}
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

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Value</label>
                <input
                  v-model.number="form.value"
                  type="number"
                  step="0.01"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input
                  v-model.number="form.quantity"
                  type="number"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
              <select
                v-model="form.status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
              <select
                v-model="form.category_id"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option :value="null">No Category</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                  {{ cat.name }}
                </option>
              </select>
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
                {{ editingItem ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Layout>
</template>
