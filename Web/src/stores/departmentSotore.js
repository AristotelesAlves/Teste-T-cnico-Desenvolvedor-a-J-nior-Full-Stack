import { defineStore } from 'pinia'
import { DepartmentService } from '@/service/departmentService'

export const useDepartmentStore = defineStore('department', {
  state: () => ({
    departments: [],
    loading: false,
    currentDepartment: null,
  }),

  actions: {
    async fetchDepartments(filters = {}) {
      this.loading = true
      try {
        const response = await DepartmentService.getAll(filters)
        this.departments = response.data.data || []
      } catch (error) {
        console.error('Erro ao buscar departamentos:', error)
      } finally {
        this.loading = false
      }
    },

    async fetchDepartmentById(id) {
      try {
        const response = await DepartmentService.getById(id)
        this.currentDepartment = response.data
      } catch (error) {
        console.error('Erro ao buscar departamento:', error)
      }
    },

    async createDepartment(data) {
      try {
        const response = await DepartmentService.create(data)
        this.departments.push(response.data)
        return response.data
      } catch (error) {
        throw error
      }
    },

    async updateDepartment(id, data) {
      try {
        const response = await DepartmentService.update(id, data)
        const index = this.departments.findIndex(dep => dep.id === id)
        if (index !== -1) this.departments[index] = response.data
        return response.data
      } catch (error) {
        throw error
      }
    },

    async deleteDepartment(id) {
      try {
        await DepartmentService.delete(id)
        this.departments = this.departments.filter(dep => dep.id !== id)
      } catch (error) {
        throw error
      }
    },

    async updateDepartmentStatus(id, status) {
      try {
        const response = await DepartmentService.updateStatus(id, status)
        const index = this.departments.findIndex(dep => dep.id === id)
        if (index !== -1) this.departments[index].status = response.data.status
        return response.data
      } catch (error) {
        throw error
      }
    }
  }
})
