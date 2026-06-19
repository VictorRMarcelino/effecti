import ClienteView from '@/views/ClienteView.vue'
import ContratoItemView from '@/views/ContratoItemView.vue'
import ContratoView from '@/views/ContratoView.vue'
import ServicoView from '@/views/ServicoView.vue'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: ContratoView,
    },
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
    {
      path: '/contratos',
      name: 'contratos',
      component: ContratoView,
    },
    {
      path: '/contrato_itens:contrato_id',
      name: 'contrato_itens',
      component: ContratoItemView,
      props: true
    },
  ],
})

export default router
