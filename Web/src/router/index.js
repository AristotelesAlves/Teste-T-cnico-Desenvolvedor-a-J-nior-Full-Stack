import { createRouter, createWebHistory } from 'vue-router'
import DepartementsView from '../views/DepartmentsView.vue'
import ItemsView from '../views/ItemsView.vue'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/items',
      name: 'Items',
      component: ItemsView,
    },
    {
      path: '/departments',
      name: 'departments',
      component: DepartementsView,
    },
  ],
})

export default router
