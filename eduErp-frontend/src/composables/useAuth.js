import { authToken } from '@/utils/authToken.js';
import { onUnmounted, ref } from 'vue';

export function useAuth() {
  const { token, saveToken, clearToken } = authToken();
  const apiUrl = 'http://127.0.0.1:8000/api/v1/auth';
  const loading = ref(false);
  const message = ref('');
  let isActive = true;
  async function register(registerFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/register`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(registerFormData),
      });
      const data = await res.json();
      if (res.status !== 201) throw new Error((message.value = data.message));
      message.value = data.message;
    } finally {
      loading.value = false;
    }
  }
  async function login(loginFormData) {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/login`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(loginFormData),
      });
      const data = await res.json();
      if (res.status !== 200) throw new Error((message.value = data.message));
      saveToken(data.token);
      message.value = data.message;
    } finally {
      loading.value = false;
    }
  }
  async function logout() {
    try {
      loading.value = true;
      const res = await fetch(`${apiUrl}/logout`, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token.value}`,
        },
      });
      const data = await res.json();
      if (res.status !== 204) throw new Error((message.value = data));
      clearToken();
      message.value = 'Deslogado com Sucesso!';
    } finally {
      loading.value = false;
    }
  }
  onUnmounted(() => {
    isActive = false;
  });
  return { loading, message, login, logout, register };
}
