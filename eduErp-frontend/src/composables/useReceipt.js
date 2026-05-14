import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useReceipt() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/receipts';
  const { token } = authToken();
  const loading = ref(false);
  const message = ref('');
  const receipts = ref([]);
  const totalReceipts = ref([]);
  let isActive = true;
  async function getAllReceipts(pageSize, pageNumber) {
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
      receipts.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getReceiptById(id) {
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
      receipts.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function getReceiptsSummary(year, month) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/summary?year${year}&month=${month}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      totalReceipts.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createReceipt(receiptFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(receiptFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Conta a Receber Adicionada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updateReceipt(id, receiptFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(receiptFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Conta a Receber Atualizada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deleteReceipt(id) {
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
      message.value = 'Conta a Receber Deletada com Sucesso!';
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
    receipts,
    getAllReceipts,
    getReceiptById,
    createReceipt,
    updateReceipt,
    deleteReceipt,
    totalReceipts,
    getReceiptsSummary,
  };
}
