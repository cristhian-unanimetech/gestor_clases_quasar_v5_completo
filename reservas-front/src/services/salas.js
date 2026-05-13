import api from './api'

export const getAll = (params = {}) => api.get('/entidades', { params: { tipo: 'sala', ...params } })
export const getOne = (id) => api.get(`/entidades/${id}`)
export const create = (payload) => api.post('/entidades', { tipo: 'sala', ...payload })
export const update = (id, payload) => api.put(`/entidades/${id}`, payload)
export const remove = (id) => api.delete(`/entidades/${id}`)