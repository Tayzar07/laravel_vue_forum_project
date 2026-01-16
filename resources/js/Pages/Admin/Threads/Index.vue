<template>
  <div>
    <section>
      <div class="bg-white border border-gray-200 rounded-lg p-2">
        <div
          class="px-4 flex items-center justify-between py-3 border-b border-gray-200 font-semibold"
        >
        <div class="flex items-baseline gap-2">
            <h1 class="text-gray-700">Threads</h1>
            <div class="text-sm text-gray-600">{{ threads.data.length }} total</div>
        </div>


          <input
            v-model="search"
            type="text"
            placeholder="Search threads..."
            class="px-4 py-1 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
        </div>
        <div class="overflow-auto">
          <table class="w-full border-separate border-spacing-0">
            <thead>
              <tr class="text-gray-500">
                <th class="text-left text-xs uppercase px-3 py-3">Title</th>
                <th class="text-left text-xs uppercase px-3 py-3">Author</th>
                <th class="text-left text-xs uppercase px-3 py-3">Category</th>
                <th class="text-left text-xs uppercase px-3 py-3">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="t in threads.data" :key="t.id">
                <td class="px-3 py-2 border-t border-gray-100">
                  <a
                    :href="`/threads/${t.slug}`"
                    class="text-indigo-600 hover:underline"
                    >{{ t.title }}</a
                  >
                </td>
                <td class="px-3 py-2 border-t border-gray-100">
                  {{ t.user?.name ?? "—" }}
                </td>
                <td class="px-3 py-2 border-t border-gray-100">
                  {{ t.category?.name ?? "—" }}
                </td>
                <td class="px-3 py-2 border-t border-gray-100">
                  <Link
                    method="delete"
                    class=" text-white text-sm border px-2 rounded-md bg-red-500 hover:bg-red-600 p-1"
                    :href="route('thread.destroy',t.id)"
                  >
                Delete
                </Link>
                </td>
              </tr>
              <tr v-if="threads.data.length === 0">
                <td colspan="4" class="px-3 py-6 text-center text-gray-500">
                  No threads yet
                </td>
              </tr>
              <WhenVisible
                :params="{
                  only: ['threads'],
                  data: {
                    page: threads.current_page + 1,
                  },
                }"
                :always="this.threads.current_page < this.threads.last_page"
              >
                <template #fallback>
                  <div class="text-lg text-gray-400 text-center my-10">
                    loading...
                  </div>
                </template>
              </WhenVisible>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import { Link, WhenVisible } from "@inertiajs/vue3";

export default {
  name: "Threads",
  data() {
    return {
      search: "",
    };
  },
  props: {
    threads: Object,
  },
  methods: {
    formatDate(value) {
      try {
        return new Date(value).toLocaleString();
      } catch (e) {
        return value;
      }
    },
  },
  components: { WhenVisible , Link },
  mounted() {
    if (this.threads.current_page !== 1) {
      this.$inertia.visit(route("admin.threads"), {
        data: { page: 1 },
        replace: true,
        only: ["threads"],
      });
    }
  },
  watch: {
    search() {
      this.$inertia.get(route("admin.threads"), { search: this.search },{preserveState:true});
    },
  },
};
</script>

<style>
</style>
