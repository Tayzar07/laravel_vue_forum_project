<template>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold tracking-tight">Tags</h1>
          <p class="text-sm text-gray-500">Manage forum Tags</p>
        </div>
        <Link
            :href="route('tag.create')"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 active:bg-indigo-800 transition-colors"
        >
          + New Tags
      </Link>
      </div>

      <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
          <div class="text-sm text-gray-600">{{ tags.length }} total</div>
          <div class="relative">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search tags..."
              class="w-60 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Slug</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              <tr v-for="tag in filteredTags" :key="tag.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ tag.id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ tag.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ tag.slug }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                  <div class="inline-flex items-center gap-2">
                    <Link
                      class="px-3 py-1.5 rounded-md text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200"
                        :href="route('tag.edit',tag.slug)"
                    >
                      Edit
                  </Link>
                    <Link

                      method="delete"
                      class="px-3 py-1.5 rounded-md text-red-700 bg-red-50 hover:bg-red-100 border border-red-200"
                        :href="route('tag.delete',tag.id)"
                    >
                      Delete
              </Link>
                  </div>
                </td>
              </tr>
              <tr v-if="filteredTags.length === 0">
                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">No tags found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </template>

  <script>
  import { Link } from '@inertiajs/vue3';

  export default {
    props: {
      tags: {
        type: Array,
        default: () => [],
      },
    },
    components:{ Link },
    data() {
      return {
        searchQuery: "",
      };
    },
    computed: {
      filteredTags() {
        const q = this.searchQuery.trim().toLowerCase();
        console.log(q);

        if (!q) return this.tags;
        return this.tags.filter((c) =>
          [String(c.id), c.name, c.slug].some((v) => String(v).toLowerCase().includes(q))
        );
      },
    },
  };
  </script>

  <style>
  </style>
