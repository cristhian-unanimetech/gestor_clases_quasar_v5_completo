const routes = [

  {
    path: '/auth',
    component: () => import('pages/AuthLayout.vue'),
    children: [
      { 
        path: '',
        name: 'login',
        component: () => import('pages/LoginPage.vue'),
        meta: { guest: true }
      },
      {
        path: 'register',
        name: 'register',
        component: () => import('pages/RegisterPage.vue'),
        meta: { guest: true },
      },
    ],
  },

  {
    path: '/',
    component: () => import('layouts/MainLayout.vue'),
    meta: { auth: true },
    children: [
      { path: 'dashboard', name: 'dashboard', component: () => import('pages/DashboardPage.vue') },
      { path: '', name: 'home', component: () => import('pages/HomePage.vue') },
      // { path: '', name: 'dashboard', component: () => import('pages/DashboardPage.vue') },
      // { path: 'home', name: 'home', component: () => import('pages/HomePage.vue') },

      { path: 'alumnos',
        name: 'alumnos', 
        component: () => import('pages/AlumnosPage.vue') },
      {
        path: 'profesores',
        name: 'profesores',
        component: () => import('pages/ProfesoresPage.vue'),
      },
      { path: 'salas',
        name: 'salas',
        component: () => import('pages/SalasPage.vue')
      },
      { path: 'clases',
        name: 'clases', 
        component: () => import('pages/ClasesPage.vue')
      },
      {
        path: 'clases/:id',
        name: 'clases-detail',
        component: () => import('pages/ClaseDetailPage.vue'),
      },
      { path: 'logs',
        name: 'logs',
        component: () => import('pages/LogsPage.vue')
      },
    ],
  },
  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/ErrorNotFound.vue'),
  },
]

export default routes
