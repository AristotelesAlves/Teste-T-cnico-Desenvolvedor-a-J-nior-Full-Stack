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
  },

  actions: {

  },
})