<script setup>
import { ref } from "vue";

const user = ref(JSON.parse(localStorage.getItem("user")));

const logout = () => {
  localStorage.removeItem("user_token");
  localStorage.removeItem("user");
  location.reload();
};
</script>

<template>
  <nav class="flex justify-between p-4 bg-white shadow">
    <h1 class="font-bold text-indigo-600">Blogify</h1>

    <div class="flex gap-4 items-center">
      <router-link to="/">Home</router-link>

      <router-link to="/create">Create</router-link>

      <template v-if="user">
        <span class="text-sm text-slate-500">
          {{ user.name }}
        </span>

        <button @click="logout" class="text-red-500">
          Logout
        </button>
      </template>

      <template v-else>
        <router-link to="/login">Login</router-link>
        <router-link to="/register">Register</router-link>
      </template>
    </div>
  </nav>
</template>