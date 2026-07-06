import request from './request'

// 登录
export const login = (data: { username: string; password: string }) => {
  return request.post('/auth/login', data)
}

// 当前用户
export const getUserInfo = () => {
  return request.get('/auth/userinfo')
}

// 退出
export const logout = () => {
  return request.post('/auth/logout')
}

// 修改密码
export const changePassword = (data: { old_password: string; new_password: string }) => {
  return request.post('/auth/password', data)
}
