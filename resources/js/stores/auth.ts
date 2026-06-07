import { defineStore } from "pinia";
import { ref } from "vue";
import api from "@/api/axios";

export const useAuthStore = defineStore("auth", () => {
    const user = ref<{ id: number; name: string; email: string } | null>(
        JSON.parse(localStorage.getItem("auth_user") ?? "null"),
    );
    const isLoggedIn = ref(!!localStorage.getItem("auth_user"));

    const setUser = (userData: { id: number; name: string; email: string }) => {
        user.value = userData;
        isLoggedIn.value = true;
        localStorage.setItem("auth_user", JSON.stringify(userData));
    };

    const logout = async () => {
        try {
            await api.post("/api/logout");
        } finally {
            user.value = null;
            isLoggedIn.value = false;
            localStorage.removeItem("auth_user");
        }
    };

    return { user, isLoggedIn, setUser, logout };
});
