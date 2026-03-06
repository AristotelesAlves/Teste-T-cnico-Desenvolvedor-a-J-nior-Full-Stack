import { defineStore } from 'pinia'
import { DepartmentService } from '@/service/departmentService'
import { useItemStore } from '@/stores/itemSotore'

export const useDepartmentStore = defineStore('department', {
  state: () => ({
    departments: new Map(),
    departmentIdsByPage: new Map(),
    loadedPages: new Set(),
    searchResults: [],
    loading: false,
    error: null,
    currentDepartment: null,
    currentPage: 1,
    totalPages: 1,
    totalItems: 0,
    // Cache para totalPages e totalItems
    cachedTotalPages: 1,
    cachedTotalItems: 0,
  }),

  getters: {
    getDepartmentsByPage: (state) => (page) => {
      const ids = state.departmentIdsByPage.get(page) || []
      return ids.map(id => state.departments.get(id)).filter(Boolean)
    },
    allDepartments: (state) => {
      return Array.from(state.departments.values())
    },
    getCurrentDepartments: (state) => {
      if (state.searchResults.length > 0) {
        return state.searchResults
      }
      const ids = state.departmentIdsByPage.get(state.currentPage) || []
      return ids.map(id => state.departments.get(id)).filter(Boolean)
    },
  },

  actions: {
    async fetchDepartments(filters = {}) {
      this.loading = true
      this.error = null
      const { page = 1, name, status } = filters
      const hasFilters = !!name || !!status

      if (hasFilters) {
        try {
          console.log('fetching departments with filters')
          const response = await DepartmentService.getAll(filters)
          this.searchResults = response.data
          this.currentPage = response.current_page
          this.totalPages = response.last_page
          this.totalItems = response.total
        } catch (error) {
          this.error = 'Erro ao buscar departamentos filtrados.'
          console.error(error)
          this.searchResults = []
        } finally {
          this.loading = false
        }
        return
      }

      this.searchResults = []

      if (this.loadedPages.has(page)) {
        console.log('Using cache for page:', page)
        this.currentPage = page
        this.totalPages = this.cachedTotalPages
        this.totalItems = this.cachedTotalItems
        this.loading = false
        return
      }

      // Fazer a requisição para carregar a página
      try {
        console.log('fetching departments for page:', page)
        const response = await DepartmentService.getAll({ page })
        const departmentsFromApi = response.data
        const departmentIds = []

        departmentsFromApi.forEach(dep => {
          this.departments.set(dep.id, dep)
          departmentIds.push(dep.id)
        })

        this.departmentIdsByPage.set(page, departmentIds)
        this.loadedPages.add(page)

        this.currentPage = response.current_page
        this.totalPages = response.last_page
        this.totalItems = response.total
        
        // Atualizar cache
        this.cachedTotalPages = response.last_page
        this.cachedTotalItems = response.total
        
        console.log('Cached totalPages:', this.cachedTotalPages, 'totalItems:', this.cachedTotalItems)
      } catch (error) {
        this.error = 'Erro ao buscar departamentos.'
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    async fetchDepartmentById(id) {
      if (this.departments.has(id)) {
        this.currentDepartment = this.departments.get(id)
        return
      }
      this.loading = true
      try {
        const response = await DepartmentService.getById(id)
        const department = response.data
        this.departments.set(department.id, department)
        this.currentDepartment = department
      } catch (error) {
        this.error = 'Erro ao buscar departamento.'
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    async createDepartment(data) {
      const response = await DepartmentService.create(data)
      const newDepartment = response
      
      const resultPina =  this.departments.set(newDepartment.id, newDepartment)
      console.log('Resposta',resultPina)
      if (this.loadedPages.has(this.totalPages)) {
        this.loadedPages.delete(this.totalPages)
      }
      this.totalItems++
    },

    async updateItem(id, data) {
      const response = await ItemService.update(id, data)

      const oldDepartment = this.departments.get(id) 
      if (oldDepartment) {
        this.departments.set(id, {
          ...oldItem,
          ...data 
        })
      }

      return updatedItem
    },

    async deleteDepartment(id) {
      await DepartmentService.delete(id)
      if (this.departments.has(id)) {
        this.departments.delete(id)
        this.totalItems--

        for (const [page, ids] of this.departmentIdsByPage.entries()) {
          const index = ids.indexOf(id)
          if (index > -1) {
            ids.splice(index, 1)
            this.departmentIdsByPage.set(page, ids)
            break
          }
        }
      }
    },

    async updateDepartmentStatus(id, status) {
      console.log('updateDepartmentStatus chamado:', { id, status })
    
      // Atualiza no backend
      await DepartmentService.updateStatus(id, status)
    
      // Atualiza o departamento no Map, criando um novo objeto para reatividade
      const departmentToUpdate = this.departments.get(id)
      if (departmentToUpdate) {
        const updatedDepartment = { ...departmentToUpdate, status }
        this.departments.set(id, updatedDepartment)
    
        // Força Vue detectar a mudança no Map (cria uma nova referência)
        this.departments = new Map(this.departments)
        console.log('Departamento atualizado no cache:', updatedDepartment)
      }
    
      // Atualiza o array searchResults, usando splice para reatividade
      const searchResultIndex = this.searchResults.findIndex(d => d.id === id)
      if (searchResultIndex !== -1) {
        const updatedDepartment = { ...this.searchResults[searchResultIndex], status }
        this.searchResults.splice(searchResultIndex, 1, updatedDepartment)
        console.log('Departamento atualizado nos searchResults:', updatedDepartment)
      }
    
      const itemStore = useItemStore()

      const items = computed(() =>
        itemStore.getItemsByDepartment(props.departmentId) // ou `id` do dept atual
      )

      for (const [itemId, item] of itemStore.items.entries()) {
        if (item.department_id === id) {
          const updatedItem = { ...item, department_status: status }
          itemStore.items.set(itemId, updatedItem)
        }
      }
      itemStore.items = new Map(itemStore.items)

// ⚠️ Forçar reatividade
itemStore.items = new Map(itemStore.items)
      console.log('Itens atualizados com novo status do departamento')
    },

    async toggleDepartmentStatus(id, newStatus) {
      await this.updateDepartmentStatus(id, newStatus)
    },

    // Limpar estado de busca
    clearSearchResults() {
      this.searchResults = []
      this.error = null
    },

    // Limpar cache quando necessário
    clearCache() {
      this.departments.clear()
      this.departmentIdsByPage.clear()
      this.loadedPages.clear()
      this.searchResults = []
    },
  },
})