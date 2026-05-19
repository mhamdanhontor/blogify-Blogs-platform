<script setup>
import { ref, onMounted } from "vue";
import api from "../services/api";

import PostForm from "../components/PostForm.vue";
import PostList from "../components/PostList.vue";
import { useToast } from "vue-toastification";
const posts = ref([]);
const editingPost = ref(null);
const toast = useToast();
const fetchPosts = async () => {
  const res = await api.get("/posts");
  posts.value = res.data;
};

const savePost = async (post) => {
  if (post.id) {
    await api.put(`/posts/${post.id}`, post);
  } else {
    await api.post("/posts", post);
  }

  editingPost.value = null;
  fetchPosts();
};

const deletePost = async (id) => {
  const confirmDelete = confirm("Are you sure you want to delete this post?");

  if (!confirmDelete) return;

  await api.delete(`/posts/${id}`);

  toast.success("Post deleted 🗑️");

  fetchPosts();
};

const editPost = (post) => {
  editingPost.value = post;
};

onMounted(fetchPosts);
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-slate-200 to-slate-100 p-8"">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white p-6 rounded shadow">
        <PostForm :editingPost="editingPost" @save="savePost" />
      </div>

      <div class="bg-white p-6 rounded shadow">
        <PostList
          :posts="posts"
          @edit="editPost"
          @delete="deletePost"
        />
      </div>
    </div>
  </div>
</template>