<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

const posts = ref([]);

const fetchPosts = async () => {
  const res = await api.get("/posts");
  posts.value = res.data;
};

onMounted(fetchPosts);
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-slate-200 to-slate-100 p-8"">
    <div class="max-w-5xl mx-auto">

      <!-- HEADER -->
      <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-slate-800">
          Explore Blogs
        </h1>
        <p class="text-slate-500 mt-2">
          Discover ideas, stories, and insights
        </p>
      </div>

      <!-- CREATE BUTTON -->
      <div class="text-center mb-8">
        <router-link
          to="/create"
          class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow hover:bg-indigo-700 transition"
        >
          + Create Post
        </router-link>
      </div>

      <!-- POSTS GRID -->
      <div class="grid md:grid-cols-2 gap-6">
        <div
  v-for="post in posts"
  :key="post.id"
  @click="$router.push(`/post/${post.id}`)"
  class="bg-white p-6 rounded-xl shadow hover:shadow-md transition cursor-pointer"
>
          <h2 class="text-xl font-semibold text-slate-800">
            {{ post.title }}
          </h2>

          <p class="text-slate-500 mt-2 line-clamp-3">
            {{ post.content }}
          </p>

          <div class="mt-4 text-indigo-600 text-sm font-medium">
            Read more →
          </div>
        </div>
      </div>

    </div>
  </div>
</template>