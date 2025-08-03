import { BaseApi } from './baseApi'; 

export const DepartmentService = {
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

      const departments = await BaseApi.get(`/items?${query}`);
      return departments;
    } catch (error) {
      console.error('Erro ao buscar departamentos:', error);
      throw error;
    }
  },

  async getById(id) {
    try {
      const department = await BaseApi.get(`/items/${id}`);
      return department;
    } catch (error) {
      console.error(`Erro ao buscar o departamento com ID ${id}:`, error);
      throw error;
    }
  },

  async create(data) {
    try {
      const newDepartment = await BaseApi.post('departments', data);
      return newDepartment;
    } catch (error) {
      console.error('Erro ao criar departamento:', error);
      throw error;
    }
  },

  async update(id, data) {
    try {
      const updatedDepartment = await BaseApi.update(`/items/${id}`, data);
      return updatedDepartment;
    } catch (error) {
      console.error(`Erro ao atualizar o departamento com ID ${id}:`, error);
      throw error;
    }
  },

  async delete(id) {
    try {
      const response = await BaseApi.delete(`/items/${id}`);
      return response;
    } catch (error) {
      console.error(`Erro ao excluir o departamento com ID ${id}:`, error);
      throw error;
    }
  }
};
