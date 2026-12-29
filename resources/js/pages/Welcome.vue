
<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';

const menuOpen = ref(false);

const email = 'cherrymaeisawesom@gmail.com';
const github = 'https://github.com/cherrymaelayson-boop';

const skills = [
    'HTML',
    'CSS',
    'JavaScript',
    'PHP',
    'Laravel',
    'Vue.js',
    'MySQL',
    'Tailwind CSS',
];

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

defineProps<{
    projects: Project[];
}>();

function projectImage(title: string) {
    const images: Record<string, string> = {
        'Attendance Management System': '/images/attendance-system.jpg',
        'E-Commerce Website': '/images/ecommerce.png',
        'Personal Portfolio': '/images/portfolio.png',
    };

    return images[title] ?? null;
}
</script>

<template>
    <Head title="Cherry Mae | Portfolio" />

    <div class="min-h-screen bg-[#080D25] text-white scroll-smooth">

        <!-- NAVIGATION -->
        <nav class="fixed top-0 z-50 w-full border-b border-blue-900/40 bg-[#080D25]/95 backdrop-blur-lg">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

                <a href="#home" class="text-2xl font-bold">
                    <span class="text-cyan-400">C</span>herry Mae.
                </a>

                <button
                    @click="menuOpen = !menuOpen"
                    class="text-2xl text-cyan-400 md:hidden"
                    aria-label="Toggle navigation"
                >
                    ☰
                </button>

                <div
                    :class="menuOpen ? 'flex' : 'hidden'"
                    class="absolute left-0 top-full w-full flex-col gap-6 border-b border-blue-900 bg-[#080D25] p-6 md:static md:flex md:w-auto md:flex-row md:items-center md:border-0 md:bg-transparent md:p-0"
                >
                    <a @click="menuOpen = false" href="#home" class="hover:text-cyan-400">Home</a>
                    <a @click="menuOpen = false" href="#about" class="hover:text-cyan-400">About</a>
                    <a @click="menuOpen = false" href="#skills" class="hover:text-cyan-400">Skills</a>
                    <a @click="menuOpen = false" href="#projects" class="hover:text-cyan-400">Projects</a>
                    <a @click="menuOpen = false" href="#education" class="hover:text-cyan-400">Education</a>

                    <a
                        @click="menuOpen = false"
                        href="#contact"
                        class="rounded-full bg-blue-600 px-6 py-3 text-center font-semibold hover:bg-cyan-500"
                    >
                        Contact Me
                    </a>
                </div>
            </div>
        </nav>

        <!-- HOME -->
        <section id="home" class="mx-auto flex min-h-screen max-w-7xl flex-col items-center justify-center gap-12 px-6 pt-28 md:flex-row">

            <div class="flex-1">
                <p class="mb-5 font-bold tracking-wider text-cyan-400">
                    HELLO, WELCOME TO MY PORTFOLIO
                </p>

                <h1 class="mb-6 text-5xl font-extrabold leading-tight md:text-7xl">
                    Hi, I'm
                    <span class="text-cyan-400">Cherry Mae</span>
                </h1>

                <h2 class="mb-5 text-2xl font-semibold">
                    Information Systems Student
                </h2>

                <p class="mb-8 max-w-xl leading-8 text-gray-300">
                    I am passionate about technology, web development, and
                    creating digital solutions. Welcome to my personal
                    portfolio where you can explore my background, skills,
                    and projects.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a
                        href="#projects"
                        class="rounded-full bg-blue-600 px-7 py-3 font-semibold hover:bg-cyan-500"
                    >
                        View My Projects
                    </a>

                    <a
                        href="#about"
                        class="rounded-full border border-cyan-400 px-7 py-3 font-semibold hover:bg-cyan-400 hover:text-black"
                    >
                        About Me
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap gap-5 text-sm text-gray-400">
                    <span>Creative</span>
                    <span class="text-cyan-400">●</span>
                    <span>Passionate</span>
                    <span class="text-cyan-400">●</span>
                    <span>Always Learning</span>
                </div>
            </div>

            <div class="flex flex-1 justify-center">
                <div class="rounded-full border-4 border-cyan-400 p-2 shadow-[0_0_50px_rgba(0,200,255,0.4)]">
                    <img
                        src="/images/profile.jpg"
                        alt="Cherry-mae Layson"
                        class="h-64 w-64 rounded-full object-cover md:h-80 md:w-80"
                    />
                </div>
            </div>

        </section>

        <!-- ABOUT -->
        <section id="about" class="bg-gradient-to-br from-blue-950 to-[#080D25] px-6 py-24">

            <div class="mx-auto max-w-5xl">

                <div class="mb-12 text-center">
                    <p class="font-bold text-cyan-400">GET TO KNOW ME</p>
                    <h2 class="mt-3 text-4xl font-bold">About Me</h2>
                </div>

                <div class="rounded-3xl border border-blue-800/50 bg-[#080D25] p-8 shadow-xl md:p-12">

                    <p class="mb-6 text-lg leading-8 text-gray-300">
                        My name is
                        <span class="font-bold text-cyan-400">Cherry-mae Layson</span>,
                        a Bachelor of Science in Information Systems student
                        at Caraga State University.
                    </p>

                    <p class="mb-6 leading-8 text-gray-300">
                        I have an interest in web development, information
                        technology, and business. I enjoy learning new
                        technologies, developing my technical skills, and
                        working on projects that allow me to apply what
                        I have learned.
                    </p>

                    <p class="leading-8 text-gray-300">
                        My goal is to continuously improve my knowledge
                        and skills while gaining experience in the
                        technology industry.
                    </p>

                </div>
            </div>
        </section>

        <!-- SKILLS -->
        <section id="skills" class="px-6 py-24">

            <div class="mx-auto max-w-6xl">

                <div class="mb-12 text-center">
                    <p class="font-bold text-cyan-400">WHAT I CAN DO</p>
                    <h2 class="mt-3 text-4xl font-bold">My Skills</h2>
                    <p class="mt-4 text-gray-400">
                        Technologies and tools I have worked with.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-5 md:grid-cols-4">

                    <div
                        v-for="skill in skills"
                        :key="skill"
                        class="rounded-2xl border border-blue-700 bg-blue-950/70 p-7 text-center font-bold text-cyan-400 transition duration-300 hover:-translate-y-2 hover:border-cyan-400 hover:bg-blue-900"
                    >
                        {{ skill }}
                    </div>

                </div>
            </div>
        </section>

        <!-- PROJECTS -->
        <section id="projects" class="bg-gradient-to-br from-blue-950 to-[#080D25] px-6 py-24">

            <div class="mx-auto max-w-7xl">

                <div class="mb-12 text-center">
                    <p class="font-bold text-cyan-400">MY WORK</p>
                    <h2 class="mt-3 text-4xl font-bold">Featured Projects</h2>
                    <p class="mt-4 text-gray-400">
                        Some of the projects I have worked on.
                    </p>
                </div>

                <div
                    v-if="projects.length > 0"
                    class="grid gap-8 md:grid-cols-2 lg:grid-cols-3"
                >

                    <div
                        v-for="project in projects"
                        :key="project.id"
                        class="overflow-hidden rounded-2xl border border-blue-800/60 bg-[#080D25] transition duration-300 hover:-translate-y-2 hover:border-cyan-400"
                    >

                        <img
                            v-if="projectImage(project.title)"
                            :src="projectImage(project.title)!"
                            :alt="project.title"
                            class="h-52 w-full object-cover"
                        />

                        <div
                            v-else
                            class="flex h-52 items-center justify-center bg-blue-950 text-cyan-400"
                        >
                            <span class="text-2xl font-bold">My Project</span>
                        </div>

                        <div class="p-6">

                            <p class="mb-3 text-sm font-bold text-cyan-400">
                                {{ project.category }}
                            </p>

                            <h3 class="mb-3 text-xl font-bold">
                                {{ project.title }}
                            </h3>

                            <p class="mb-5 leading-7 text-gray-400">
                                {{ project.description }}
                            </p>

                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-block rounded-full border border-cyan-400 px-5 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-400 hover:text-black"
                            >
                                View Project →
                            </a>

                            <a
                                v-else
                                :href="github"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-block rounded-full border border-cyan-400 px-5 py-2 text-sm font-semibold text-cyan-400 hover:bg-cyan-400 hover:text-black"
                            >
                                Visit My GitHub →
                            </a>

                        </div>
                    </div>

                </div>

                <div
                    v-else
                    class="rounded-2xl border border-blue-800 bg-[#080D25] p-10 text-center"
                >
                    <h3 class="text-xl font-bold">
                        No projects available yet.
                    </h3>
                    <p class="mt-3 text-gray-400">
                        Please check back soon for my latest projects.
                    </p>
                </div>

            </div>
        </section>

        <!-- EDUCATION -->
        <section id="education" class="px-6 py-24">

            <div class="mx-auto max-w-5xl">

                <div class="mb-12 text-center">
                    <p class="font-bold text-cyan-400">MY BACKGROUND</p>
                    <h2 class="mt-3 text-4xl font-bold">Education</h2>
                </div>

                <div class="rounded-3xl border border-blue-700 bg-blue-950/70 p-8 md:p-12">

                    <div class="border-l-4 border-cyan-400 pl-6">

                        <p class="mb-3 font-bold text-cyan-400">
                            CURRENTLY PURSUING
                        </p>

                        <h3 class="mb-3 text-2xl font-bold">
                            Bachelor of Science in Information Systems
                        </h3>

                        <p class="mb-3 text-lg text-gray-300">
                            Caraga State University
                        </p>

                        <p class="leading-7 text-gray-400">
                            Developing knowledge and skills in information
                            systems, business processes, and technology.
                        </p>

                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT -->
        <section id="contact" class="bg-gradient-to-br from-blue-950 to-[#080D25] px-6 py-24">

            <div class="mx-auto max-w-4xl text-center">

                <p class="font-bold text-cyan-400">LET'S CONNECT</p>

                <h2 class="mt-3 text-4xl font-bold">
                    Get In Touch
                </h2>

                <p class="mx-auto mt-6 max-w-2xl leading-8 text-gray-300">
                    Thank you for visiting my portfolio!
                    Feel free to connect with me, explore my work,
                    or reach out for opportunities and collaborations.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-5 sm:flex-row">

                    <a
                        :href="`mailto:${email}`"
                        class="rounded-full bg-cyan-500 px-8 py-4 font-bold text-white transition hover:bg-blue-600"
                    >
                        ✉ Email Me
                    </a>

                    <a
                        :href="github"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-full border border-cyan-400 px-8 py-4 font-bold text-cyan-400 transition hover:bg-cyan-400 hover:text-black"
                    >
                        Visit My GitHub
                    </a>

                </div>

                <p class="mt-8 text-gray-300">
                    <span class="font-semibold text-cyan-400">Email:</span>
                    {{ email }}
                </p>

            </div>
        </section>

        <!-- FOOTER -->
        <footer class="border-t border-blue-900/50 bg-[#080D25] px-6 py-8 text-center">

            <p class="font-semibold">
                © 2026 Cherry-mae Layson. All Rights Reserved.
            </p>

            <p class="mt-3 text-sm text-gray-500">
                Designed and developed with passion.
            </p>

        </footer>

    </div>
</template>
