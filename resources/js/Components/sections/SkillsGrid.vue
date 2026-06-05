<script setup lang="ts">
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { SkillGroup } from '@/types/profile';

interface Props {
    groups: SkillGroup[];
}

defineProps<Props>();
</script>

<template>
    <Section
        id="skills"
        eyebrow="Skills & Stack"
        title="Full-spectrum technical and product capabilities."
        description="Architecture and engineering depth paired with product strategy, cloud, AI, and leadership."
    >
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <Reveal
                v-for="(group, idx) in groups"
                :key="group.id"
                :delay="idx * 60"
            >
                <article class="card-surface h-full p-6">
                    <header class="flex items-center gap-3">
                        <span
                            class="inline-flex h-7 w-7 items-center justify-center rounded-md font-mono text-[10px] uppercase
                                border border-cyan-200 bg-cyan-50 text-cyan-700
                                dark:border-accent/30 dark:bg-accent/10 dark:text-accent-300"
                        >
                            {{ String(idx + 1).padStart(2, '0') }}
                        </span>
                        <h3 class="text-base font-semibold text-primary">
                            {{ group.name }}
                        </h3>
                    </header>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        <li
                            v-for="skill in group.skills"
                            :key="skill.id"
                            class="chip"
                        >
                            {{ skill.name }}
                        </li>
                    </ul>
                </article>
            </Reveal>
        </div>
    </Section>
</template>
