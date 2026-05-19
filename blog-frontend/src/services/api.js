import axios from "axios";
const token = localStorage.getItem("user_token") || localStorage.getItem("admin_token");
const api = axios.create({
  baseURL: "http://127.0.0.1:8000/api",
});

api.interceptors.request.use((config) => {
    const token =
    localStorage.getItem("user_token") ||
    localStorage.getItem("admin_token");

  if (token) {
    config.headers.Authorization = token;
  }

  return config;
});

export default api;