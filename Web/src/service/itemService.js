import { BaseApi } from './baseApi'; 

export const ItemService = {
  async getAll(filters = {page: 1}) {
    try {
      const filterParams = {
        name: 'name',
        status: 'status',
        orderBy: 'orderBy',
        page: 'page',
        department_id: 'department_id',
      };

      const query = Object.keys(filters)
        .map(key => {
          if (filterParams[key]) {
            return `${filterParams[key]}=${filters[key]}`;
          }
          return null;
        })
        .filter(Boolean)
        .join('&');

      const items = await BaseApi.get(`items?${query}`);
      return items;
    } catch (error) {
      console.error('Erro ao buscar items:', error);
      throw error;
    }
  },

  async getById(id) {
    try {
      const item = await BaseApi.get(`items/${id}`);
      return item;
    } catch (error) {
      console.error(`Erro ao buscar o item com ID ${id}:`, error);
      throw error;
    }
  },

  async create(data) {
    try {
      const newItem = await BaseApi.post('items', data);
      return newItem;
    } catch (error) {
      console.error('Erro ao criar item:', error);
      throw error;
    }
  },

  async update(id, data) {
    try {
      const updatedItem = await BaseApi.update(`items/${id}`, data);
      return updatedItem;
    } catch (error) {
      console.error(`Erro ao atualizar o item com ID ${id}:`, error);
      throw error;
    }
  },

  async delete(id) {
    try {
      const response = await BaseApi.delete(`items/${id}`);
      return response;
    } catch (error) {
      console.error(`Erro ao excluir o item com ID ${id}:`, error);
      throw error;
    }
  }
};
