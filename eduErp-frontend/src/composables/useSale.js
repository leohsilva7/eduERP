import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useSale() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/sales';
  const { token } = authToken();
  const loading = ref(false);
  const message = ref('');
  const sales = ref([]);
  const totalSales = ref([]);
  let isActive = true;
  async function getAllSales(pageSize, pageNumber) {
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
      sales.value = data.data;
    } finally {
      loading.value = false;
    }
  }
  async function getSaleById(id) {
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
      sales.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function getSalesSummary(year, month, day) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/summary?year=${year}&month=${month}&day=${day}`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      totalSales.value = data;
    } finally {
      loading.value = false;
    }
  }
  async function createSale(saleFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(saleFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data));
      message.value = 'Venda Criada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function updateSale(id, saleFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/${id}`, {
        method: 'PUT',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
        body: JSON.stringify(saleFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      message.value = 'Venda Atualizada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  async function deleteSale(id) {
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
      message.value = 'Venda Deletada com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    isActive = false;
  });
  return { loading, message, sales, getAllSales, getSaleById, createSale, updateSale, deleteSale };
}
