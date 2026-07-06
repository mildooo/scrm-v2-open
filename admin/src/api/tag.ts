import request from './request'

export interface Tag {
  id: number
  name: string
  color: string
  sort: number
  create_time: number
}

export const getAllTags = () => request.get('/tag/all')

export const createTag = (data: Partial<Tag>) => request.post('/tag/create', data)

export const updateTag = (id: number, data: Partial<Tag>) =>
  request.post(`/tag/update/${id}`, data)

export const deleteTag = (id: number) => request.delete(`/tag/delete/${id}`)
