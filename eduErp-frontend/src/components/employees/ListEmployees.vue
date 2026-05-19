<template>
  <NavbarComponent />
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
          <button
            @click.prevent="router.push({ name: 'createEmployee' })"
            class="btn btn-secondary"
          >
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
              <th scope="col">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="employee in employees.data" :key="employee.id">
              <th scope="row">{{ employee.id }}</th>
              <td>
                {{ employee.name }}
              </td>
              <td>{{ employee.phone_number }}</td>
              <td>{{ formatter.format(employee.salary) }}</td>
              <td>{{ dateFormatter.format(new Date(employee.hiring_date)) }}</td>
              <td>
                {{ employee.role.length > 50 ? employee.role.slice(0, 50) + '...' : employee.role }}
              </td>
              <td>
                <div class="actions d-flex gap-2">
                  <button
                    class="btn btn-info text-white"
                    @click.prevent="showEmployeeDetails(employee.id)"
                  >
                    Detalhes
                  </button>
                  <button class="btn btn-danger" @click="deleteEmployeeFunction(employee.id)">
                    Excluir
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="modal fade show d-block" v-if="showModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h3 class="modal-title fs-5" id="details-modal-label">Detalhes do Funcionário</h3>
                <button
                  class="btn-close"
                  @click.prevent="showModal = false"
                  aria-label="Close modal"
                ></button>
              </div>
              <div class="modal-body">
                <h4>Nome: {{ employeeById.name }}</h4>
                <p>
                  Salário:
                  <span class="text-success">{{ formatter.format(employeeById.salary) }}</span>
                </p>
                <p>Cargo: {{ employeeById.role }}</p>
                <p>Número de Telefone: {{ employeeById.phone_number }}</p>
                <p>Cep: {{ employeeById.cep }}</p>
                <p>Número da Residência: {{ employeeById.number }}</p>
                <p>Complemento: {{ employeeById?.complement }}</p>
                <p>Rua: {{ employeeById.street }}</p>
                <p>Bairro: {{ employeeById.neighborhood }}</p>
                <p>Estado: {{ employeeById.state }}</p>
                <p>
                  Data de Nascimento: {{ dateFormatter.format(new Date(employeeById.birth_date)) }}
                </p>
                <p>
                  Data de Contratação:
                  {{ dateFormatter.format(new Date(employeeById.hiring_date)) }}
                </p>
              </div>
              <div class="modal-footer">
                <button class="btn btn-danger" @click.prevent="showModal = false">Fechar</button>
                <button
                  class="btn btn-secondary"
                  @click.prevent="
                    router.push({ name: 'editEmployee', params: { id: employeeById.id } })
                  "
                >
                  Editar
                </button>
              </div>
            </div>
          </div>
        </div>
        <div v-if="showModal" class="modal-backdrop fade show"></div>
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
import NavbarComponent from '@/components/NavbarComponent.vue';

const {
  loading,
  message,
  getAllEmployees,
  employees,
  getEmployeeById,
  employeeById,
  deleteEmployee,
} = useEmployee();
const showModal = ref(false);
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
});
const formatter = new Intl.NumberFormat('pt-BR', {
  style: 'currency',
  currency: 'BRL',
});
const showEmployeeDetails = async (employeeId) => {
  showModal.value = true;
  if (showModal.value) {
    console.log(await getEmployeeById(employeeId));
  }
};
const deleteEmployeeFunction = async (employeeById) => {
  await deleteEmployee(employeeById);
};
</script>
