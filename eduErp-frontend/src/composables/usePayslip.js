import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function usePayslip() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/payslips';
  const { token } = authToken();
  const loading = ref(false);
  const payslips = ref([]);
  const message = ref('');
  let isActive = true;
  async function getAllPayslips(pageSize, pageNumber) {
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
      payslips.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getPayslipById(id) {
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
      payslips.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function createPayslip(payslipFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(payslipFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Folha de Pagamento Gerada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updatePayslip(id, payslipFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(payslipFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Folha de Pagamento Atualizada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deletePayslip(id) {
    try {
      loading.value = false;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Folha de Pagamento Deletada com Sucesso!';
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
    payslips,
    getAllPayslips,
    getPayslipById,
    createPayslip,
    updatePayslip,
    deletePayslip,
  };
}
