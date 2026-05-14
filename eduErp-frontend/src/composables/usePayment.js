import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function usePayment() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/payments';
  const { token } = authToken();
  const payments = ref([]);
  const totalSummary = ref([]);
  const loading = ref(false);
  const message = ref('');
  let isActive = true;
  async function getAllPayments(pageSize, pageNumber) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?page_size=${pageSize}&${pageNumber}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      payments.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getPaymentById(id) {
    try {
      loading.value = false;
      const res = await fetch(`${apiUrl}/${id}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      payments.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function getPaymentSummary(year, month) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/summary?year=${year}&month=${month}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      totalSummary.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createPayment(paymentFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(paymentFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Conta a Pagar Adicionada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updatePayment(id, paymentFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(paymentFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Conta a Pagar Atualizada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deletePayment(id) {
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
      message.value = 'Conta a Pagar Deletada com Sucesso!';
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
    payments,
    getAllPayments,
    getPaymentById,
    createPayment,
    updatePayment,
    deletePayment,
    totalSummary,
    getPaymentSummary,
  };
}
