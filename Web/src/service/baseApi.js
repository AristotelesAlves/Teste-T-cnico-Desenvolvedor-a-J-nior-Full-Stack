import axios from 'axios'

const baseUrl = 'http://localhost:8080/api'

export const BaseApi = {
  async get(endpoint) {
    try {
      const response = await axios.get(`${baseUrl}/${endpoint}`) 
      return response.data
    } catch (error) {
      console.error('Erro ao fazer GET:', error)
      throw error
    }
  },

  async post(endpoint, data) {
    try {
      const response = await axios.post(`${baseUrl}/${endpoint}`, data, { 
        headers: {
          'Content-Type': 'application/json',
        },
      })
      return response.data
    } catch (error) {
      console.error('Erro ao fazer POST:', error)
      throw error
    }
  },

  async delete(endpoint) {
    try {
      const response = await axios.delete(`${baseUrl}/${endpoint}`)
      return response.data
    } catch (error) {
      console.error('Erro ao fazer DELETE:', error)
      throw error
    }
  },

  async update(endpoint, data) {
    try {
      const response = await axios.put(`${baseUrl}/${endpoint}`, data, { 
        headers: {
          'Content-Type': 'application/json',
        },
      })
      return response.data
    } catch (error) {
      console.error('Erro ao fazer PUT:', error)
      throw error
    }
  },

  async patch(endpoint, data) {
    try {
      const response = await axios.patch(`${baseUrl}/${endpoint}`, data) 
      return response.data
    } catch (error) {
      console.error('PATCH error:', error)
      throw error
    }
  },
}
