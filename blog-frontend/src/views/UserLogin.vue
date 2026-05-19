<script setup>
import { ref } from "vue";
import api from "../services/api";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";

const email = ref("");
const password = ref("");
const router = useRouter();
const toast = useToast();

const login = async () => {
  try {
    const res = await api.post("/login", {
      email: email.value,
      password: password.value,
    });

    localStorage.setItem("user_token", res.data.token);
    localStorage.setItem("user", JSON.stringify(res.data.user));

    toast.success("Login successful 🚀");

    router.push("/");
  } catch {
    toast.error("Login failed");
  }
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
    <div class="bg-white/80 backdrop-blur-md p-8 rounded-2xl shadow-lg w-96">
      <h2 class="text-2xl font-bold mb-6 text-slate-800 text-center">
        User Login
      </h2>

      <input
        v-model="email"
        placeholder="Email"
        class="w-full mb-4 p-2 border rounded-lg"
      />

      <input
        type="password"
        v-model="password"
        placeholder="Password"
        class="w-full mb-4 p-2 border rounded-lg"
      />

      <button
        @click="login"
        class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"
      >
        Login
      </button>
    </div>
  </div>
</template>