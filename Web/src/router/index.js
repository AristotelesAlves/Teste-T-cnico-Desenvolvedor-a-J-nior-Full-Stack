import { createRouter, createWebHistory } from 'vue-router'
import DepartementsView from '../views/DepartementsView.vue'
import ItemsView from '../views/ItemsView.vue'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Itens',
      component: ItemsView,
    },
    {
      path: '/departments',
      name: 'Departamentos',
      component: DepartementsView,
    },
  ],
})

export default router
