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
      component: () => import('../views/employees/ListEmployeesView.vue'),
      meta: {
        title: 'Funcionários',
        requiresAuth: true,
      },
    },
    {
      path: '/employees/create',
      name: 'createEmployee',
      component: () => import('../views/employees/CreateEmployeeView.vue'),
      meta: {
        title: 'Cadastrar Funcionário',
        requiresAuth: true,
      },
    },
    {
      path: '/employees/edit/:id',
      name: 'editEmployee',
      component: () => import('../views/employees/EditEmployeeView.vue'),
      props: true,
      meta: {
        title: 'Edição de Funcionário',
        requiresAuth: true,
      },
    },
    {
      path: '/payslips',
      name: 'payslips',
      component: () => import('../views/payslips/ListPayslipsView.vue'),
      meta: {
        title: 'Holerites',
        requiresAuth: true,
      },
    },
    {
      path: '/payslips/create',
      name: 'createPayslip',
      component: () => import('../views/payslips/CreatePayslipView.vue'),
      meta: {
        title: 'Gerar Holerite',
        requiresAuth: true,
      },
    },
    {
      path: '/payslips/edit/:id',
      name: 'editPayslip',
      component: () => import('../views/payslips/EditPayslip.vue'),
      props: true,
      meta: {
        title: 'Edição de Holerite',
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
