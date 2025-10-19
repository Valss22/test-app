<template>
  <div class="balance-card">
    <div class="row align-items-center">
      <div class="col">
        <h4 class="mb-1">Текущий баланс</h4>
        <h2 class="mb-0">{{ formatCurrency(balance) }}</h2>
        <small class="opacity-75">Обновлено: {{ lastUpdated }}</small>
      </div>
      <div class="col-auto">
        <i class="fas fa-wallet fa-3x opacity-50"></i>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BalanceCard',
  props: {
    balance: {
      type: Number,
      default: 0
    },
    lastUpdated: {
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
    }
  }
}
</script>
