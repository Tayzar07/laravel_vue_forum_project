<template>
  <div>
    <section>
      <div class="bg-white border border-gray-200 rounded-lg p-2">
        <div
          class="px-4 flex items-center justify-between py-3 border-b border-gray-200 font-semibold"
        >
          <div class="flex items-baseline gap-2">
            <h1 class="text-gray-700">Users Management</h1>
            <div class="text-sm text-gray-600">{{ totalUsers }} total users</div>
          </div>

          <input
            v-model="search"
            type="text"
            placeholder="Search users..."
            class="px-4 py-1 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
        </div>

        <!-- Admin Users Section -->
        <div v-if="adminUsers.length > 0" class="mb-6">
          <div class="px-4 py-2 bg-indigo-50 border-b border-indigo-200">
            <h2 class="text-lg font-semibold text-indigo-800 flex items-center gap-2">
              <i class="fa-solid fa-user-tie"></i>
              Admin Users ({{ adminUsers.length }})
            </h2>

          </div>
          <div class="overflow-auto">
            <table class="w-full border-separate border-spacing-0">
              <thead>
                <tr class="text-gray-500">
                  <th class="text-left text-xs uppercase px-3 py-3">Name</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Email</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Joined</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Status</th>
                  <th class="text-center text-xs uppercase px-3 py-3">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in adminUsers" :key="user.id" class="bg-indigo-25">
                  <td class="px-3 py-2 border-t border-gray-100">
                    <div class="flex items-center gap-2">
                      <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-user-tie text-indigo-600 text-sm"></i>
                      </div>
                      <span class="font-medium">{{ user.name }}</span>
                    </div>
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    {{ user.email }}
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    {{ formatDate(user.created_at) }}
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">
                      Admin
                    </span>
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    <Link
                    v-if="$page.props.auth.user.name !== user.name"
                      method="put"
                      class="text-white text-xs border px-3 py-1 rounded-md bg-orange-500 hover:bg-orange-600 transition-colors"
                      :href="route('togglePromote',user.id)"
                    >
                      <i class="fa-solid fa-user mr-1"></i>
                      Make User
                    </Link>
                    <div
                    v-else
                      class="text-white text-xs text-center inline-block border px-3 py-1 rounded-md bg-blue-500 transition-colors"
                    >
                      Your Account..
                </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Regular Users Section -->
        <div>
          <div class="px-4 py-2 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
              <i class="fa-solid fa-users"></i>
              Regular Users ({{ regularUsers.length }})
            </h2>
          </div>
          <div class="overflow-auto">
            <table class="w-full border-separate border-spacing-0">
              <thead>
                <tr class="text-gray-500">
                  <th class="text-left text-xs uppercase px-3 py-3">Name</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Email</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Joined</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Status</th>
                  <th class="text-left text-xs uppercase px-3 py-3">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in regularUsers" :key="user.id">
                  <td class="px-3 py-2 border-t border-gray-100">
                    <div class="flex items-center gap-2">
                      <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-user text-gray-600 text-sm"></i>
                      </div>
                      <span class="font-medium">{{ user.name }}</span>
                    </div>
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    {{ user.email }}
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    {{ formatDate(user.created_at) }}
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                      User
                    </span>
                  </td>
                  <td class="px-3 py-2 border-t border-gray-100">
                    <Link
                      method="put"
                      class="text-white text-xs border px-3 py-1 rounded-md bg-indigo-500 hover:bg-indigo-600 transition-colors"
                    :href="route('togglePromote',user.id)"
                    >
                      <i class="fa-solid fa-user-tie mr-1"></i>
                      Promote
                    </Link>
                  </td>
                </tr>
                <tr v-if="regularUsers.length === 0 && adminUsers.length === 0">
                  <td colspan="5" class="px-3 py-6 text-center text-gray-500">
                    No users found
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="users.current_page < users.last_page" class="px-4 py-3 border-t border-gray-200">
          <WhenVisible
            :params="{
              only: ['users'],
              data: {
                page: users.current_page + 1,
                search: search
              },
            }"
            :always="users.current_page < users.last_page"
          >
            <template #fallback>
              <div class="text-lg text-gray-400 text-center my-4">
                Loading more users...
              </div>
            </template>
          </WhenVisible>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import { Link, WhenVisible } from "@inertiajs/vue3";

export default {
  name: "UsersManagement",
  data() {
    return {
      search: "",
    };
  },
  props: {
    users: Object,
  },
  computed: {
    adminUsers() {
      return this.users.data.filter(user => user.isAdmin);
    },
    regularUsers() {
      return this.users.data.filter(user => !user.isAdmin);
    },
    totalUsers() {
      return this.users.data.length;
    }
  },
  methods: {
    formatDate(value) {
      try {
        return new Date(value).toLocaleDateString();
      } catch (e) {
        return value;
      }
    },
  },
  components: { WhenVisible, Link },
  mounted() {
    if (this.users.current_page !== 1) {
      this.$inertia.visit(route("admin.users"), {
        data: { page: 1 },
        replace: true,
        only: ["users"],
      });
    }
  },
  watch: {
    search() {
      this.$inertia.get(route("admin.users"), { search: this.search }, { preserveState: true });
    },
  },
};
</script>

<style>
.bg-indigo-25 {
  background-color: rgba(99, 102, 241, 0.05);
}
</style>
