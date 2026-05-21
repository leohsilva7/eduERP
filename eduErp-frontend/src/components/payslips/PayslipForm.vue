<template>
  <div class="page min-vh-100 w-100">
    <NavbarComponent />
    <div class="d-flex min-vh-100">
      <SidebarComponent />
      <div class="container-fluid">
        <div
          class="container min-vh-100 d-flex justify-content-center align-items-center flex-column"
          v-if="loading"
        >
          <div class="spinner-border text-secondary" role="status"></div>
          <span class="text-center text-secondary">Carregando...</span>
        </div>
        <main class="flex-grow-1 d-flex justify-content-center flex-column align-items-center">
          <h1 class="text-center">Gerar Holerite</h1>
          <div class="container mt-5">
            <div class="row justify-content-center">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-body shadow-lg">
                    <div v-if="message" class="alert alert-info" role="alert">
                      <span>{{ String(message) }}</span>
                    </div>
                    <form method="post" @submit.prevent="createPayslipFunction">
                      <div class="search-container position-relative mb-3">
                        <label for="search-input" class="form-label">Pesquisar Funcionário</label>
                        <div class="input-group">
                          <input
                            type="text"
                            class="form-control"
                            v-model="searchQuery"
                            id="search-input"
                            autocomplete="off"
                            placeholder="Digite para Buscar..."
                            @input="handleInput"
                            @blur="closeDropdown"
                          />
                          <span v-if="loadingEmployees" class="input-group-text">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                          </span>
                        </div>
                        <ul
                          v-if="showDropdown"
                          class="dropdown-menu show w-100 shadow-sm"
                          style="top: 100%"
                        >
                          <li v-for="employee in employees" :key="employee.id">
                            <button
                              type="button"
                              class="dropdown-item d-flex justify-content-between align-items-center"
                              @click="selectItem(employee)"
                            >
                              <span>{{ employee.name }}</span>
                              <small class="text-muted">#{{ employee.id }}</small>
                            </button>
                          </li>
                        </ul>
                      </div>
                      <div class="mb-3">
                        <label for="reference-date" class="form-label">Data de Referência</label>
                        <input
                          type="date"
                          class="form-control"
                          id="reference-date"
                          v-model="formData.date_reference"
                          required
                        />
                      </div>
                      <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                          <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="hours-input"
                            v-model="formData.hours_extra"
                            required
                          />
                          <label for="hours-input">Horas Extras (em Horas):</label>
                        </div>
                        <span class="input-group-text">Horas</span>
                      </div>
                      <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                          <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="inss-input"
                            placeholder="inss"
                            v-model="formData.INSS"
                            max="100.00"
                            required
                          />
                          <label for="inss-input">INSS (em %):</label>
                        </div>
                        <span class="input-group-text">%</span>
                      </div>
                      <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                          <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="irrf-input"
                            placeholder="irrf"
                            v-model="formData.IRRF"
                            max="100.00"
                            required
                          />
                          <label for="irrf-input">IRRF (em %):</label>
                        </div>
                        <span class="input-group-text">%</span>
                      </div>
                      <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                          <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="benefits-input"
                            placeholder="benefits"
                            v-model="formData.benefits"
                            max="100.00"
                            required
                          />
                          <label for="benefits-input">Benefícios (em %):</label>
                        </div>
                        <span class="input-group-text">%</span>
                      </div>
                      <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                          <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="others-input"
                            placeholder="others"
                            v-model="formData.others"
                            max="100.00"
                            required
                          />
                          <label for="others-input">Outros (em %):</label>
                        </div>
                        <span class="input-group-text">%</span>
                      </div>
                      <div class="mb-3">
                        <label for="payment-date" class="form-label">Data de Pagamento</label>
                        <input
                          type="date"
                          class="form-control"
                          id="payment-date"
                          v-model="formData.payment_date"
                          required
                        />
                      </div>
                      <div class="mb-3">
                        <label for="expires-date" class="form-label">Data de Vencimento</label>
                        <input
                          type="date"
                          class="form-control"
                          id="expires-date"
                          v-model="formData.expires_date"
                          required
                        />
                      </div>
                      <div class="d-flex justify-content-between">
                        <button class="btn btn-warning" @click.prevent="router.back()">
                          Voltar
                        </button>
                        <button class="btn btn-primary" type="submit" :disabled="loading">
                          {{ loading ? 'Carregando...' : 'Gerar' }}
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  </div>
</template>
<script setup>
import NavbarComponent from '@/components/NavbarComponent.vue';
import SidebarComponent from '@/components/SidebarComponent.vue';
import { usePayslip } from '@/composables/usePayslip.js';
import router from '@/router/index.js';
import { useEmployee } from '@/composables/useEmployee.js';
import { reactive, ref } from 'vue';

const { message, createPayslip, loading } = usePayslip();
const { getEmployeeOptions, employees } = useEmployee();

const searchQuery = ref('');
const showDropdown = ref(false);
const loadingEmployees = ref(false);

let abortController = null;
let debounceTimer = null;

const closeDropdown = () => {
  setTimeout(() => {
    showDropdown.value = false;
  }, 200);
};
const fetchEmployeesResults = async (query) => {
  if (query.length < 2) {
    showDropdown.value = false;
    return;
  }
  if (abortController) abortController.abort();
  abortController = new AbortController();

  loadingEmployees.value = true;

  try {
    await getEmployeeOptions(query);
    showDropdown.value = employees.value.length > 0;
  } catch (err) {
    if (err.name !== 'AbortError') showDropdown.value = false;
  } finally {
    loadingEmployees.value = false;
  }
};
const handleInput = () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    fetchEmployeesResults(searchQuery.value);
  }, 600);
};

const selectItem = (employee) => {
  formData.employee_id = employee.id;
  searchQuery.value = employee.name;
  showDropdown.value = false;
};

const formData = reactive({
  employee_id: null,
  date_reference: '',
  hours_extra: null,
  INSS: '',
  IRRF: '',
  benefits: '',
  others: '',
  payment_date: '',
  expires_date: '',
});
const createPayslipFunction = async () => {
  try {
    await createPayslip(formData);
    await router.push({ name: 'payslips' });
  } catch (e) {
    message.value = e.message;
  }
};
</script>
