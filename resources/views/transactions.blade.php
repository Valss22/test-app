<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>История операций - Балансы пользователей</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="app"></div>
    
    <script>
        // Transactions component
        const Transactions = {
            template: `
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>История операций</h1>
                        <div>
                            <a href="/dashboard" class="btn btn-outline-primary me-2">Главная</a>
                            <button @click="logout" class="btn btn-outline-danger">Выйти</button>
                        </div>
                    </div>
                    
                    <TransactionSearch @search="onSearch" />
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Все операции</h5>
                        </div>
                        <div class="card-body">
                            <TransactionList 
                                :transactions="transactions"
                                :loading="loading"
                                :error="error"
                            />
                            
                            <nav v-if="pagination && pagination.last_page > 1" class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item" :class="{ disabled: !pagination.prev_page_url }">
                                        <a class="page-link" href="#" @click="changePage(pagination.current_page - 1)">Предыдущая</a>
                                    </li>
                                    <li v-for="page in visiblePages" :key="page" 
                                        class="page-item" 
                                        :class="{ active: page === pagination.current_page }">
                                        <a class="page-link" href="#" @click="changePage(page)">{{ page }}</a>
                                    </li>
                                    <li class="page-item" :class="{ disabled: !pagination.next_page_url }">
                                        <a class="page-link" href="#" @click="changePage(pagination.current_page + 1)">Следующая</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            `,
            components: {
                TransactionSearch,
                TransactionList
            },
            data() {
                return {
                    transactions: [],
                    loading: false,
                    error: '',
                    searchQuery: '',
                    pagination: null,
                    currentPage: 1
                }
            },
            computed: {
                visiblePages() {
                    if (!this.pagination) return [];
                    const pages = [];
                    const current = this.pagination.current_page;
                    const last = this.pagination.last_page;
                    
                    for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) {
                        pages.push(i);
                    }
                    return pages;
                }
            },
            async mounted() {
                await this.loadTransactions();
            },
            methods: {
                async loadTransactions() {
                    this.loading = true;
                    this.error = '';
                    
                    try {
                        const params = new URLSearchParams({
                            page: this.currentPage,
                            search: this.searchQuery
                        });
                        
                        const response = await axios.get(`/api/transactions?${params}`);
                        this.transactions = response.data.data;
                        this.pagination = {
                            current_page: response.data.current_page,
                            last_page: response.data.last_page,
                            prev_page_url: response.data.prev_page_url,
                            next_page_url: response.data.next_page_url
                        };
                    } catch (error) {
                        this.error = 'Ошибка загрузки операций';
                        console.error('Error loading transactions:', error);
                    } finally {
                        this.loading = false;
                    }
                },
                onSearch(query) {
                    this.searchQuery = query;
                    this.currentPage = 1;
                    this.loadTransactions();
                },
                async changePage(page) {
                    if (page >= 1 && page <= this.pagination.last_page) {
                        this.currentPage = page;
                        await this.loadTransactions();
                    }
                },
                async logout() {
                    try {
                        await axios.post('/logout');
                        window.location.href = '/';
                    } catch (error) {
                        console.error('Logout error:', error);
                    }
                }
            }
        };
        
        // Mount transactions component
        const { createApp } = Vue;
        const app = createApp(Transactions);
        app.mount('#app');
    </script>
</body>
</html>
