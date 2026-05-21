<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-secondary p-3">
    <div class="container-fluid">
      <a class="navbar-brand" href="#" @click.prevent="router.push({ name: 'dashboard' })"
        >EduERP</a
      >
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarText"
        aria-controls="navbarText"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse w-100 justify-content-between" id="navbarText">
        <ul class="navbar-nav mb-2 mb-lg-0"></ul>
        <div class="d-flex align-items-center justify-content-center gap-2">
          <span class="navbar-text text-white">Olá, {{ decodedToken.name }}</span>
          <ThemeSwitcher />
          <button class="btn btn-danger" @click.prevent="logoutFunction" :disabled="loading">
            Sair
          </button>
        </div>
      </div>
    </div>
  </nav>
</template>
<script setup>
import { authToken } from '@/utils/authToken.js';
import router from '@/router/index.js';
import { useAuth } from '@/composables/useAuth.js';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';

const { decodedToken } = authToken();
const { logout, loading } = useAuth();
const logoutFunction = async () => {
  await logout();
  await router.push({ name: 'root' });
};
</script>
