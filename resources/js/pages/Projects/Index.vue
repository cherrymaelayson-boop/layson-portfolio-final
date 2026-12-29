<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

defineProps<{
    projects: Array<{
        id: number;
        title: string;
        description: string;
        category: string;
        project_url: string | null;
    }>;
}>();

function deleteProject(id: number) {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`);
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="min-h-screen bg-gray-100 px-6 py-10">
        <div class="mx-auto max-w-5xl">

            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Manage Projects
                    </h1>
                    <p class="mt-2 text-gray-600">
                        Add, edit, and manage your portfolio projects.
                    </p>
                </div>

                <Link
                    href="/projects/create"
                    class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700"
                >
                    + Add Project
                </Link>
            </div>

            <div v-if="projects.length === 0"
                class="rounded-xl bg-white p-10 text-center shadow">
                <h2 class="text-xl font-semibold text-gray-700">
                    No projects yet
                </h2>
                <p class="mt-2 text-gray-500">
                    Click Add Project to create your first project.
                </p>
            </div>

            <div v-else class="grid gap-5 md:grid-cols-2">
                <div
                    v-for="project in projects"
                    :key="project.id"
                    class="rounded-xl bg-white p-6 shadow"
                >
                    <span class="text-sm font-semibold text-blue-600">
                        {{ project.category }}
                    </span>

                    <h2 class="mt-2 text-xl font-bold text-gray-800">
                        {{ project.title }}
                    </h2>

                    <p class="mt-3 text-gray-600">
                        {{ project.description }}
                    </p>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-block text-blue-600 hover:underline"
                    >
                        View Project
                    </a>

                    <div class="mt-5 flex gap-3">
                        <Link
                            :href="`/projects/${project.id}/edit`"
                            class="rounded-lg bg-yellow-500 px-4 py-2 text-white hover:bg-yellow-600"
                        >
                            Edit
                        </Link>

                        <button
                            @click="deleteProject(project.id)"
                            class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <Link href="/"
                    class="text-blue-600 hover:underline">
                    ← Back to Portfolio
                </Link>
            </div>

        </div>
    </div>
</template>