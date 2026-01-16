<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
          {{ isEditing ? 'Edit Tag' : 'Create New Tag' }}
        </h1>
        <p class="text-gray-600">
          {{ isEditing ? 'Update tag information' : 'Add a new tag to label threads' }}
        </p>
      </div>

      <!-- Form Card -->
      <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <form @submit.prevent="handleSubmit" class="p-8">
          <!-- Name Field -->
          <div class="mb-8">
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
              Tag Name
            </label>
            <div class="relative">
              <input
                id="name"
                v-model="form.name"
                type="text"
                placeholder="Enter tag name"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all duration-200 text-gray-900 placeholder-gray-400"
                :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-100': errors.name }"
              />
              <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
              </div>
            </div>
            <p v-if="errors.name" class="mt-2 text-sm text-red-600 flex items-center">
              <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
              {{ errors.name }}
            </p>
          </div>

          <!-- Slug Field -->
          <div class="mb-8">
            <label for="slug" class="block text-sm font-semibold text-gray-700 mb-3">
              Slug
            </label>
            <div class="relative">
              <input
                id="slug"
                v-model="form.slug"
                type="text"
                placeholder="auto-generated or enter a custom slug"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all duration-200 text-gray-900 placeholder-gray-400"
                :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-100': errors.slug }"
              />
              <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h12m-7 5h7"></path>
                </svg>
              </div>
            </div>
            <p v-if="errors.slug" class="mt-2 text-sm text-red-600 flex items-center">
              <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
              </svg>
              {{ errors.slug }}
            </p>
            <p class="mt-2 text-xs text-gray-500">Use lowercase letters, numbers, and hyphens only.</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-100">
            <button
              type="submit"
              class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-3 px-6 rounded-xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
              title="Submission is wired on backend later"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              {{ isEditing ? 'Update Tag' : 'Create Tag' }}
            </button>

            <Link
              :href="route('admin.tags')"
              class="flex-1 sm:flex-none bg-white text-gray-700 font-semibold py-3 px-6 rounded-xl border-2 border-gray-200 hover:border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 transition-all duration-200 flex items-center justify-center"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3'

export default {
  name: 'TagForm',
  props: {
    tag: {
      type: Object,
      default: null
    }
  },
  components:{
    Link
  },
  data(){
    return {
      form: {
        name: '',
        slug: ''
      }
    }
  },
  computed: {
    isEditing(){
      return !!this.tag
    },
    errors(){
      return this.$page?.props?.errors || {}
    }
  },
  mounted(){
    if(this.tag){
      this.form = {
        name: this.tag.name || '',
        slug: this.tag.slug || ''
      }
    }
  },
  methods:{
    async handleSubmit() {
        if(this.isEditing){
            await this.$inertia.put(route('tag.update',this.tag.id),this.form,{preserveScroll:true})
        }else{
            await this.$inertia.post(route('tag.store'),this.form,{preserveScroll:true})
        }
    },
  }
}
</script>

<style scoped>
/* Focus styles */
input:focus {
  outline: none;
}
</style>
