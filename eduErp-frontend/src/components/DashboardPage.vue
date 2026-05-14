<template>
  <div
    class="container min-vh-100 d-flex justify-content-center align-items-center flex-column"
    v-if="loading"
  >
    <div class="spinner-border text-secondary" role="status"></div>
    <span class="text-center text-secondary">Carregando...</span>
  </div>
  <div
    class="message-container container d-flex min-vh-100 justify-content-center align-items-center"
    v-if="message"
  >
    <div class="alert alert-info" role="alert">
      <span>Erro na Requisição: {{ String(message) }}</span>
    </div>
  </div>
  <div class="d-flex flex-nowrap" v-else>
    <SidebarComponent />
    <h1>Teste</h1>
  </div>
</template>
<script setup>
import SidebarComponent from '@/components/SidebarComponent.vue';
import { useBalance } from '@/composables/useBalance.js';
import { onBeforeMount, ref } from 'vue';

const { balance, message, loading, getBalance } = useBalance();

const year = ref();
const month = ref();

const getPeriod = () => {
  const now = new Date();
  year.value = now.getFullYear();
  month.value = now.getMonth() + 1;
};
onBeforeMount(async () => {
  getPeriod();
  console.log(await getBalance(year.value, month.value));
});
</script>
