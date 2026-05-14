<template>
  <div class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 d-flex justify-content-center flex-column align-items-center">
      <h1 class="text-primary text-center">Login</h1>
      <div class="container mt-5">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body shadow-lg">
                <div v-if="message" class="alert alert-info" role="alert">
                  <span>{{ String(message) }}</span>
                </div>
                <form @submit.prevent="loginFunction" method="post">
                  <label class="form-label" for="email-id">Email: </label>
                  <input
                    type="email"
                    class="form-control mb-3"
                    name=""
                    id="email-id"
                    v-model="formData.email"
                    required
                  />
                  <div class="form-text mb-3" v-if="!validateEmail(formData.email)">
                    <span class="text-danger">Email Inválido!</span>
                  </div>
                  <label class="form-label" for="password-id">Senha: </label>
                  <input
                    type="password"
                    class="form-control mb-3"
                    name=""
                    id="password-id"
                    v-model="formData.password"
                    required
                  />
                  <div v-if="formData.password.length < 6" class="form-text mb-3">
                    <span class="text-danger">A Senha Deve ter no Minímo 6 Caracteres</span>
                  </div>
                  <div>
                    <button type="submit" class="btn btn-primary" :disabled="loading || !formValid">
                      {{ loading ? 'Carregando...' : 'Logar' }}
                    </button>
                  </div>
                </form>
                <p class="mt-3">
                  Não Tem Uma Conta?
                  <a href="#" @click.prevent="router.push({ name: 'register' })"
                    >Clique Aqui Para Criar</a
                  >
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <FooterComponent />
  </div>
</template>
<script setup>
import { useAuth } from '@/composables/useAuth.js';
import { computed, reactive } from 'vue';
import router from '@/router/index.js';
import FooterComponent from '@/components/FooterComponent.vue';

const { message, loading, login } = useAuth();
const formData = reactive({
  email: '',
  password: '',
});
const loginFunction = async () => {
  await login(formData);
  await router.push({ name: 'dashboard' });
};
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const validateEmail = function (email) {
  return emailRegex.test(email);
};
const formValid = computed(() => {
  return validateEmail(formData.email) && formData.password.length >= 6;
});
</script>
