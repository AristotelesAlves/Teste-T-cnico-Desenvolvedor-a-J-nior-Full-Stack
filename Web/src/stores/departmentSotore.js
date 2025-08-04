import { defineStore } from 'pinia'
import { DepartmentService } from '@/service/departmentService'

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
    // Novo getter para retornar os dados corretos baseado no contexto
    getCurrentDepartments: (state) => {
      // Se há resultados de busca, retorna eles
      if (state.searchResults.length > 0) {
        return state.searchResults
      }
      // Caso contrário, retorna os departamentos da página atual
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
      const newDepartment = response.Result
      this.departments.set(newDepartment.id, newDepartment)

      if (this.loadedPages.has(this.totalPages)) {
        this.loadedPages.delete(this.totalPages)
      }
      this.totalItems++
    },

    async updateDepartment(id, data) {
      const response = await DepartmentService.update(id, data)
      const updatedDepartment = response.data

      if (this.departments.has(id)) {
        this.departments.set(id, updatedDepartment)
      }
      return updatedDepartment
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
      
      await DepartmentService.updateStatus(id, status)
      
      // Atualizar no cache normal
      const departmentToUpdate = this.departments.get(id)
      if (departmentToUpdate) {
        departmentToUpdate.status = status
        this.departments.set(id, departmentToUpdate)
        console.log('Departamento atualizado no cache:', departmentToUpdate)
      }
      
      const searchResultIndex = this.searchResults.findIndex(d => d.id === id)
      if (searchResultIndex !== -1) {
        this.searchResults[searchResultIndex].status = status
        console.log('Departamento atualizado nos searchResults:', this.searchResults[searchResultIndex])
      }
      
      console.log('Status atualizado com sucesso')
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