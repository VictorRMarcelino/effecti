import ClienteView from '@/views/ClienteView.vue'
import ServicoView from '@/views/ServicoView.vue'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/clientes',
      name: 'clientes',
      component: ClienteView,
    },
    {
      path: '/servicos',
      name: 'servicos',
      component: ServicoView,
    },
  ],
})

export default router
