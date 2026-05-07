import { ref } from 'vue';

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
  return { token, isAuthenticated, saveToken, clearToken };
}
