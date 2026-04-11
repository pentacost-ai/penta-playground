import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  { path: '/', name: 'Home', component: () => import('@/views/Home.vue'), meta: { title: 'Home' } },
  { path: '/about', name: 'About', component: () => import('@/views/About.vue'), meta: { title: 'About' } },
  { path: '/services', name: 'Services', component: () => import('@/views/Services.vue'), meta: { title: 'Services' } },
  { path: '/resources', name: 'Resources', component: () => import('@/views/Resources.vue'), meta: { title: 'Resources' } },
  { path: '/blog', name: 'Blog', component: () => import('@/views/Blog.vue'), meta: { title: 'Blog' } },
  { path: '/contact', name: 'Contact', component: () => import('@/views/Contact.vue'), meta: { title: 'Contact' } },
]

const router = createRouter({
  history: createWebHistory('/'),
  routes,
})

router.afterEach((to) => {
  document.title = to.meta.title ? `${to.meta.title} – Pentecost AI` : 'Pentecost AI'
})

export default router
