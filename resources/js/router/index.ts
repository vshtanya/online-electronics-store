import { createRouter, createWebHistory } from 'vue-router'
import { categories } from '@/data/categories'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior(to, from, savedPosition) {
    return { top: 0 }
  },
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@/views/Header.vue'),
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginView.vue'),
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('@/views/RegisterView.vue'),
    },
    {
      path: '/profile',
      name: 'profile',
      component: () => import('@/views/ProfileView.vue'),
    },
    {
      path: '/catalog',
      name: 'catalog',
      component: () => import('@/views/CatalogView.vue'),
    },
    {
      path: '/cart',
      name: 'cart',
      component: () => import('@/views/CartView.vue'),
    },
    {
      path: '/about',
      name: 'about',
      component: () => import('@/views/AboutView.vue'),
    },

    {
      path: '/admin',
      redirect: '/admin/dashboard',
    },
    {
      path: '/admin/dashboard',
      name: 'admin-dashboard',
      component: () => import('@/views/admin/DashboardView.vue'),
    },
    {
      path: '/admin/products',
      name: 'admin-products',
      component: () => import('@/views/admin/ProductView.vue'),
    },
    {
      path: '/admin/orders',
      name: 'admin-orders',
      component: () => import('@/views/admin/OrdersView.vue'),
    },
    {
      path: '/admin/customers',
      name: 'admin-customers',
      component: () => import('@/views/admin/CustomersView.vue'),
    },
    {
      path: '/catalog/:slug',
      redirect: (to) => {
        const c = categories.find((x) => x.slug === to.params.slug)
        return { path: '/catalog', query: c ? { category: c.name } : {} }
      },
    },
    { path: '/product/:id', name: 'product', component: () => import('@/views/ProductView.vue') },
    { path: '/checkout', name: 'checkout', component: () => import('@/views/CheckoutView.vue') },
    { path: '/order/success', name: 'order-success', component: () => import('@/views/OrderSuccessView.vue') },
    { path: '/profile/orders', name: 'profile-orders', component: () => import('@/views/ProfileOrdersView.vue') },
  ],
})
  router.beforeEach((to) => {
  const token = localStorage.getItem('token')
  const role = localStorage.getItem('userRole')

  if (to.path.startsWith('/admin') && (!token || role !== 'admin')) return '/login'
  if (to.path.startsWith('/profile') && !token) return '/login'
})

export default router
