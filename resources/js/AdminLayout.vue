<template>
  <div class="min-h-screen bg-gray-50 text-gray-900 flex">
    <aside
      class="hidden md:flex md:fixed md:inset-y-0 md:left-0 md:z-40 md:w-64 lg:w-72 xl:w-80 flex-col bg-white border-r border-gray-200"
    >
      <div class="h-16 px-4 flex items-center border-b border-gray-200">
        <div class="text-xl font-bold tracking-tight">Forum Admin</div>
      </div>
      <nav class="p-4 space-y-1">
        <Link
          :href="route('home')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <span class="w-5 text-center">🏠</span>
          <span>Home</span>
      </Link>
        <Link
          :href="route('dashboard')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100"
          :class="
            isActive('/admin/dashboard')
              ? 'bg-indigo-50 text-indigo-700'
              : 'text-gray-700'
          "
        >
          <span class="w-5 text-center">📊</span>
          <span>Dashboard</span>
    </Link>
        <div
          class="mt-3 px-2 text-xs font-semibold uppercase tracking-wider text-gray-500"
        >
          Manage
        </div>
        <Link
          :href="route('admin.threads')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <span class="w-5 text-center">🧵</span>
          <span>Threads</span>
    </Link>
        <Link
          :href="route('admin.users')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <span class="w-5 text-center">👤</span>
          <span>Users</span>
</Link>
        <Link
          :href="route('categories.show')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <span class="w-5 text-center">🗂️</span>
          <span>Categories</span>
    </Link>
        <Link
          :href="route('admin.tags')"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
        >
          <span class="w-5 text-center">🏷️</span>
          <span>Tags</span>
</Link>
      </nav>
      <div class="mt-auto p-4 text-xs text-gray-500">
        © {{ new Date().getFullYear() }} VueForum
      </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 w-full">
      <header
        class="fixed top-0 left-0 right-0 z-30 h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:pl-64 lg:pl-72 xl:pl-80"
      >
        <div class="flex items-center gap-3">
          <button
            class="md:hidden inline-flex items-center justify-center rounded-md p-2 hover:bg-gray-100"
            @click="toggleMobile = !toggleMobile"
          >
            ☰
          </button>
          <h1 class="text-lg md:hidden font-semibold">Forum Admin</h1>
        </div>
        <div>
          <!-- <a :href="route('profile.edit')" class="text-sm text-gray-600 hover:text-gray-900">Profile</a> -->
          <Link
            v-if="true"
            href="/logout"
            method="post"
            as="button"
            class="px-4 py-1 text-white bg-red-500 border rounded-md hover:bg-red-600 transition-colors duration-200"
          >
            Logout
          </Link>
        </div>
      </header>
      <main class="pt-20 p-4 lg:p-8 md:ml-64 lg:pt-20 lg:ml-72 xl:ml-80 xl:pt-20">
        <slot />
      </main>
    </div>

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
        <aside class="absolute inset-y-0 left-0 w-72 bg-white shadow-xl p-4">
          <div class="h-12 flex items-center justify-between">
            <div class="text-lg font-bold">Menu</div>
            <button
              class="rounded-md p-1 hover:bg-gray-100"
              @click="toggleMobile = false"
            >
              ✕
            </button>
          </div>
          <nav class="mt-3 space-y-1">
            <a
              href="/admin/dashboard"
              class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100"
              :class="
                isActive('/admin/dashboard')
                  ? 'bg-indigo-50 text-indigo-700'
                  : 'text-gray-700'
              "
              >📊 <span>Dashboard</span></a
            >
            <a
              href="/threads"
              class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
              >🧵 <span>Threads</span></a
            >
            <a
              href="/users"
              class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
              >👤 <span>Users</span></a
            >
            <a
              href="/categories"
              class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
              >🗂️ <span>Categories</span></a
            >
            <a
              href="/tags"
              class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100"
              >🏷️ <span>Tags</span></a
            >
          </nav>
        </aside>
      </div>
    </transition>
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
  data() {
    return {
      toggleMobile: false,
      csrf:
        document
          .querySelector('meta[name="csrf-token"]')
          ?.getAttribute("content") || "",
    };
  },
  components:{Link},
  methods: {
    isActive(path) {
      return window.location.pathname === path;
    },
  },
};
</script>

<style>
</style>
