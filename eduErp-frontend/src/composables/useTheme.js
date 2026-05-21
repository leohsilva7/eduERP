import { onUnmounted, ref, watchEffect } from 'vue';

export function useTheme() {
  const theme = ref(localStorage.getItem('theme') || 'light');
  let isActive = true;
  watchEffect(() => {
    const activeTheme = theme.value;
    document.documentElement.setAttribute('data-bs-theme', activeTheme);
    localStorage.setItem('theme', activeTheme);
  });
  const toggleTheme = () => {
    theme.value = theme.value === 'light' ? 'dark' : 'light';
  };
  onUnmounted(() => {
    isActive = false;
  });
  return { theme, toggleTheme };
}
