import axios from 'axios';

export const API = axios.create({ baseURL: '/api' });

function applyTokenFromStorage() {
  const t = localStorage.getItem('token');
  if (t) API.defaults.headers.common['Authorization'] = 'Bearer ' + t;
}
applyTokenFromStorage();

export function setToken(t) {
  localStorage.setItem('token', t);
  API.defaults.headers.common['Authorization'] = 'Bearer ' + t;
}

API.interceptors.request.use(cfg => {
  const t = localStorage.getItem('token');
  if (t) cfg.headers['Authorization'] = 'Bearer ' + t;
  return cfg;
});

API.interceptors.response.use(
  res => res,
  
  err => {
    if (err?.response?.status === 401) {
      localStorage.removeItem('token');
      localStorage.removeItem('email');
      window.location.replace('/login');
    }
    return Promise.reject(err);
  }
);

