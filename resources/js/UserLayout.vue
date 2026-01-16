<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 md:px-12">
        <div class="flex justify-between h-20">
          <div class="flex items-center">
            <button
              class="md:hidden inline-flex items-center justify-center rounded-md p-2 hover:bg-gray-100 mr-2"
              @click="toggleMobile = !toggleMobile"
            >
              ☰
            </button>
            <Link :href="route('home')">
              <h1 class="text-xl font-bold text-indigo-600">VueForum</h1>
            </Link>

            <Link
              v-if="$page.props.auth.user && $page.props.auth.user.isAdmin"
              :href="route('dashboard')"
              class="bg-indigo-500 text-white ms-10 px-2 md:px-4 py-1 rounded-lg hover:bg-indigo-600 text-sm md:text-base"
            >
              <span class="hidden md:inline">Admin Dashboard</span>
              <span class="md:hidden"
                ><i class="fa-solid fa-user-tie"></i
              ></span>
            </Link>
          </div>
          <div class="flex items-center space-x-2 md:space-x-4">
            <!-- Search Toggle Button -->
            <button
              @click="toggleSearch = !toggleSearch"
              class="p-2 rounded-lg md:hidden me-2 hover:bg-gray-100 transition-colors duration-200"
            >
              <span class="text-lg">🔍</span>
            </button>

            <div v-if="$page.props.auth.user">
              <NotificationBell />
            </div>

            <!-- Search Input (Desktop - Always Visible) -->
            <input
              v-model="search"
              type="text"
              placeholder="Search threads..."
              class="hidden md:block px-4 py-1 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />

            <!-- Search Input (Mobile - Toggle) -->
            <div
              v-if="toggleSearch"
              class="md:hidden absolute top-full left-0 right-0 bg-white border-b border-gray-200 p-4 z-40"
            >
              <input
                v-model="search"
                type="text"
                placeholder="Search threads..."
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                @blur="toggleSearch = false"
              />
            </div>

            <Link
              v-if="$page.props.auth.user"
              :href="route('thread.create')"
              class="bg-indigo-500 text-white px-2 md:px-4 py-1 rounded-lg hover:bg-indigo-600 text-sm md:text-base"
            >
              <span class="hidden md:inline">New Thread</span>
              <span class="md:hidden"><i class="fa-solid fa-plus"></i></span>
            </Link>

            <!-- Add this logout button -->
            <Link
              v-if="$page.props.auth.user"
              href="/logout"
              method="post"
              as="button"
              class="px-2 md:px-4 py-1 text-white bg-red-500 border rounded-md hover:bg-red-600 transition-colors duration-200 text-sm md:text-base"
            >
              <span class="hidden md:inline">Logout</span>
              <span class="md:hidden"
                ><i class="fa-solid fa-power-off"></i
              ></span>
            </Link>

            <div
              v-if="!$page.props.auth.user"
              class="flex space-x-1 md:space-x-2"
            >
              <Link
                href="/login"
                class="px-2 md:px-4 py-1 text-gray-600 border rounded-md hover:text-indigo-600 font-medium text-xs md:text-base"
              >
                <span>Login</span>
              </Link>
              <Link
                href="/register"
                class="px-2 md:px-4 py-1 bg-green-500 text-white rounded-lg hover:bg-green-600 text-xs md:text-base"
              >
                <span>Register</span>
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- alert -->

      <!-- <div class="relative">
        <div
          class="p-4 absolute border top-5 right-12 mb-4 text-sm text-blue-800 rounded-lg bg-gray-300"
          role="alert"
        >
          <svg
            class="shrink-0 inline w-4 h-4 me-3"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"
            />
          </svg>
          <span class="font-medium">Info alert!</span> Change a few things up
          and try submitting again.
        </div>
      </div> -->
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 md:px-12 py-6 mt-2">
      <div class="flex gap-6">
        <!-- Desktop Sidebar -->
        <div
          class="hidden md:block w-64 flex-shrink-0 sticky top-28 self-start"
        >
          <div class="bg-white rounded-lg shadow p-4 mb-4">
            <h2 class="text-lg font-semibold mb-4 text-indigo-600">
              Categories
            </h2>

            <ul class="space-y-2">
              <Link
                :href="route('home', { category: category.slug })"
                v-for="category in $page.props.categories"
                :key="category.id"
                class="hover:bg-indigo-50 text-indigo-700 p-2 rounded cursor-pointer flex items-center"
              >
                <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>
                {{ category.name }}
              </Link>
            </ul>
          </div>

          <div class="bg-white rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold mb-4 text-indigo-600">
              Popular Tags
            </h2>
            <div class="flex flex-wrap gap-2">
              <Link
                :href="route('home', { tag: tag.slug })"
                v-for="tag in $page.props.tags"
                :key="tag.id"
                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm hover:bg-blue-200 cursor-pointer"
              >
                #{{ tag.name }}</Link
              >
            </div>
          </div>
        </div>

        <div class="flex-1">
          <slot />
        </div>
      </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <transition
      enter-active-class="transition-opacity duration-200"
      leave-active-class="transition-opacity duration-200"
      enter-from-class="opacity-0"
      leave-to-class="opacity-0"
    >
      <div v-if="toggleMobile" class="fixed inset-0 z-40 md:hidden">
        <div
          class="absolute inset-0 bg-black/20"
          @click="toggleMobile = false"
        ></div>
        <aside
          class="absolute top-3 inset-y-0 left-0 w-72 bg-white shadow-xl p-4"
        >
          <div class="h-12 flex items-center justify-between">
            <div class="text-lg font-bold text-indigo-600">Menu</div>
            <button
              class="rounded-md p-1 hover:bg-gray-100"
              @click="toggleMobile = false"
            >
              ✕
            </button>
          </div>

          <!-- Categories -->
          <div class="mt-4">
            <h2 class="text-lg font-semibold mb-4 text-indigo-600">
              Categories
            </h2>
            <ul class="space-y-2">
              <Link
                :href="route('home', { category: category.slug })"
                v-for="category in $page.props.categories"
                :key="category.id"
                class="hover:bg-indigo-50 text-indigo-700 p-2 rounded cursor-pointer flex items-center"
                @click="toggleMobile = false"
              >
                <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>
                {{ category.name }}
              </Link>
            </ul>
          </div>

          <!-- Popular Tags -->
          <div class="mt-6">
            <h2 class="text-lg font-semibold mb-4 text-indigo-600">
              Popular Tags
            </h2>
            <div class="flex flex-wrap gap-2">
              <Link
                :href="route('home', { tag: tag.slug })"
                v-for="tag in $page.props.tags"
                :key="tag.id"
                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm hover:bg-blue-200 cursor-pointer"
                @click="toggleMobile = false"
              >
                #{{ tag.name }}</Link
              >
            </div>
          </div>
        </aside>
      </div>
    </transition>
  </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";
import NotificationBell from "./Components/NotiDropdown.vue";

export default {
  name: "UserLayout",
  data() {
    return {
      search: "",
      toggleMobile: false,
      toggleSearch: false,
      openNoti: false,
    };
  },
  methods: {
    toogleNoti() {
      this.openNoti = !this.openNoti;
    },
  },
  components: {
    Link,
    NotificationBell,
  },
  mounted() {
    console.log(this.$page.props);
  },

  watch: {
  // Watch your local search property
  search() {
    this.$inertia.get(route("home"), { search: this.search });
  },

  // Watch flash messages from Inertia
  '$page.props.flash': {
    handler(flash) {
      if (flash && flash.success) this.$toast.success(flash.success);
      if (flash && flash.error) this.$toast.error(flash.error);
      if (flash && flash.info) this.$toast.info(flash.info);
      if (flash && flash.warning) this.$toast.warning(flash.warning);
    },
    deep: true,
    immediate: true
  }
},
};
</script>


<style scoped>
.triangle {
  width: 0;
  height: 0;
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-bottom: 6px solid #d1d5db; /* triangle color */
}
</style>
