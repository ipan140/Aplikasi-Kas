import axios, { type AxiosInstance } from "axios";

const api = axios.create({
    baseURL: "http://127.0.0.1:8000", // ← ganti localhost → 127.0.0.1
    withCredentials: true,
    withXSRFToken: true,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

export default api;
