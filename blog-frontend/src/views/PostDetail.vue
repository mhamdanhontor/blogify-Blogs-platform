<script setup>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import api from "../services/api";

const route = useRoute();
const post = ref(null);

const fetchPost = async () => {
  const res = await api.get(`/posts/${route.params.id}`);
  post.value = res.data;
};

onMounted(fetchPost);
</script>

<template>
  <div class="min-h-screen bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow">

      <h1 class="text-3xl font-bold text-slate-800 mb-4">
        {{ post?.title }}
      </h1>

      <p class="text-slate-600 leading-relaxed">
        {{ post?.content }}
      </p>

    </div>
    <div class="mt-6 border-t pt-4 text-sm text-slate-500">
  <p>Written by: <span class="font-semibold">{{ post?.user?.name }}</span></p>
  <p>Email: {{ post?.user?.email }}</p>
</div>
  </div>
</template>