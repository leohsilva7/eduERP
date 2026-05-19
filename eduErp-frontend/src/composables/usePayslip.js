import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref, shallowRef } from 'vue';

export function usePayslip() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/payslips';
  const { token } = authToken();
  const loading = ref(false);
  const payslips = shallowRef([]);
  const page = ref(1);
  const hasMore = ref(true);
  const message = ref('');
  let isActive = true;
  async function getAllPayslips() {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=10&page_number=${page.value}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (!Array.isArray(data.data) || data.data.length === 0) hasMore.value = false;
      else {
        payslips.value = [...payslips.value, ...data.data];
        page.value++;
      }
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
    hasMore,
  };
}
