<template>
  <div class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1 d-flex justify-content-center flex-column align-items-center">
      <h1 class="text-primary text-center">Registro</h1>
      <div class="container mt-5">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body shadow-lg">
                <div v-if="message" class="alert alert-info" role="alert">
                  <span>{{ message }}</span>
                </div>
                <form @submit.prevent="registerFunction" method="post">
                  <label class="form-label" for="name-id">Nome: </label>
                  <input
                    type="text"
                    class="form-control mb-3"
                    id="name-id"
                    required
                    v-model="formData.name"
                  />
                  <div class="form-text mb-3" v-if="formData.name.length < 4">
                    <span class="text-danger">Nome Inválido!</span>
                  </div>

                  <label class="form-label" for="email-id">Email: </label>
                  <input
                    type="email"
                    class="form-control mb-3"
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
                    id="password-id"
                    v-model="formData.password"
                    required
                  />
                  <div v-if="formData.password.length < 6" class="form-text mb-3">
                    <span class="text-danger">A Senha Deve ter no Minímo 6 Caracteres</span>
                  </div>

                  <div>
                    <button type="submit" class="btn btn-primary" :disabled="loading || !formValid">
                      {{ loading ? 'Carregando...' : 'Registrar' }}
                    </button>
                  </div>
                </form>
                <p class="mt-3">
                  Já Tem Uma Conta?
                  <a href="#" @click.prevent="router.push({ name: 'root' })"
                    >Clique Aqui Para Entrar</a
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

const { message, loading, register } = useAuth();
const formData = reactive({
  name: '',
  email: '',
  password: '',
});
const registerFunction = async () => {
  await register(formData);
  await router.push({ name: 'root' });
};
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const validateEmail = function (email) {
  return emailRegex.test(email);
};
const formValid = computed(() => {
  return (
    validateEmail(formData.email) && formData.password.length >= 6 && formData.name.length >= 4
  );
});
</script>
