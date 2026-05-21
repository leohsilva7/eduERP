<template>
  <NavbarComponent />
  <div class="d-flex min-vh-100">
    <SidebarComponent />
    <main class="container-fluid">
      <div class="container-fluid py-5">
        <div class="d-flex justify-content-sm-between align-items-center mb-4">
          <h1>Gerenciamento de Holerites</h1>
          <button @click.prevent="router.push({ name: 'createPayslip' })" class="btn btn-secondary">
            Gerar Holerite
          </button>
        </div>
        <div class="row g-4">
          <div v-for="payslip in payslips" :key="payslip.id" class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-capitalize">
                  Pagamento do Funcionário: {{ payslip.employee?.name }}, Referência:
                  {{ dateFormatter.format(new Date(payslip.date_reference)) }}
                </h5>
                <p>
                  Valor: <span class="text-success">{{ payslip.net_salary }}</span>
                </p>
              </div>
            </div>
          </div>
        </div>
        <div ref="loadMoreTrigger" class="text-center my-5">
          <div
            class="container min-vh-100 d-flex justify-content-center align-items-center flex-column"
            v-if="loading"
          >
            <div class="spinner-border text-secondary" role="status"></div>
            <span class="text-center text-secondary">Carregando...</span>
          </div>
          <p v-if="!hasMore && payslips.length > 0" class="text-muted mt-3">
            Você Chegou ao Fim da Lista!
          </p>
          <div
            class="message-container container d-flex min-vh-100 justify-content-center align-items-center"
            v-if="message"
          >
            <div class="alert alert-info" role="alert">
              <span>Erro na Requisição: {{ String(message) }}</span>
            </div>
          </div>
          <div>
            <button @click.prevent="getAllPayslips" class="btn btn-outline-secondary">
              Carregar Mais
            </button>
          </div>
        </div>
      </div>
    </main>
  </div>
  <FooterComponent />
</template>
<script setup>
import { usePayslip } from '@/composables/usePayslip.js';
import { onMounted, onUnmounted, ref } from 'vue';
import NavbarComponent from '@/components/NavbarComponent.vue';
import SidebarComponent from '@/components/SidebarComponent.vue';
import router from '@/router/index.js';
import FooterComponent from '@/components/FooterComponent.vue';

const { payslips, loading, hasMore, getAllPayslips, message } = usePayslip();
const loadMoreTrigger = ref(null);
let observer = null;

const dateFormatter = new Intl.DateTimeFormat('pt-BR', {
  timeZone: 'America/Sao_Paulo',
  month: '2-digit',
  year: 'numeric',
});
onMounted(() => {
  observer = new IntersectionObserver(
    (entries) => {
      const target = entries[0];
      if (target.isIntersecting && hasMore.value && !loading.value) {
        getAllPayslips();
      }
    },
    {
      rootMargin: '200px',
      threshold: 0.1,
    },
  );
  if (loadMoreTrigger.value) {
    observer.observe(loadMoreTrigger.value);
  }
});
onUnmounted(() => {
  if (observer) observer.disconnect();
});
</script>
