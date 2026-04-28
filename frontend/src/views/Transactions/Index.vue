<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/auth'
import Layout from '../../components/Layout.vue'

const authStore = useAuthStore()
const transactions = ref([])
const loading = ref(false)

const fetchTransactions = async () => {
  loading.value = true
  const response = await fetch('/api/transactions', {
    headers: {
      'Authorization': `Bearer ${authStore.token}`
    }
  })
  if (response.ok) {
    const data = await response.json()
    transactions.value = data.data
  }
  loading.value = false
}

onMounted(() => {
  fetchTransactions()
})
</script>

<template>
  <Layout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Transactions</h1>
      </div>

      <!-- Transactions List -->
      <div v-if="!loading" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="transaction in transactions" :key="transaction.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-900">{{ transaction.type }}</td>
              <td class="px-6 py-4 text-sm text-gray-900">{{ transaction.item?.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-900">${{ transaction.amount }}</td>
              <td class="px-6 py-4 text-sm text-gray-900">{{ transaction.quantity }}</td>
              <td class="px-6 py-4">
                <span
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-medium',
                    transaction.status === 'completed' ? 'bg-green-100 text-green-700' :
                    transaction.status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                    'bg-red-100 text-red-700'
                  ]"
                >
                  {{ transaction.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ new Date(transaction.created_at).toLocaleDateString() }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="text-gray-600 mt-4">Loading transactions...</p>
      </div>

      <!-- Empty State -->
      <div v-if="!loading && transactions.length === 0" class="text-center py-12">
        <div class="text-6xl mb-4">💳</div>
        <h3 class="text-xl font-bold text-gray-700 mb-2">No transactions yet</h3>
        <p class="text-gray-500">Transactions will appear here</p>
      </div>
    </div>
  </Layout>
</template>
