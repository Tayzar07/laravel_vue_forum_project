<template>

  <!-- Main Container -->
  <div class="bg-white rounded-lg shadow">
    <div class="p-5 border-b flex justify-between items-center">
      <h2 class="text-lg font-semibold">Threads' List</h2>
      <div class="flex items-center space-x-2">
        <select
          v-model="filter"
          class="px-6.5 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
          <option value="latest">Latest</option>
          <option value="popular">Most Popular</option>
          <option v-if="$page.props.auth.user" value="followed">
            Followed Threads
          </option>
        </select>
      </div>
    </div>
    <div class="divide-y">
      <div
        v-for="thread in threads.data"
        :key="thread.id"
        class="p-4 hover:bg-gray-50"
      >
        <div class="space-y-3">
          <!-- Thread Title -->
          <div class="flex items-center justify-between">
            <Link prefetch="click" :href="route('threads.show', thread.slug)">
              <h3
                class="text-lg font-medium text-indigo-600 hover:text-indigo-700 cursor-pointer"
              >
                {{ thread.title }}
              </h3>
            </Link>
            <div
              v-if="$page.props.auth.user && thread.canAuthorize"
              class="flex items-center space-x-2"
            >
              <!-- Edit button -->
              <Link
                :href="route('thread.edit', thread.slug)"
                class="text-gray-500 hover:text-indigo-600 p-1"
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
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </Link>
              <button
                class="text-gray-500 hover:text-red-600 p-1"
                @click="openDeleteModal(thread)"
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
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>
          </div>

          <!-- Created At Timestamp -->
          <div class="text-sm text-gray-500">
            {{ moment(thread.created_at).fromNow() }}
          </div>

          <!-- Thread Content -->
          <vue-markdown class="prose" :source="thread.body" />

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

          <!-- Thread Metadata -->
          <div class="flex items-center justify-between pt-2">
            <div class="flex items-center space-x-4 text-sm">
              <Link
                :href="route('profile.show', thread.user.id)"
                class="flex items-center"
              >
                <img
                  class="h-6 w-6 rounded-full mr-2"
                  src="https://e7.pngegg.com/pngimages/799/987/png-clipart-computer-icons-avatar-icon-design-avatar-heroes-computer-wallpaper-thumbnail.png"
                  alt="Author avatar"
                />
                <span class="text-gray-700">{{ thread.user.name }}</span>
              </Link>
              <span
                v-if="thread?.category"
                class="flex items-center text-gray-500"
              >
                <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                {{ thread.category?.name }}
              </span>
            </div>

            <div class="flex items-center space-x-4 text-sm text-gray-500">
              <span class="flex items-center">
                <svg
                  class="w-4 h-4 mr-1"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
                  ></path>
                </svg>
                23 replies
              </span>
              <span class="flex items-center">
                <svg
                  class="w-4 h-4 mr-1"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  ></path>
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  ></path>
                </svg>
                102 views
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <WhenVisible
      :params="{
        only: ['threads'],
        data: {
          page: threads.current_page + 1,
          filter: filter,
        },
      }"
      :always="this.threads.current_page < this.threads.last_page"
    >
      <template #fallback>
        <div class="text-lg text-gray-400 text-center my-10">loading...</div>
      </template>
    </WhenVisible>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40"
    >
      <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-red-600 mb-2">Delete Thread</h3>
        <p class="text-gray-700 mb-4">
          Are you sure you want to delete
          <span class="font-bold">{{ selectedThread?.title }}</span
          >? This action cannot be undone.
        </p>
        <div class="flex justify-end gap-2">
          <button
            class="px-4 py-2 rounded bg-gray-100 text-gray-700 hover:bg-gray-200"
            @click="showDeleteModal = false"
          >
            Cancel
          </button>
          <button
            class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700"
            @click="confirmDelete"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Link, WhenVisible } from "@inertiajs/vue3";
import moment from "moment";
import VueMarkdown from "vue-markdown-render";

export default {
  name: "Home",
  components: { Link, WhenVisible, VueMarkdown },
  props: { threads: Object, currentFilter: String },
  data() {
    return {
      showDeleteModal: false,
      selectedThread: null,
      filter: this.currentFilter || "latest",
    };
  },
  methods: {
    moment,
    openDeleteModal(thread) {
      this.selectedThread = thread;
      this.showDeleteModal = true;
    },
    confirmDelete() {
      // Replace with your delete logic, e.g. Inertia.post or axios
      this.$inertia.delete(route("thread.destroy", this.selectedThread.id), {
        onFinish: () => {
          this.showDeleteModal = false;
          this.selectedThread = null;
        },
      });
    }
  },
  mounted() {
    if (this.threads.current_page !== 1) {
      this.$inertia.visit(route("home"), {
        data: { page: 1, filter: this.currentFilter },
        replace: true,
        only: ["threads"],
      });
    }
  },
  watch: {
    filter() {
      this.$inertia.get("/?filter=" + this.filter);
    },
  },
};
</script>


<style lang="scss" scoped></style>
