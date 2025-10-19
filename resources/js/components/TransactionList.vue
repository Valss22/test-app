<template>
  <div>
    <div v-if="loading" class="loading">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Загрузка...</span>
      </div>
    </div>
    
    <div v-else-if="error" class="error">
      {{ error }}
    </div>
    
    <div v-else>
      <div v-if="transactions.length === 0" class="text-center py-4">
        <p class="text-muted">Транзакции не найдены</p>
      </div>
      
      <div v-else>
        <div v-for="transaction in transactions" :key="transaction.id" 
             class="transaction-item" 
             :class="{ 'debit': transaction.type === 'debit' }">
          <div class="row">
            <div class="col">
              <h6 class="mb-1">{{ transaction.description }}</h6>
              <small class="text-muted">{{ formatDate(transaction.created_at) }}</small>
            </div>
            <div class="col-auto">
              <span class="badge" :class="transaction.type === 'credit' ? 'bg-success' : 'bg-danger'">
                {{ transaction.type === 'credit' ? '+' : '-' }}{{ formatCurrency(transaction.amount) }}
              </span>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col">
              <small class="text-muted">
                Баланс после операции: {{ formatCurrency(transaction.balance_after) }}
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TransactionList',
  props: {
    transactions: {
      type: Array,
      default: () => []
    },
    loading: {
      type: Boolean,
      default: false
    },
    error: {
      type: String,
      default: ''
    }
  },
  methods: {
    formatCurrency(amount) {
      return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB'
      }).format(amount);
    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleString('ru-RU');
    }
  }
}
</script>
