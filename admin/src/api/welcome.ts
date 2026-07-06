import request from './request'

export interface Welcome {
  id: number
  name: string
  content: string
  trigger_type: number
  match_rule: string
  priority: number
  status: number
  send_count: number
  create_time: number
}

export const getAllWelcomes = () => request.get('/welcome/all')

export const createWelcome = (data: Partial<Welcome>) => request.post('/welcome/create', data)

export const updateWelcome = (id: number, data: Partial<Welcome>) =>
  request.post(`/welcome/update/${id}`, data)

export const deleteWelcome = (id: number) => request.delete(`/welcome/delete/${id}`)
