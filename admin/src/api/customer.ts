import request from './request'

export interface Customer {
  id: number
  name: string
  phone: string
  wechat: string
  gender: number
  gender_text?: string
  avatar: string
  source: string
  source_name?: string
  tag: string
  tag_names?: { id: number; name: string; color: string }[]
  remark: string
  status: number
  create_time: number
  update_time: number
}

export interface CustomerListParams {
  page?: number
  page_size?: number
  keyword?: string
  tag?: number
  source?: string
  start_time?: number
  end_time?: number
}

export const getCustomerList = (params: CustomerListParams) => {
  return request.get('/customer/list', { params })
}

export const getCustomerDetail = (id: number) => {
  return request.get(`/customer/detail/${id}`)
}

export const createCustomer = (data: Partial<Customer>) => {
  return request.post('/customer/create', data)
}

export const updateCustomer = (id: number, data: Partial<Customer>) => {
  return request.post(`/customer/update/${id}`, data)
}

export const deleteCustomer = (id: number) => {
  return request.delete(`/customer/delete/${id}`)
}
