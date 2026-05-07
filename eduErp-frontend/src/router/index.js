import { createRouter, createWebHistory } from 'vue-router';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'root',
      component: () => import('../views/LoginView.vue'),
      meta: {
        title: 'Login',
        requiresAuth: false,
      },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/RegisterView.vue'),
      meta: {
        title: 'Registro',
        requiresAuth: false,
      },
    },
  ],
});
router.beforeEach((to) => {
  if (!localStorage.getItem('token') && to.meta.requiresAuth) {
    return { name: 'root' };
  }
});
router.afterEach((to) => {
  return (document.title = to.meta.title);
});

export default router;
