<template>
  <div class="bg-gray-50 py-6 lg:mx-0 md:mx-20 mx-5">
    <div class="max-w-5xl mx-auto">
      <!-- Profile Header -->
      <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Cover Photo -->
        <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 relative">
          <!-- Back Button -->
          <button
            @click="goBack"
            class="absolute top-6 right-6 flex items-center px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-all duration-200 shadow"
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

        <!-- Profile Info -->
        <div class="relative px-6 pb-6">
          <!-- Profile Picture -->
          <div class="flex justify-center -mt-16 mb-4">
            <div class="relative">
              <img
                src="
                  https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face
                "
                alt=""
                class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover"
              />
              <div
                class="absolute bottom-2 right-2 w-8 h-8 bg-green-500 rounded-full border-2 border-white"
              ></div>
            </div>
          </div>

          <!-- User Details -->
          <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
              {{ user.name }}
            </h1>
            <p class="text-gray-600 mb-2">@{{ user.name.toLowerCase() }}</p>
            <p class="text-gray-700 max-w-2xl mx-auto">
              Full-stack developer passionate about creating amazing user
              experiences. Love working with Vue.js, Laravel, and modern web
              technologies.
            </p>

            <!-- Location and Join Date -->
            <div
              class="flex justify-center items-center space-x-4 mt-4 text-sm text-gray-500"
            >
              <div class="flex items-center">
                <svg
                  class="w-4 h-4 mr-1"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
                San Francisco, CA
              </div>
              <div class="flex items-center">
                <svg
                  class="w-4 h-4 mr-1"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
                Joined January 15, 2023
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="flex justify-center space-x-8 mb-6">
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">42</div>
              <div class="text-sm text-gray-500">Threads</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">128</div>
              <div class="text-sm text-gray-500">Comments</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">1.2K</div>
              <div class="text-sm text-gray-500">Followers</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">89</div>
              <div class="text-sm text-gray-500">Following</div>
            </div>
          </div>
          <!-- Action Buttons -->
          <div class="flex justify-center space-x-4">
            <Form method="post" :action="route('follow.toggle',user.id)">
              <button
                type="submit"
                :class="[
                  'px-8 py-3 rounded-full font-semibold text-sm transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2',
                  isFollow
                    ? 'bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-500'
                    : 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
                ]"
              >
                <span v-if="isFollow">Following</span>
                <span v-else>Follow</span>
              </button>
            </Form>

            <button
              class="px-6 py-3 border border-gray-300 rounded-full font-semibold text-sm text-gray-700 hover:bg-gray-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              <svg
                class="w-4 h-4 inline mr-2"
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
              Message
            </button>

            <button
              class="p-3 border border-gray-300 rounded-full hover:bg-gray-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              <svg
                class="w-5 h-5 text-gray-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
                ></path>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Content Tabs -->
      <div class="mt-8">
        <div class="bg-white rounded-2xl shadow-lg">
          <!-- Tab Navigation -->
          <div class="border-b border-gray-200">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
              <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="activeTab = tab.id"
                :class="[
                  'py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200',
                  activeTab === tab.id
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                ]"
              >
                {{ tab.name }}
                <span
                  v-if="tab.count"
                  class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs"
                >
                  {{ tab.count }}
                </span>
              </button>
            </nav>
          </div>

          <!-- Tab Content -->
          <div class="p-6">
            <!-- Threads Tab -->
            <div v-if="activeTab === 'threads'" class="space-y-4">
              <div
                v-for="thread in 3"
                :key="thread"
                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200"
              >
                <div class="flex items-start space-x-3">
                  <img
                    src="
                  https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face
                "
                    alt="Jhon Doe"
                    class="w-10 h-10 rounded-full"
                  />
                  <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                      <h3 class="font-semibold text-gray-900">
                        {{ user.name }}
                      </h3>
                      <span class="text-gray-500 text-sm"
                        >@{{ user.name.toLowerCase() }}</span
                      >
                      <span class="text-gray-500 text-sm">·</span>
                      <span class="text-gray-500 text-sm">
                        January 15, 2024
                      </span>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">
                      Getting Started with Vue 3 Composition API
                    </h4>
                    <p class="text-gray-700 mb-3">
                      A comprehensive guide to understanding and implementing
                      the Vue 3 Composition API in your projects...
                    </p>
                    <div
                      class="flex items-center space-x-4 text-sm text-gray-500"
                    >
                      <button
                        class="flex items-center space-x-1 hover:text-blue-600 transition-colors"
                      >
                        <svg
                          class="w-4 h-4"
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
                        <span>12</span>
                      </button>
                      <button
                        class="flex items-center space-x-1 hover:text-red-600 transition-colors"
                      >
                        <svg
                          class="w-4 h-4"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                          ></path>
                        </svg>
                        <span>45</span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- About Tab -->
            <div v-if="activeTab === 'about'" class="space-y-6">
              <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">About</h3>
                <p class="text-gray-700 leading-relaxed">
                  "I'm a passionate developer who loves creating amazing web
                  experiences. I enjoy working with modern technologies and
                  sharing knowledge with the community. When I'm not coding, you
                  can find me exploring new places or reading about the latest
                  tech trends."
                </p>
              </div>

              <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">
                  Skills & Interests
                </h3>
                <div class="flex flex-wrap gap-2">
                  <span
                    v-for="(skill, index) in [
                      'vueJs',
                      'reactJs',
                      'tailwindCss',
                      'bootstrap',
                      'nodeJs',
                    ]"
                    :key="index"
                    class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
                  >
                    {{ skill }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Followers Tab -->
            <div v-if="activeTab === 'followers'" class="space-y-4">
              <div
                v-for="follower in 3"
                :key="follower"
                class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
              >
                <img
                  src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face"
                  alt=""
                  class="w-12 h-12 rounded-full"
                />
                <div class="flex-1">
                  <h4 class="font-semibold text-gray-900">Mike Johnson</h4>
                  <p class="text-gray-600 text-sm">@mikej</p>
                </div>
                <button
                  class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700 transition-colors"
                >
                  Follow
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Form } from "@inertiajs/vue3";

export default {
  name: "ProfileDetail",
  layout: null,
  data() {
    return {
      activeTab: "threads",

      tabs: [
        { id: "threads", name: "Threads", count: 42 },
        { id: "about", name: "About", count: null },
        { id: "followers", name: "Followers", count: 1200 },
      ],
    };
  },

  components: { Form },

  props: {
    user: {
      type: Object,
    },
    isFollow: {
      type: Boolean,
    },
  },

  methods: {
    goBack() {
      if (window.history.length > 1) {
        window.history.back();
      } else {
        this.$inertia.visit("/threads");
      }
    },
  },
};
</script>

<style scoped>
/* Custom scrollbar for better UX */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
</style>
