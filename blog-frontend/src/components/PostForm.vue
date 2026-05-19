<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  editingPost: Object,
});

const emit = defineEmits(["save"]);

const title = ref("");
const content = ref("");

watch(
  () => props.editingPost,
  (newPost) => {
    if (newPost) {
      title.value = newPost.title;
      content.value = newPost.content;
    } else {
      title.value = "";
      content.value = "";
    }
  },
  { immediate: true }
);

const submit = () => {
  emit("save", {
    id: props.editingPost?.id,
    title: title.value,
    content: content.value,
  });

  title.value = "";
  content.value = "";
};
</script>

<template>
  <div>
    <h2 class="text-2xl font-semibold text-slate-800 mb-4">
      {{ editingPost ? "Edit Post" : "Create Post" }}
    </h2>

    <input
      v-model="title"
      placeholder="Enter title..."
      class="w-full mb-4 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
    />

    <textarea
      v-model="content"
      placeholder="Write content..."
      rows="5"
      class="w-full mb-4 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
    ></textarea>

    <button
      @click="submit"
      class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"
    >
      {{ editingPost ? "Update Post" : "Create Post" }}
    </button>
  </div>
</template>