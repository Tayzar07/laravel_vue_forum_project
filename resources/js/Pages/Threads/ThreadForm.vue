<template>
    <div class="bg-white rounded-lg shadow-md p-6 relative">
        <!-- Back Button -->
        <button @click="goBack"
            class="absolute top-6 right-6 flex items-center px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-all duration-200 shadow">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </button>

        <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ thread ? 'Edit Thread' : 'Create New Thread' }}</h1>
        <form @submit.prevent="submitThread" class="space-y-6">
            <!-- Title Input -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" id="title" v-model="form.title"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Enter thread title">
                <div v-if="errors.title" class="text-red-600 text-xs mt-1 ms-1">{{ errors.title }}</div>
            </div>

            <!-- Category Dropdown -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                <select id="category" v-model="form.category_id"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="" disabled>Select a category</option>
                    <option class="text-gray-500" v-for="category in categories" :key="category.id"
                        :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
                <div v-if="errors.category_id" class="text-red-600 text-xs ms-1 mt-1">{{ errors.category_id }}</div>
            </div>

            <!-- Tags Section -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>

                <!-- Popular Tags Shortcuts -->
                <div class="mb-3">
                    <p class="text-sm text-gray-500 mb-2">Popular tags:</p>
                    <div class="flex flex-wrap gap-2">
                        <button v-for="tag in popularTags" :key="tag.id" type="button" @click="addTag(tag)"
                            :disabled="selectedTags.find(t => t.id === tag.id)"
                            class="px-3 py-1 text-sm rounded-full transition-all duration-200" :class="[
                                selectedTags.find(t => t.id === tag.id)
                                    ? 'bg-indigo-200 text-indigo-800 cursor-not-allowed'
                                    : 'bg-gray-100 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700'
                            ]">
                            #{{ tag.name }}
                        </button>
                    </div>
                </div>



                <!-- Tag Search Input -->
                <div class="relative">
                    <input type="text" v-model="tagSearch" @keydown="handleTagInput" @focus="showTagDropdown = true"
                        @blur="handleBlur"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Search new tags...">

                    <!-- Dropdown for tag results -->
                    <div v-if="showTagDropdown && filteredTags.length"
                        class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                        <button v-for="tag in filteredTags" :key="tag.id" @click="addTag(tag)" type="button"
                            class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 focus:bg-gray-50 focus:outline-none">
                            #{{ tag.name }}
                        </button>
                    </div>
                </div>

                <!-- Selected Tags -->
                <div v-if="selectedTags.length" class="bg-gray-50 rounded-lg p-3 border mt-3 border-gray-200">
                    <p class="text-sm text-gray-500 mb-2">Selected tags:</p>
                    <div class="flex flex-wrap gap-2">
                        <span v-for="tag in selectedTags" :key="tag.id"
                            class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm flex items-center group hover:bg-indigo-200 transition-colors duration-200">
                            #{{ tag.name }}
                            <button @click="removeTag(tag)" type="button"
                                class="ml-2 text-indigo-400 group-hover:text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body Editor -->
            <div>
                <label for="body" class="block text-sm font-medium text-gray-700">Content</label>
                <v-md-editor v-model="form.body" height="400px"></v-md-editor>
                <div v-if="errors.body" class="text-red-600 text-xs ms-1 mt-1">{{ errors.body }}</div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" :disabled="form.processing"
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white text-md font-medium rounded-lg hover:from-indigo-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transform transition-all duration-200 disabled:opacity-75 disabled:cursor-not-allowed shadow-md">
                    <svg v-if="thread" class="-ml-1 mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640">
                        <path fill="#FFFFFF"
                            d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z" />
                    </svg>
                    <svg v-else class="-ml-1 mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    {{ thread ? 'Update Thread' : 'Create Thread' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script>
import { useForm } from '@inertiajs/vue3'

export default {
    name: 'NewThread',
    data() {
        return {
            form: useForm(
                {
                    title: this.thread?.title || '',
                    body: this.thread?.body || '',
                    category_id: this.thread?.category_id || '',
                    tags: this.thread?.tags.map(tag => tag.id) || []
                }
            ),
            tagSearch: '',
            showTagDropdown: false,
            selectedTags: this.thread?.tags || []
        }
    },
    props: {
        thread: {
            type: Object,
            default: () => null
        },
        categories: {
            type: Array,
            default: () => []
        },
        tags: {
            type: Array,
            default: () => []
        }
    },

    computed: {
        popularTags() {
            // Return only first 5 tags
            return this.tags.slice(0, 5);
        },
        filteredTags() {
            if (!this.tagSearch) return [];
            return this.$page.props.tags.filter(tag =>
                tag.name.toLowerCase().includes(this.tagSearch.toLowerCase()) &&
                !this.selectedTags.find(t => t.id === tag.id)
            );
        },
        errors() {
            return this.$page.props.errors
        }
    },

    methods: {
        handleTagInput(e) {
            if (e.key === 'Enter' && this.tagSearch.trim()) {
                e.preventDefault();
                const searchTerm = this.tagSearch.trim();

                const existingTag = this.$page.props.tags.find(tag =>
                    tag.name.toLowerCase() === searchTerm.toLowerCase()
                );

                const isAlreadySelected = this.selectedTags.find(tag =>
                    tag.name.toLowerCase() === searchTerm.toLowerCase()
                );

                if (isAlreadySelected) {
                    this.tagSearch = '';
                    return;
                }

                if (existingTag) {
                    this.addTag(existingTag);
                } else {
                    const newTag = {
                        id: 'new_' + Date.now(),
                        name: searchTerm,
                        slug: searchTerm.toLowerCase().replace(/\s+/g, '-')
                    };
                    this.addTag(newTag);
                }
            }
        },

        addTag(tag) {
            if (!this.selectedTags.find(t => t.id === tag.id)) {
                this.selectedTags.push(tag);
                this.form.tags.push(tag.id);
                this.tagSearch = '';
                this.showTagDropdown = false;
            }
        },

        removeTag(tag) {
            this.selectedTags = this.selectedTags.filter(t => t.id !== tag.id);
            this.form.tags = this.form.tags.filter(id => id !== tag.id);
        },

        handleBlur() {
            setTimeout(() => {
                this.showTagDropdown = false;
            }, 200);
        },

        submitThread() {
            if(!!this.thread) {
                this.form.put(route('thread.update', this.thread.slug))
            }else{
                this.form.post(route('thread.store'))
            }

        },

        goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                this.$inertia.visit('/threads');
            }
        }
    }
}
</script>



<style lang="scss" scoped></style>
