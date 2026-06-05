<script setup lang="ts">
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { Profile } from '@/types/profile';

interface Props {
    profile: Profile;
}

const props = defineProps<Props>();

const paragraphs = props.profile.summary
    .split(/\n\s*\n/)
    .map((p) => p.trim())
    .filter(Boolean);
</script>

<template>
    <Section
        id="about"
        eyebrow="About"
        title="Engineering products that make organizations measurably better."
        description="Software architecture, cloud computing, and SaaS strategy in service of operational impact."
    >
        <Reveal>
            <div class="grid gap-12 lg:grid-cols-[2fr_1fr]">
                <div class="space-y-5 text-base leading-relaxed text-secondary sm:text-lg">
                    <p v-for="(p, i) in paragraphs" :key="i">{{ p }}</p>
                </div>
                <aside class="card-surface space-y-6 p-6 sm:p-7">
                    <div>
                        <p class="label-mono">Companies founded</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li>
                                <span class="font-semibold text-primary">Citrus Labs Limited</span>
                                <span class="block text-muted">Enterprise B2B SaaS · 2020</span>
                            </li>
                            <li>
                                <span class="font-semibold text-primary">Glasoft Limited</span>
                                <span class="block text-muted">B2B software & digital solutions · 2018</span>
                            </li>
                        </ul>
                    </div>
                    <div v-if="profile.socials.length">
                        <p class="label-mono">Memberships</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li v-for="(s, i) in profile.socials" :key="i">
                                <a :href="s.url" target="_blank" rel="noopener" class="link-accent">
                                    {{ s.label }}
                                </a>
                                <span v-if="s.description" class="block text-muted">
                                    {{ s.description }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        </Reveal>
    </Section>
</template>
