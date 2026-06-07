import { defineStore } from "pinia";
import { ref } from "vue";
import api from "@/api/axios";

export const useAuthStore = defineStore("auth", () => {
    const user = ref<{ id: number; name: string; email: string } | null>(
        JSON.parse(localStorage.getItem("auth_user") ?? "null"),
    );
    const token = ref<string | null>(localStorage.getItem("auth_token"));
    const isLoggedIn = ref(!!token.value);

    const setUser = (
        userData: { id: number; name: string; email: string },
        authToken: string,
    ) => {
        user.value = userData;
        token.value = authToken;
        isLoggedIn.value = true;
        localStorage.setItem("auth_user", JSON.stringify(userData));
        localStorage.setItem("auth_token", authToken);
    };

    const logout = async () => {
        try {
            await api.post("/api/logout");
        } finally {
            user.value = null;
            token.value = null;
            isLoggedIn.value = false;
            localStorage.removeItem("auth_user");
            localStorage.removeItem("auth_token");
        }
    };

    return { user, token, isLoggedIn, setUser, logout };
});
