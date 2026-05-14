<template>
  <div
    class="message-container container d-flex min-vh-100 justify-content-center align-items-center"
    v-if="message"
  >
    <div class="alert alert-info" role="alert">
      <span>Erro na Requisição: {{ String(message) }}</span>
    </div>
  </div>
  <div class="d-flex min-vh-100">
    <SidebarComponent />
    <main class="container-fluid">
      <div
        class="container min-vh-100 d-flex justify-content-center align-items-center flex-column"
        v-if="loading"
      >
        <div class="spinner-border text-secondary" role="status"></div>
        <span class="text-center text-secondary">Carregando...</span>
      </div>
      <div class="table-responsive p-4" v-else>
        <div class="d-flex justify-content-sm-between align-items-center">
          <h1>Gerenciamento de Funcionários</h1>
          <button @click.prevent="router.push({ name: 'createEmployee' })" class="btn btn-primary">
            Cadastrar Funcionário
          </button>
        </div>
        <table class="table">
          <caption>
            Lista de Funcionários
          </caption>
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Número de Telefone</th>
              <th scope="col">Salário</th>
              <th scope="col">Data de Contratação</th>
              <th scope="col">Cargo</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="employee in employees.data" :key="employee.id">
              <th scope="row">{{ employee.id }}</th>
              <td
                style="cursor: pointer"
                @click.prevent="router.push({ name: 'editEmployee', params: { id: employee.id } })"
              >
                {{ employee.name }}
              </td>
              <td>{{ employee.phone_number }}</td>
              <td>{{ employee.salary }}</td>
              <td>{{ dateFormatter.format(new Date(employee.hiring_date)) }}</td>
              <td>{{ employee.role }}</td>
            </tr>
          </tbody>
        </table>
        <nav aria-label="Paginação da Tabela">
          <ul class="pagination">
            <li class="page-item" :class="{ disabled: paginationNumber === 1 }">
              <a href="#" class="page-link" @click.prevent="prevPage">Anterior</a>
            </li>
            <li class="page-item" :class="{ disabled: paginationNumber === lastPage }">
              <a href="#" class="page-link" @click.prevent="nextPage">Próxima</a>
            </li>
          </ul>
        </nav>
      </div>
    </main>
  </div>
</template>
<script setup>
import SidebarComponent from '@/components/SidebarComponent.vue';
import { useEmployee } from '@/composables/useEmployee.js';
import { computed, onBeforeMount, ref } from 'vue';
import router from '@/router/index.js';

const { loading, message, getAllEmployees, employees } = useEmployee();
onBeforeMount(async () => {
  await getAllEmployees(5, 1);
});
const lastPage = computed(() => {
  return employees.value.last_page;
});
const paginationNumber = ref(1);
const nextPage = async () => {
  if (paginationNumber.value < lastPage.value) {
    paginationNumber.value++;
    await getAllEmployees(5, paginationNumber.value);
  }
};
const prevPage = async () => {
  if (paginationNumber.value > 1) {
    paginationNumber.value--;
    await getAllEmployees(5, paginationNumber.value);
  }
};
const dateFormatter = new Intl.DateTimeFormat('pt-BR', {
  timeZone: 'America/Sao_Paulo',
  day: '2-digit',
  month: '2-digit',
  year: 'numeric',
  hour: '2-digit',
});
</script>
