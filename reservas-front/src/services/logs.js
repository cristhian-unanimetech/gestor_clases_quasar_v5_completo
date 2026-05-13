import api from './api'

export const getAll = (params = {}) => api.get('/logs', { params })
export const getOne = (id) => api.get(`/logs/${id}`)