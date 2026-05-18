import { computed, ref } from 'vue';

export function authToken() {
  const token = ref(localStorage.getItem('token'));
  const isAuthenticated = ref(!!localStorage.getItem('token'));
  const saveToken = (tokenValue) => {
    token.value = tokenValue;
    localStorage.setItem('token', tokenValue);
    isAuthenticated.value = true;
  };
  const clearToken = () => {
    token.value = null;
    localStorage.removeItem('token');
    isAuthenticated.value = false;
  };
  const decodedToken = computed(() => {
    const base64Url = token.value.split('.')[1];
    const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    const jsonPayload = decodeURIComponent(
      window
        .atob(base64)
        .split('')
        .map((c) => '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2))
        .join(''),
    );
    return JSON.parse(jsonPayload);
  });
  return { token, isAuthenticated, saveToken, clearToken, decodedToken };
}
