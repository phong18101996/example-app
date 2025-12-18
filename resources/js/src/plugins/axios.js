import axios from 'axios'

const api = axios.create({
  baseURL: '/',
  withCredentials: true, 
})

api.interceptors.response.use(
  response => response,
  error => {
    const status = error.response?.status

    if (status === 401 || status === 419) {
      if (window.location.pathname !== '/login') {
        window.location.href = '/login'
      }
    }

    return Promise.reject(error)
  }
)

export default api
