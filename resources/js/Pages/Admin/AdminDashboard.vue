<template>
  <div class="space-y-8">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
      <p class="text-sm text-gray-500">Overview of forum activity</p>
    </div>

    <section class="flex flex-wrap items-center my-10 gap-4 p-1 overflow-x-auto">
      <div class="bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-200/80 flex items-center gap-4">
        <div class="shrink-0 w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 grid place-content-center text-xl">👤</div>
        <div class="min-w-0">
          <div class="text-sm text-gray-500">Users</div>
          <div class="mt-0.5 text-3xl font-bold text-gray-900 truncate">{{ stats.users.toLocaleString() }}</div>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-200/80 flex items-center gap-4">
        <div class="shrink-0 w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 grid place-content-center text-xl">🧵</div>
        <div class="min-w-0">
          <div class="text-sm text-gray-500">Threads</div>
          <div class="mt-0.5 text-3xl font-bold text-gray-900 truncate">{{ stats.threads.toLocaleString() }}</div>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-200/80 flex items-center gap-4">
        <div class="shrink-0 w-12 h-12 rounded-xl bg-amber-50 text-amber-600 grid place-content-center text-xl">🗂️</div>
        <div class="min-w-0">
          <div class="text-sm text-gray-500">Categories</div>
          <div class="mt-0.5 text-3xl font-bold text-gray-900 truncate">{{ stats.categories.toLocaleString() }}</div>
        </div>
      </div>
      <div class="bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-200/80 flex items-center gap-4">
        <div class="shrink-0 w-12 h-12 rounded-xl bg-pink-50 text-pink-600 grid place-content-center text-xl">🏷️</div>
        <div class="min-w-0">
          <div class="text-sm text-gray-500">Tags</div>
          <div class="mt-0.5 text-3xl font-bold text-gray-900 truncate">{{ stats.tags.toLocaleString() }}</div>
        </div>
      </div>
    </section>

    <section class="grid xl:grid-cols-2 grid-cols-1 gap-4">
        <div class="bg-white border border-gray-200 rounded-lg p-2">
        <div class="px-4 py-3 border-b border-gray-200 font-semibold">Latest Threads</div>
        <div class="overflow-auto">
          <table class="w-full border-separate border-spacing-0">
            <thead>
              <tr class="text-gray-500">
                <th class="text-left text-xs uppercase px-3 py-3">Title</th>
                <th class="text-left text-xs uppercase px-3 py-3">Author</th>
                <th class="text-left text-xs uppercase px-3 py-3">Category</th>
                <th class="text-left text-xs uppercase px-3 py-3">Created</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="t in latestThreads" :key="t.id">
                <td class="px-3 py-2 border-t border-gray-100">
                  <a :href="`/threads/${t.slug}`" class="text-indigo-600 hover:underline">{{ t.title }}</a>
                </td>
                <td class="px-3 py-2 border-t border-gray-100">{{ t.user?.name ?? '—' }}</td>
                <td class="px-3 py-2 border-t border-gray-100">{{ t.category?.name ?? '—' }}</td>
                <td class="px-3 py-2 border-t border-gray-100">{{ formatDate(t.created_at) }}</td>
              </tr>
              <tr v-if="latestThreads.length === 0">
                <td colspan="4" class="px-3 py-6 text-center text-gray-500">No threads yet</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white border p-2 border-gray-200 rounded-lg">
        <div class="px-4 py-3 border-b border-gray-200 font-semibold">Latest Users</div>
        <div class="overflow-auto">
          <table class="w-full border-separate border-spacing-0">
            <thead>
              <tr class="text-gray-500">
                <th class="text-left text-xs uppercase px-3 py-3">Name</th>
                <th class="text-left text-xs uppercase px-3 py-3">Email</th>
                <th class="text-left text-xs uppercase px-3 py-3">Joined</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="u in latestUsers" :key="u.id">
                <td class="px-3 py-2 border-t border-gray-100">{{ u.name }}</td>
                <td class="px-3 py-2 border-t border-gray-100 text-gray-600">{{ u.email }}</td>
                <td class="px-3 py-2 border-t border-gray-100">{{ formatDate(u.created_at) }}</td>
              </tr>
              <tr v-if="latestUsers.length === 0">
                <td colspan="3" class="px-3 py-6 text-center text-gray-500">No users yet</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>

</template>

<script>
export default {
  props: {
    stats: { type: Object, required: true },
    latestThreads: { type: Array, required: true },
    latestUsers: { type: Array, required: true }
  },
  methods: {
    formatDate(value){
      try{
        return new Date(value).toLocaleString();
      }catch(e){
        return value;
      }
    }
  }
}
</script>

<style scoped>

</style>

