import api from './api'

export const getAll = (params = {}) => api.get('/registros', { params })
export const getOne = (id) => api.get(`/registros/${id}`)
export const create = (payload) => api.post('/registros', payload)
export const update = (id, payload) => api.put(`/registros/${id}`, payload)
export const remove = (id) => api.delete(`/registros/${id}`)

export const enrollStudent = (claseId, alumnoId) =>
  api.post(`/registros/${claseId}/inscripciones`, { id_alumno: alumnoId })

export const unenrollStudent = (claseId, alumnoId) =>
  api.delete(`/registros/${claseId}/inscripciones`, { data: { id_alumno: alumnoId } })