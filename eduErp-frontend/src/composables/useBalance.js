import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useBalance() {
  const apiUrl = 'http://127.0.0.1:8000/api/v1/cash-flow/balance';
  const { token } = authToken();
  const loading = ref(false);
  const message = ref('');
  const balance = ref([]);
  let isActive = true;
  async function getBalance(year, month) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}?year=${year}&month=${month}`, {
        method: 'GET',
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data));
      balance.value = data;
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    isActive = false;
  });
  return { loading, message, balance, getBalance };
}
