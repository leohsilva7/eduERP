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
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: {
        title: 'Dashboard',
        requiresAuth: true,
      },
    },
    {
      path: '/employees',
      name: 'employees',
      component: () => import('../views/ListEmployeesView.vue'),
      meta: {
        title: 'Funcionários',
        requiresAuth: true,
      },
    },
    {
      path: '/employees/create',
      name: 'createEmployee',
      component: () => import('../views/CreateEmployeeView.vue'),
      meta: {
        title: 'Cadastrar Funcionário',
        requiresAuth: true,
      },
    },
    {
      path: '/employees/edit/:id',
      name: 'editEmployee',
      component: () => import('../views/EditEmployeeView.vue'),
      props: true,
      meta: {
        title: 'Edição de Funcionário',
        requiresAuth: true,
      },
    },
  ],
});
router.beforeEach((to) => {
  if (to.meta.requiresAuth && !localStorage.getItem('token')) {
    return { name: 'root' };
  }
});
router.afterEach((to) => {
  return (document.title = to.meta.title);
});

export default router;
