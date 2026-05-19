<script setup>
import { ref } from "vue";
import api from "../services/api";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";

const name = ref("");
const email = ref("");
const password = ref("");
const router = useRouter();
const toast = useToast();

const register = async () => {
  try {
    await api.post("/register", {
      name: name.value,
      email: email.value,
      password: password.value,
    });

    toast.success("Registered successfully 🎉");
    router.push("/login");
  } catch {
    toast.error("Registration failed");
  }
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow w-96">
      <h2 class="text-xl font-bold mb-4">Register</h2>

      <input v-model="name" placeholder="Name" class="input" />
      <input v-model="email" placeholder="Email" class="input mt-2" />
      <input type="password" v-model="password" placeholder="Password" class="input mt-2" />

      <button @click="register" class="btn mt-4 w-full">
        Register
      </button>
    </div>
  </div>
</template>