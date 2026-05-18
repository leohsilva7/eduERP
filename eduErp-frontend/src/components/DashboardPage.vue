<template>
  <div class="page">
    <NavbarComponent />
    <div
      class="message-container container d-flex min-vh-100 justify-content-center align-items-center"
      v-if="message"
    >
      <div class="alert alert-info" role="alert">
        <span>Erro na Requisição: {{ String(message) }}</span>
      </div>
    </div>
    <div class="d-flex min-vh-100" v-else>
      <SidebarComponent />
      <div
        class="container min-vh-100 d-flex justify-content-center align-items-center flex-column"
        v-if="loading"
      >
        <div class="spinner-border text-secondary" role="status"></div>
        <span class="text-center text-secondary">Carregando...</span>
      </div>
      <div
        class="container-fluid py-4 d-flex flex-column align-items-center justify-content-center"
        v-else
      >
        <h1 class="mb-3 text-center">Painel Geral</h1>
        <p class="text-center fs-3">Saldo Mensal: {{ formatter.format(balance.total_balance) }}</p>
        <p class="text-info fs-4 text-center">Mês/Ano: {{ balance.month }}/{{ balance.year }}</p>
        <div class="row w-100 justify-content-center g-3">
          <div class="col-12 col-lg-5">
            <div class="card bg-light border-danger shadow-lg text-center h-100">
              <div class="card-header">Pagamentos</div>
              <div class="card-body">
                <h5 class="card-title text-danger">
                  {{ formatter.format(balance.total_payments) }}
                </h5>
                <p class="card-text">{{}}</p>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-5">
            <div class="card bg-dark shadow-lg text-center h-100">
              <div class="card-header text-white">Recebimentos</div>
              <div class="card-body">
                <h5 class="card-title text-success">
                  {{ formatter.format(balance.total_receipts) }}
                </h5>
                <p class="card-text">{{}}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import SidebarComponent from '@/components/SidebarComponent.vue';
import { useBalance } from '@/composables/useBalance.js';
import { onBeforeMount, ref } from 'vue';
import NavbarComponent from '@/components/NavbarComponent.vue';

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
  await getBalance(year.value, month.value);
});
const formatter = new Intl.NumberFormat('pt-BR', {
  style: 'currency',
  currency: 'BRL',
});
</script>
