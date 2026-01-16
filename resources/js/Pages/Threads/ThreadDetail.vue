<template>
  <div class="min-h-screen bg-gray-100 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <!-- Thread Header -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <!-- Back Button aligned right -->
        <div class="flex justify-between items-center">
          <h1 class="text-3xl font-bold text-gray-900 mb-4">
            {{ thread.title }}
          </h1>
          <button
            @click="goBack"
            class="flex items-center px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-all duration-200 shadow"
          >
            <svg
              class="h-5 w-5 mr-2"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 19l-7-7 7-7"
              />
            </svg>
            Back
          </button>
        </div>

        <div class="flex items-center space-x-4 mb-4">
          <img
            class="h-10 w-10 rounded-full"
            src="https://api.dicebear.com/6.x/avataaars/svg?seed=Felix"
            alt="Author avatar"
          />
          <div>
            <p class="text-sm font-medium text-gray-900">
              {{ thread.user?.name }}
            </p>
            <p class="text-sm text-gray-500">
              {{ moment(thread.created_at, "YYYYMMDD").fromNow() }}
            </p>
          </div>
        </div>

        <div>
          <span
            v-if="thread?.category"
            class="flex items-center text-gray-500 mb-2"
          >
            <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
            {{ thread.category?.name }}
          </span>
          <!-- Thread Tags -->
          <div
            v-if="thread.tags && thread.tags.length"
            class="flex flex-wrap gap-2 pt-1"
          >
            <span
              v-for="tag in thread.tags"
              :key="tag.id"
              class="inline-block px-3 py-1 rounded-full bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 text-white text-xs font-semibold shadow hover:scale-105 transition-transform duration-150 cursor-pointer"
            >
              #{{ tag.name }}
            </span>
          </div>
        </div>
      </div>

      <!-- Thread Content -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="prose max-w-none">
          <vue-markdown class="prose" :source="thread.body" />
          <div class="mt-4 flex items-center space-x-4">
            <button
              class="flex items-center space-x-2 text-gray-500 hover:text-blue-500"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"
                ></path>
              </svg>
              <span>42 Likes</span>
            </button>
            <button
              class="flex items-center space-x-2 text-gray-500 hover:text-blue-500"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"
                ></path>
              </svg>
              <span>24 Replies</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Reply Form -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Leave a comment</h3>
        <div class="mb-4">
          <v-md-editor v-model="newComment" height="400px"></v-md-editor>
        </div>
        <div class="flex justify-end">
          <button
            @click="addComment"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
          >
            Comment
          </button>
        </div>
      </div>

      <!-- Comments Section -->
      <div
        class="bg-white rounded-lg shadow-md p-6 mt-6 thread-page overflow-auto"
        v-if="comments.length"
      >
        <h3 class="text-lg font-medium text-gray-900 mb-4">Comments</h3>
        <div
          v-for="comment in comments"
          :id="'comment-' + comment.id"
          :key="comment.id"
          class="mb-4 border-b p-3 pb-4 last:border-b-0"
        >
          <div class="flex items-center justify-between mb-2">
            <div class="flex items-center space-x-3">
              <img
                class="h-8 w-8 rounded-full"
                src="https://api.dicebear.com/6.x/avataaars/svg?seed=User"
                alt="User avatar"
              />
              <span class="font-semibold text-gray-800">{{
                comment.user.name
              }}</span>
              <span class="text-sm text-gray-500">{{
                moment(comment.created_at).fromNow()
              }}</span>
            </div>
            <!-- Edit/Delete buttons - only show for comment owner -->
            <div
              v-if="comment.user.id === $page.props.auth.user?.id"
              class="flex space-x-2"
            >
              <button
                @click="startEdit(comment)"
                class="text-blue-600 hover:text-blue-800 text-sm font-medium"
              >
                Edit
              </button>
              <button
                @click="deleteComment(comment.id)"
                class="text-red-600 hover:text-red-800 text-sm font-medium"
              >
                Delete
              </button>
            </div>
          </div>

          <!-- Comment content - show textarea when editing -->
          <div v-if="editingComment && editingComment.id === comment.id">
            <textarea
              v-model="editingComment.body"
              rows="3"
              class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 mb-2"
              placeholder="Edit your comment..."
            ></textarea>
            <div class="flex space-x-2">
              <button
                @click="saveEdit"
                class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700"
              >
                Save
              </button>
              <button
                @click="cancelEdit"
                class="inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Cancel
              </button>
            </div>
          </div>
          <!-- Regular comment display -->
          <div v-else>
            <vue-markdown class="prose" :source="comment.body" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { router, usePoll } from "@inertiajs/vue3";
import moment from "moment";
import VueMarkdown from "vue-markdown-render";
import { onMounted } from "vue";

// Props
const props = defineProps({
  thread: Object,
  comments: Array,
});

usePoll(5000, {
  only: ["comments"],
});

// State
const newComment = ref("");
const editingComment = ref(null);

// Methods
const addComment = () => {
  if (newComment.value.trim()) {
    router.post(
      "/comments",
      {
        body: newComment.value.trim(),
        thread_id: props.thread.id,
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          newComment.value = "";
        },
      }
    );
  }
};

const startEdit = (comment) => {
  editingComment.value = { ...comment };
};

const saveEdit = () => {
  if (editingComment.value && editingComment.value.body.trim()) {
    router.put(
      `/comments/${editingComment.value.id}`,
      {
        body: editingComment.value.body.trim(),
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          editingComment.value = null;
        },
      }
    );
  }
};

const cancelEdit = () => {
  editingComment.value = null;
};

const deleteComment = (commentId) => {
  router.delete(`/comments/${commentId}`, {
    preserveScroll: true,
  });
};

const goBack = () => {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    router.visit("/threads");
  }
};

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const commentId = params.get("comment");
    if (!commentId) return;

    const el = document.getElementById("comment-" + commentId);
    if (!el) return;

    // Handle sticky navbar (offset 80px)
    const rect = el.getBoundingClientRect();
    const offset = window.pageYOffset + rect.top - 80;

    window.scrollTo({ top: offset, behavior: "smooth" });

      // Optional: highlight comment for 2 seconds
      el.classList.add("bg-gray-100");
      setTimeout(() => el.classList.remove("bg-gray-100"), 3000);

});
</script>


<style scoped>
/* Add any custom styles here if needed */
</style>
