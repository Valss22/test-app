<template>
  <div id="app">
    <div v-if="!isAuthenticated" class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="text-center">Вход в систему</h3>
            </div>
            <div class="card-body">
              <form @submit.prevent="login">
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control"
                    id="email"
                    v-model="loginForm.email"
                    required
                  >
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Пароль</label>
                  <input
                    type="password"
                    class="form-control"
                    id="password"
                    v-model="loginForm.password"
                    required
                  >
                </div>
                <div v-if="loginError" class="alert alert-danger">
                  {{ loginError }}
                </div>
                <button type="submit" class="btn btn-primary w-100" :disabled="loading">
                  <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                  Войти
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
          <a class="navbar-brand" href="#">Балансы пользователей</a>
          <div class="navbar-nav ms-auto">
            <a class="nav-link" href="#" @click="logout">Выйти</a>
          </div>
        </div>
      </nav>

      <div class="container mt-4">
        <router-view></router-view>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'App',
  data() {
    return {
      isAuthenticated: false,
      loading: false,
      loginError: '',
      loginForm: {
        email: '',
        password: ''
      }
    }
  },
  mounted() {
    this.checkAuth();
  },
  methods: {
    async checkAuth() {
      try {
        const response = await axios.get('/api/user');
        this.isAuthenticated = true;
        this.$router.push('/dashboard');
      } catch (error) {
        this.isAuthenticated = false;
      }
    },
    async login() {
      this.loading = true;
      this.loginError = '';
      
      try {
        const response = await axios.post('/login', this.loginForm);
        this.isAuthenticated = true;
        this.$router.push('/dashboard');
      } catch (error) {
        this.loginError = 'Неверные учетные данные';
      } finally {
        this.loading = false;
      }
    },
    async logout() {
      try {
        await axios.post('/logout');
        this.isAuthenticated = false;
        this.$router.push('/');
      } catch (error) {
        console.error('Logout error:', error);
      }
    }
  }
}
</script>
