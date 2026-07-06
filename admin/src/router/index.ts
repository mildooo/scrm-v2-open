import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/views/login/Login.vue'),
    meta: { title: '登录', requiresAuth: false },
  },
  {
    path: '/',
    component: () => import('@/views/Layout.vue'),
    redirect: '/dashboard',
    meta: { requiresAuth: true },
    children: [
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: () => import('@/views/dashboard/Dashboard.vue'),
        meta: { title: '工作台', icon: 'DataAnalysis' },
      },
      {
        path: 'customer',
        name: 'Customer',
        component: () => import('@/views/customer/List.vue'),
        meta: { title: '客户管理', icon: 'User' },
      },
      {
        path: 'tag',
        name: 'Tag',
        component: () => import('@/views/tag/Tag.vue'),
        meta: { title: '标签管理', icon: 'CollectionTag' },
      },
      {
        path: 'channel',
        name: 'Channel',
        component: () => import('@/views/channel/Channel.vue'),
        meta: { title: '渠道活码', icon: 'PriceTag' },
      },
      {
        path: 'welcome',
        name: 'Welcome',
        component: () => import('@/views/welcome/Welcome.vue'),
        meta: { title: '欢迎语', icon: 'ChatLineRound' },
      },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// 路由守卫
router.beforeEach((to, _from, next) => {
  document.title = `${to.meta.title || ''} - SCRM V2 Open`

  const token = localStorage.getItem('scrm_token')
  if (to.meta.requiresAuth !== false && !token) {
    next('/login')
  } else {
    next()
  }
})

export default router
