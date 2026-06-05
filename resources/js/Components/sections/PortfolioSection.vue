<script setup lang="ts">
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { ProjectItem } from '@/types/profile';

interface Props {
    projects: ProjectItem[];
}

defineProps<Props>();
</script>

<template>
    <Section
        id="portfolio"
        eyebrow="Selected Work"
        title="Platforms built to solve practical, organizational problems."
        description="Detailed case studies are coming. For now, the headline projects from Citrus Labs and Glasoft."
    >
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <Reveal
                v-for="(project, idx) in projects"
                :key="project.id"
                :delay="idx * 70"
            >
                <article
                    class="group card-surface relative flex h-full flex-col overflow-hidden p-6 transition
                        hover:border-cyan-300 hover:bg-slate-50
                        dark:hover:border-accent/40 dark:hover:bg-white/[0.05]"
                >
                    <div
                        class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full opacity-0 blur-3xl transition group-hover:opacity-100
                            bg-cyan-200 dark:bg-accent/10"
                        aria-hidden="true"
                    />
                    <header>
                        <span class="label-mono">
                            {{ project.is_featured ? 'Featured' : 'Project' }}
                        </span>
                        <h3 class="mt-2 text-lg font-semibold text-primary">
                            {{ project.name }}
                        </h3>
                    </header>
                    <p class="mt-4 text-sm text-secondary">{{ project.summary }}</p>
                    <ul v-if="project.tags.length" class="mt-5 flex flex-wrap gap-2">
                        <li v-for="tag in project.tags" :key="tag" class="chip-sm">
                            {{ tag }}
                        </li>
                    </ul>
                    <footer class="mt-6 flex items-center justify-between pt-4 text-xs text-muted">
                        <span class="font-mono uppercase tracking-wide">Case study</span>
                        <span class="chip-sm">Coming soon</span>
                    </footer>
                </article>
            </Reveal>
        </div>
    </Section>
</template>
