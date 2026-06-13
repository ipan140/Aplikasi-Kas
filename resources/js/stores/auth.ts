import { defineStore } from "pinia";
import { ref, computed } from "vue";
import api from "@/api/axios";

export const useAuthStore = defineStore("auth", () => {
    // State
    const user = ref<{ id: number; name: string; email: string } | null>(
        JSON.parse(localStorage.getItem("auth_user") ?? "null"),
    );
    const token = ref<string | null>(localStorage.getItem("auth_token"));

    // Gunakan computed agar otomatis mendeteksi keberadaan token
    const isLoggedIn = computed(() => !!token.value);

    // Actions
    const setUser = (
        userData: { id: number; name: string; email: string },
        authToken: string,
    ) => {
        user.value = userData;
        token.value = authToken;

        localStorage.setItem("auth_user", JSON.stringify(userData));
        localStorage.setItem("auth_token", authToken);
    };

    const logout = async () => {
        try {
            await api.post("/api/logout");
        } finally {
            // Cukup kosongkan token dan user, isLoggedIn akan otomatis jadi false
            user.value = null;
            token.value = null;

            localStorage.removeItem("auth_user");
            localStorage.removeItem("auth_token");
        }
    };

    return { user, token, isLoggedIn, setUser, logout };
});
