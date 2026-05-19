<script setup>
const props = defineProps({
  posts: Array,
});

const emit = defineEmits(["edit", "delete"]);
</script>

<template>
  <div>
    <h2 class="text-2xl font-semibold text-slate-800 mb-4">
      All Posts
    </h2>

    <div v-if="posts.length === 0" class="text-slate-500 text-center">
      No posts available
    </div>

    <div
      v-for="post in posts"
      :key="post.id"
      class="mb-4 p-4 border rounded-xl hover:shadow-sm transition"
    >
      <h3 class="text-lg font-bold text-slate-800">
        {{ post.title }}
      </h3>

      <p class="text-slate-500 mt-1 mb-3">
        {{ post.content }}
      </p>

      <!-- BUTTON GROUP -->
      <div class="flex gap-3 mt-2">
        <button
          @click="$emit('edit', post)"
          class="px-4 py-1.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition"
        >
          Edit
        </button>

        <button
          @click="$emit('delete', post.id)"
          class="px-4 py-1.5 bg-rose-500 text-white rounded-lg hover:bg-rose-600 transition"
        >
          Delete
        </button>
      </div>
    </div>
  </div>
</template>