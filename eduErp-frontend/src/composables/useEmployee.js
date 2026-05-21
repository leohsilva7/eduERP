import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useEmployee() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/employees';
  const employees = ref([]);
  const employeeById = ref([]);
  const loading = ref(false);
  const message = ref('');
  let isActive = true;
  const { token } = authToken();
  async function getAllEmployees(pageSize, pageNumber) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=${pageSize}&page_number=${pageNumber}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      employees.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function getEmployeeOptions(query) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/options?q=${query}`, {
        method: 'GET',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      employees.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function getEmployeeById(id) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      employeeById.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createEmployee(employeeFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(employeeFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Funcionário Adicionado com Sucesso';
    } finally {
      loading.value = false;
    }
  }
  async function updateEmployee(id, employeeFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(employeeFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Funcionário Atualizado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deleteEmployee(id) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    isActive = false;
  });
  return {
    loading,
    message,
    getAllEmployees,
    getEmployeeById,
    createEmployee,
    updateEmployee,
    deleteEmployee,
    employees,
    employeeById,
    getEmployeeOptions,
  };
}
