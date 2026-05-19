<script setup>
import { ref } from "vue";
import api from "../services/api";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";

const title = ref("");
const content = ref("");
const loading = ref(false);

const router = useRouter();
const toast = useToast();


import { onMounted } from "vue";

onMounted(() => {
  const token = localStorage.getItem("user_token");

  if (!token) {
    alert("Please login first");
    router.push("/login");
  }
});

const submitPost = async () => {
  loading.value = true;

  await api.post("/posts", {
    title: title.value,
    content: content.value,
  });

  loading.value = false;

  toast.success("Post created 🚀");
  router.push("/");
};
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-slate-200 to-slate-100 p-8">
    <div class="w-full max-w-xl p-6 border rounded-lg">
      <h1 class="text-2xl font-bold mb-4">Create Post</h1>

      <input
        v-model="title"
        placeholder="Title"
        class="w-full mb-4 p-2 border rounded"
      />

      <textarea
        v-model="content"
        placeholder="Content"
        class="w-full mb-4 p-2 border rounded"
      ></textarea>

<button
  @click="submitPost"
  :disabled="loading"
  class="w-full bg-green-600 text-white py-2 rounded disabled:opacity-50"
>
  {{ loading ? "Submitting..." : "Submit Post" }}
</button>
    </div>
  </div>
</template>