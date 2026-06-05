<script setup lang="ts">
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { EducationItem } from '@/types/profile';

interface Props {
    entries: EducationItem[];
}

defineProps<Props>();
</script>

<template>
    <Section
        id="education"
        eyebrow="Education & Training"
        title="Continuous learning across cloud, AI, design, and business."
        description="Formal training spanning a decade — from business management to AI computing."
    >
        <div class="grid gap-4 sm:grid-cols-2">
            <Reveal
                v-for="(entry, idx) in entries"
                :key="entry.id"
                :delay="idx * 50"
            >
                <article class="card-surface flex h-full flex-col p-5">
                    <header class="flex items-baseline justify-between gap-3">
                        <h3 class="text-base font-semibold text-primary">
                            {{ entry.title }}
                        </h3>
                        <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-cyan-700 dark:text-accent-300">
                            {{ entry.year }}
                        </span>
                    </header>
                    <p v-if="entry.institution" class="mt-1 text-sm text-muted">
                        {{ entry.institution }}
                    </p>
                    <p v-if="entry.description" class="mt-3 text-sm text-secondary">
                        {{ entry.description }}
                    </p>
                </article>
            </Reveal>
        </div>
    </Section>
</template>
