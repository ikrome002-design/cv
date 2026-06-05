<script setup lang="ts">
import type { Profile } from '@/types/profile';

interface Props {
    profile: Profile;
}

defineProps<Props>();

const year = new Date().getFullYear();
</script>

<template>
    <footer class="border-t border-slate-200 bg-white/80 dark:border-white/5 dark:bg-ink-deep/80">
        <div
            class="container-page flex flex-col items-start justify-between gap-6 py-12 sm:flex-row sm:items-center"
        >
            <div>
                <p class="label-mono">Built locally · Laravel + Inertia + Vue 3</p>
                <p class="mt-2 text-sm text-muted">
                    &copy; {{ year }} {{ profile.name }}. All rights reserved.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
                <a
                    v-if="profile.email"
                    :href="`mailto:${profile.email}`"
                    class="link-accent"
                >
                    {{ profile.email }}
                </a>
                <span v-if="profile.email && profile.location" aria-hidden="true">·</span>
                <span v-if="profile.location">{{ profile.location }}</span>
            </div>
        </div>
    </footer>
</template>
