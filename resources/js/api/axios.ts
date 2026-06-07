import axios from "axios";

const api = axios.create({
    baseURL: "http://127.0.0.1:8000",
    withCredentials: false, // token-based, tidak pakai cookie
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

// Otomatis sisipkan token di setiap request
api.interceptors.request.use((config) => {
    const token = localStorage.getItem("auth_token");
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// Auto redirect jika token expired atau unauthorized
api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem("auth_token");
            localStorage.removeItem("auth_user");
            window.location.href = "/";
        }
        return Promise.reject(error);
    },
);

export default api;
