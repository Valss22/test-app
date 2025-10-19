<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Балансы пользователей</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="app"></div>
    
    <script>
        // Dashboard component
        const Dashboard = {
            template: `
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1>Главная страница</h1>
                        <div>
                            <a href="/transactions" class="btn btn-outline-primary me-2">История операций</a>
                            <button @click="logout" class="btn btn-outline-danger">Выйти</button>
                        </div>
                    </div>
                    
                    <BalanceCard 
                        :balance="balance" 
                        :last-updated="lastUpdated"
                    />
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Последние операции</h5>
                        </div>
                        <div class="card-body">
                            <TransactionList 
                                :transactions="recentTransactions"
                                :loading="loading"
                                :error="error"
                            />
                        </div>
                    </div>
                </div>
            `,
            data() {
                return {
                    balance: 0,
                    recentTransactions: [],
                    loading: false,
                    error: '',
                    lastUpdated: '',
                    refreshInterval: null
                }
            },
            async mounted() {
                await this.loadData();
                this.startAutoRefresh();
            },
            beforeUnmount() {
                if (this.refreshInterval) {
                    clearInterval(this.refreshInterval);
                }
            },
            methods: {
                async loadData() {
                    this.loading = true;
                    this.error = '';
                    
                    try {
                        const [balanceResponse, transactionsResponse] = await Promise.all([
                            axios.get('/api/balance'),
                            axios.get('/api/transactions/recent')
                        ]);
                        
                        this.balance = balanceResponse.data.balance;
                        this.recentTransactions = transactionsResponse.data;
                        this.lastUpdated = new Date().toLocaleString('ru-RU');
                    } catch (error) {
                        this.error = 'Ошибка загрузки данных';
                        console.error('Error loading data:', error);
                    } finally {
                        this.loading = false;
                    }
                },
                startAutoRefresh() {
                    // Обновляем данные каждые 30 секунд
                    this.refreshInterval = setInterval(() => {
                        this.loadData();
                    }, 30000);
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
        
        // Mount dashboard component
        const { createApp } = Vue;
        const app = createApp(Dashboard);
        app.mount('#app');
    </script>
</body>
</html>
