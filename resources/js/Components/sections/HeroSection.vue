<script setup lang="ts">
import type { CvMeta, Profile } from '@/types/profile';

interface Props {
    profile: Profile;
    cv: CvMeta | null;
}

defineProps<Props>();
</script>

<template>
    <section
        id="hero"
        class="relative isolate overflow-hidden pb-24 pt-32 sm:pt-36 lg:pb-32 lg:pt-44
            bg-slate-50 dark:bg-ink-deep"
    >
        <div
            class="pointer-events-none absolute inset-0 -z-10 opacity-60 dark:bg-hero-radial dark:opacity-90"
            :style="{
                backgroundImage:
                    'radial-gradient(ellipse 70% 50% at 70% 20%, rgba(34,211,238,0.10), transparent 60%), radial-gradient(ellipse 60% 50% at 20% 80%, rgba(99,102,241,0.10), transparent 60%)',
            }"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute inset-0 -z-10 bg-grid-faint bg-grid-32 opacity-40 dark:opacity-30 [mask-image:radial-gradient(ellipse_at_center,black_0%,transparent_70%)]"
            aria-hidden="true"
        />

        <div class="container-page">
            <div
                class="grid items-center gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16"
            >
                <div class="order-2 lg:order-1">
                    <span class="eyebrow">
                        <span class="h-1 w-1 rounded-full bg-cyan-600 dark:bg-accent"></span>
                        Founder · Lead Software Architect
                    </span>

                    <h1
                        class="mt-6 text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl text-primary"
                    >
                        {{ profile.name }}
                    </h1>

                    <p class="mt-3 font-mono text-sm tracking-wide sm:text-base text-cyan-700 dark:text-accent-300">
                        {{ profile.title }}
                    </p>

                    <p
                        v-if="profile.tagline"
                        class="mt-6 max-w-xl text-lg leading-relaxed text-slate-700 dark:text-slate-300"
                    >
                        {{ profile.tagline }}
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-3">
                        <a
                            v-if="cv"
                            :href="cv.download_url"
                            class="btn-primary"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="h-4 w-4"
                            >
                                <path d="M12 5v10M7 12l5 5 5-5M5 21h14" />
                            </svg>
                            Download CV
                        </a>
                        <a href="#contact" class="btn-ghost">
                            Get in touch
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="h-4 w-4"
                            >
                                <path d="M5 12h14M13 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <dl
                        class="mt-12 grid grid-cols-2 gap-x-8 gap-y-6 pt-8 sm:grid-cols-3
                            border-t border-slate-200 dark:border-white/5"
                    >
                        <div>
                            <dt class="label-mono">Based in</dt>
                            <dd class="mt-1 text-sm text-secondary">
                                {{ profile.location ?? '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="label-mono">Email</dt>
                            <dd class="mt-1 text-sm">
                                <a :href="`mailto:${profile.email}`" class="link-accent">
                                    {{ profile.email }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="label-mono">Focus</dt>
                            <dd class="mt-1 text-sm text-secondary">
                                Enterprise B2B SaaS
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="relative mx-auto aspect-square w-full max-w-md">
                        <div
                            class="absolute -inset-6 rounded-full opacity-30 blur-3xl dark:opacity-40
                                bg-gradient-to-tr from-cyan-400/40 via-indigo-400/20 to-fuchsia-400/30
                                dark:from-accent/40 dark:via-indigo-500/20 dark:to-fuchsia-500/30"
                            aria-hidden="true"
                        ></div>
                        <div
                            class="relative h-full w-full overflow-hidden rounded-3xl
                                border border-slate-200 bg-white shadow-xl
                                dark:border-white/10 dark:bg-ink-soft dark:shadow-glow-accent"
                        >
                            <img
                                v-if="profile.avatar_path"
                                :src="profile.avatar_path"
                                :alt="`Portrait of ${profile.name}`"
                                width="1024"
                                height="1024"
                                loading="eager"
                                decoding="async"
                                class="h-full w-full object-cover"
                            />
                            <div
                                class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset
                                    ring-cyan-500/10 dark:ring-accent/20"
                                aria-hidden="true"
                            />
                        </div>
                        <div
                            class="absolute -bottom-3 left-1/2 hidden -translate-x-1/2 rounded-full px-4 py-1.5 font-mono text-[11px] uppercase tracking-[0.18em] backdrop-blur sm:block
                                border border-slate-200 bg-white/90 text-slate-600
                                dark:border-white/10 dark:bg-ink-deep/80 dark:text-slate-300"
                        >
                            Nairobi · Kenya
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
