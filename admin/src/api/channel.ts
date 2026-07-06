import request from './request'

export interface ChannelCode {
  id: number
  name: string
  code: string
  type: number
  welcome_id: number
  scan_count: number
  customer_count: number
  status: number
  create_time: number
}

export const getChannelList = (params: { page?: number; page_size?: number; keyword?: string; status?: number }) =>
  request.get('/channel/list', { params })

export const getAllChannels = () => request.get('/channel/all')

export const createChannel = (data: Partial<ChannelCode>) => request.post('/channel/create', data)

export const updateChannel = (id: number, data: Partial<ChannelCode>) =>
  request.post(`/channel/update/${id}`, data)

export const deleteChannel = (id: number) => request.delete(`/channel/delete/${id}`)
