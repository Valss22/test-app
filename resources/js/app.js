import './bootstrap';
import { createApp } from 'vue';
import App from './components/App.vue';
import BalanceCard from './components/BalanceCard.vue';
import TransactionList from './components/TransactionList.vue';
import TransactionSearch from './components/TransactionSearch.vue';

// Create Vue app
const app = createApp(App);

// Register components globally
app.component('BalanceCard', BalanceCard);
app.component('TransactionList', TransactionList);
app.component('TransactionSearch', TransactionSearch);

app.mount('#app');
