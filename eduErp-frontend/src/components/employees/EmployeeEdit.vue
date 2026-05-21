<template>
  <NavbarComponent />
  <div class="page w-100 h-100">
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
          <h1 class="text-primary text-center">Edição de Funcionário</h1>
          <div class="container mt-5">
            <div class="row justify-content-center">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-body shadow-lg">
                    <div v-if="message" class="alert alert-info" role="alert">
                      <span>{{ String(message) }}</span>
                    </div>
                    <form @submit.prevent="updateEmployeeFunction" method="post">
                      <label class="form-label" for="name-id">Nome: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="name-id"
                        v-model="formData.name"
                        required
                      />
                      <div class="form-text mb-3" v-if="formData.name.length > 256">
                        <span class="text-danger">Nome Inválido!</span>
                      </div>
                      <label class="form-label" for="salary-id">Salário: </label>
                      <input
                        type="number"
                        class="form-control mb-3"
                        id="salary-id"
                        step="0.01"
                        v-model="formData.salary"
                        required
                      />
                      <label class="form-label" for="birth-date-id">Data de Nascimento: </label>
                      <input
                        type="date"
                        class="form-control mb-3"
                        id="birth-date-id"
                        v-model="formData.birth_date"
                        required
                      />
                      <label class="form-label" for="hiring-date-id">Data de Contratação: </label>
                      <input
                        type="date"
                        class="form-control mb-3"
                        id="hiring-date-id"
                        v-model="formData.hiring_date"
                        required
                      />
                      <label class="form-label" for="role-id">Cargo: </label>
                      <select class="form-select" id="role-id" v-model="formData.role" required>
                        <option value="dev">Desenvolvedor</option>
                      </select>
                      <label class="form-label" for="phone-id">Número de Telefone: </label>
                      <input
                        type="tel"
                        class="form-control"
                        id="phone-id"
                        v-model="formData.phone_number"
                        required
                      />
                      <label class="form-label" for="cep-id">CEP: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="cep-id"
                        v-model="formData.cep"
                        required
                      />
                      <div class="form-text mb-3" v-if="formData.cep.length !== 8">
                        <span class="text-danger">CEP Inválido!</span>
                      </div>
                      <label class="form-label" for="number-id">Número da Residência: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="number-id"
                        v-model="formData.number"
                        required
                      />
                      <div class="form-text mb-3" v-if="formData.number.length > 5">
                        <span class="text-danger">Número Inválido!</span>
                      </div>
                      <label class="form-label" for="complement-id"
                        >Complemento da Residência (Opcional):
                      </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="complement-id"
                        v-model="formData.complement"
                      />
                      <label class="form-label" for="street-id">Rua da Residência: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="street-id"
                        v-model="formData.street"
                        required
                      />
                      <label class="form-label" for="neighborhood-id">Bairro da Residência: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="neighborhood-id"
                        v-model="formData.neighborhood"
                        required
                      />
                      <label class="form-label" for="state-id">Estado da Residência: </label>
                      <input
                        type="text"
                        class="form-control mb-3"
                        id="state-id"
                        v-model="formData.state"
                        required
                      />
                      <div class="d-flex justify-content-between">
                        <button
                          type="button"
                          @click.prevent="router.back()"
                          class="btn btn-warning"
                        >
                          Voltar
                        </button>
                        <button
                          type="submit"
                          class="btn btn-primary"
                          :disabled="loading || !formValid"
                        >
                          {{ loading ? 'Carregando...' : 'Atualizar' }}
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
import { computed, onBeforeMount, reactive } from 'vue';
import { useEmployee } from '@/composables/useEmployee.js';
import SidebarComponent from '@/components/SidebarComponent.vue';
import router from '@/router/index.js';
import NavbarComponent from '@/components/NavbarComponent.vue';

const { getEmployeeById, employeeById, loading, message, updateEmployee } = useEmployee();

const props = defineProps({
  id: String,
});
const formatDate = (date) => {
  return date.split('T')[0];
};
onBeforeMount(async () => {
  await getEmployeeById(props.id);
  Object.assign(formData, {
    ...employeeById.value,
    birth_date: formatDate(employeeById.value.birth_date),
    hiring_date: formatDate(employeeById.value.hiring_date),
  });
});
const formData = reactive({
  name: '',
  salary: '',
  birth_date: '',
  hiring_date: '',
  role: '',
  phone_number: '',
  cep: '',
  number: '',
  complement: '',
  street: '',
  neighborhood: '',
  state: '',
});
const formValid = computed(() => {
  return Boolean(
    formData.name.length < 256 && formData.cep.length === 8 && formData.number.length <= 5,
  );
});
const updateEmployeeFunction = async () => {
  await updateEmployee(props.id, formData);
  await router.push({ name: 'employees' });
};
</script>
