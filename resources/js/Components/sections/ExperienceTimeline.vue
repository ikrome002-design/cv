<script setup lang="ts">
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { Experience } from '@/types/profile';

interface Props {
    experiences: Experience[];
}

defineProps<Props>();
</script>

<template>
    <Section
        id="experience"
        eyebrow="Career Journey"
        title="Six years of building, leading, and shipping."
        description="From founding technology companies to driving institutional digital transformation."
    >
        <ol class="relative space-y-10 border-l pl-6 sm:pl-8 border-slate-200 dark:border-white/10">
            <Reveal
                v-for="(exp, idx) in experiences"
                :key="exp.id"
                :delay="idx * 80"
                as-child
            >
                <li class="relative">
                    <span
                        class="absolute -left-[31px] top-1.5 inline-flex h-3 w-3 items-center justify-center rounded-full sm:-left-[39px]
                            bg-cyan-600 shadow-[0_0_0_4px_rgba(14,116,144,0.10)]
                            dark:bg-accent dark:shadow-[0_0_0_4px_rgba(34,211,238,0.12)]"
                        aria-hidden="true"
                    />
                    <div class="card-surface flex flex-col gap-1 p-6 sm:p-7">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                            <h3 class="text-lg font-semibold sm:text-xl text-primary">
                                {{ exp.role }}
                            </h3>
                            <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-cyan-700 dark:text-accent-300">
                                {{ exp.period }}
                            </span>
                        </div>
                        <p class="text-sm text-secondary">
                            <span class="font-medium text-primary">{{ exp.company }}</span>
                            <span v-if="exp.location" class="text-muted">
                                · {{ exp.location }}
                            </span>
                        </p>
                        <ul class="mt-4 space-y-2 text-sm text-secondary">
                            <li
                                v-for="(bullet, bidx) in exp.bullets"
                                :key="bidx"
                                class="flex gap-3"
                            >
                                <span
                                    class="mt-2 inline-block h-1 w-1 shrink-0 rounded-full bg-cyan-600/70 dark:bg-accent/70"
                                    aria-hidden="true"
                                />
                                <span>{{ bullet }}</span>
                            </li>
                        </ul>
                    </div>
                </li>
            </Reveal>
        </ol>
    </Section>
</template>
