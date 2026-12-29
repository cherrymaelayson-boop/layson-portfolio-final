
<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

function submit() {
    form.post('/projects');
}
</script>

<template>
    <Head title="Add Project" />

    <div class="min-h-screen bg-gray-100 px-6 py-10 text-gray-900">
        <div class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow">
            <h1 class="mb-2 text-3xl font-bold text-gray-900">
                Add New Project
            </h1>

            <p class="mb-8 text-gray-600">
                Fill in the details of your project below.
            </p>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="mb-2 block font-semibold text-gray-800">
                        Project Title
                    </label>
                    <input
                        v-model="form.title"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 bg-white p-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none"
                        placeholder="Enter project title"
                    />
                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-800">
                        Description
                    </label>
                    <textarea
                        v-model="form.description"
                        rows="5"
                        class="w-full rounded-lg border border-gray-300 bg-white p-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none"
                        placeholder="Describe your project"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-800">
                        Category
                    </label>
                    <input
                        v-model="form.category"
                        type="text"
                        class="w-full rounded-lg border border-gray-300 bg-white p-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none"
                        placeholder="e.g. Web Development"
                    />
                    <p v-if="form.errors.category" class="mt-1 text-sm text-red-600">
                        {{ form.errors.category }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-800">
                        Project URL (Optional)
                    </label>
                    <input
                        v-model="form.project_url"
                        type="url"
                        class="w-full rounded-lg border border-gray-300 bg-white p-3 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none"
                        placeholder="https://example.com"
                    />
                    <p v-if="form.errors.project_url" class="mt-1 text-sm text-red-600">
                        {{ form.errors.project_url }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Project' }}
                    </button>

                    <Link
                        href="/projects"
                        class="rounded-lg bg-gray-200 px-6 py-3 font-semibold text-gray-800 hover:bg-gray-300"
                    >
                        Cancel
                    </Link>
                </div>
            </form>
        </div>
    </div>
</template>
