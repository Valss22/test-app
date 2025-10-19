<template>
  <div class="search-box">
    <div class="row">
      <div class="col-md-6">
        <div class="input-group">
          <input
            type="text"
            class="form-control"
            placeholder="Поиск по описанию..."
            v-model="searchQuery"
            @input="onSearch"
          >
          <button class="btn btn-outline-secondary" type="button" @click="clearSearch">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TransactionSearch',
  data() {
    return {
      searchQuery: ''
    }
  },
  methods: {
    onSearch() {
      this.$emit('search', this.searchQuery);
    },
    clearSearch() {
      this.searchQuery = '';
      this.$emit('search', '');
    }
  }
}
</script>
