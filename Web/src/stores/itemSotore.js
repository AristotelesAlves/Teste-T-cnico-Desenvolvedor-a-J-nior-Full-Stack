import { defineStore } from 'pinia'
import { ItemService } from '@/service/itemService'

export const useItemStore = defineStore('items', {
  state: () => ({
    items: new Map(),
    itemIdsByPage: new Map(),
    loadedPages: new Set(),
    searchResults: [],
    loading: false,
    error: null,
    currentItem: null,
    currentPage: 1,
    totalPages: 1,
    totalItems: 0,
    // Cache para totalPages e totalItems
    cachedTotalPages: 1,
    cachedTotalItems: 0,
  }),

  getters: {
    getItemsByPage: (state) => (page) => {
      const ids = state.itemIdsByPage.get(page) || []
      return ids.map(id => state.items.get(id)).filter(Boolean)
    },
    allItems: (state) => {
      return Array.from(state.items.values())
    },
    // Novo getter para retornar os dados corretos baseado no contexto
    getCurrentItems: (state) => {
      // Se há resultados de busca, retorna eles
      if (state.searchResults.length > 0) {
        return state.searchResults
      }
      // Caso contrário, retorna os items da página atual
      const ids = state.itemIdsByPage.get(state.currentPage) || []
      return ids.map(id => state.items.get(id)).filter(Boolean)
    },
    getItemsByDepartment: (state) => (departmentId) => {
      return Array.from(state.items.values()).filter(
        item => item.department_id === departmentId
      )
    }
  },

  actions: {
    async fetchItems(filters = {}) {
      this.loading = true
      this.error = null
      const { page = 1, name, status } = filters
      const hasFilters = !!name || !!status

      if (hasFilters) {
        try {
          console.log('fetching items with filters')
          const response = await ItemService.getAll(filters)
          this.searchResults = response.data
          this.currentPage = response.current_page
          this.totalPages = response.last_page
          this.totalItems = response.total
        } catch (error) {
          this.error = 'Erro ao buscar items filtrados.'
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
        console.log('fetching items for page:', page)
        const response = await ItemService.getAll({ page })
        const itemsFromApi = response.data
        const itemIds = []

        itemsFromApi.forEach(item => {
          this.items.set(item.id, item)
          itemIds.push(item.id)
        })

        this.itemIdsByPage.set(page, itemIds)
        this.loadedPages.add(page)

        this.currentPage = response.current_page
        this.totalPages = response.last_page
        this.totalItems = response.total
        
        // Atualizar cache
        this.cachedTotalPages = response.last_page
        this.cachedTotalItems = response.total
        
        console.log('Cached totalPages:', this.cachedTotalPages, 'totalItems:', this.cachedTotalItems)
      } catch (error) {
        this.error = 'Erro ao buscar items.'
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    async fetchItemById(id) {
      if (this.items.has(id)) {
        this.currentItem = this.items.get(id)
        return
      }
      this.loading = true
      try {
        const response = await ItemService.getById(id)
        const item = response.data
        this.items.set(item.id, item)
        this.currentItem = item
      } catch (error) {
        this.error = 'Erro ao buscar item.'
        console.error(error)
      } finally {
        this.loading = false
      }
    },

    async createItem(data) {
      const response = await ItemService.create(data)
      const newItem = response
      this.items.set(newItem.id, newItem)

      if (this.loadedPages.has(this.totalPages)) {
        this.loadedPages.delete(this.totalPages)
      }
      this.totalItems++
    },

    async updateItem(id, data) {
      const response = await ItemService.update(id, data)

      const oldItem = this.items.get(id) // Corrigido aqui
      if (oldItem) {
        this.items.set(id, {
          ...oldItem,
          ...data // Atualiza os campos do item com os dados novos
        })
      }

      return updatedItem
    },

    async deleteItem(id) {
      await ItemService.delete(id)
      if (this.items.has(id)) {
        this.items.delete(id)
        this.totalItems--

        for (const [page, ids] of this.itemIdsByPage.entries()) {
          const index = ids.indexOf(id)
          if (index > -1) {
            ids.splice(index, 1)
            this.itemIdsByPage.set(page, ids)
            break
          }
        }
      }
    },

    // Limpar estado de busca
    clearSearchResults() {
      this.searchResults = []
      this.error = null
    },

    // Limpar cache quando necessário
    clearCache() {
      this.items.clear()
      this.itemIdsByPage.clear()
      this.loadedPages.clear()
      this.searchResults = []
    },
  },
})