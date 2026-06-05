<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import ThemeToggle from './ThemeToggle.vue';

interface Props {
    name: string;
    cvUrl: string | null;
}

defineProps<Props>();

const links = [
    { href: '#about', label: 'About' },
    { href: '#experience', label: 'Experience' },
    { href: '#skills', label: 'Skills' },
    { href: '#education', label: 'Education' },
    { href: '#portfolio', label: 'Portfolio' },
    { href: '#contact', label: 'Contact' },
];

const scrolled = ref(false);
const mobileOpen = ref(false);

const onScroll = () => {
    scrolled.value = window.scrollY > 12;
};

const closeMobile = () => {
    mobileOpen.value = false;
};

onMounted(() => {
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});

onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <header
        class="fixed inset-x-0 top-0 z-40 transition-colors duration-300"
        :class="
            scrolled
                ? 'border-b border-slate-200 bg-white/80 backdrop-blur-md dark:border-white/5 dark:bg-ink-deep/80'
                : 'border-b border-transparent bg-transparent'
        "
    >
        <div class="container-page flex h-16 items-center justify-between">
            <a
                href="#hero"
                class="group inline-flex items-center gap-2 font-semibold tracking-tight text-slate-900 dark:text-white"
            >
                <span
                    class="inline-flex h-7 w-7 items-center justify-center rounded-md font-mono text-[11px] uppercase transition
                        border border-cyan-300 bg-cyan-50 text-cyan-700 group-hover:border-cyan-400 group-hover:text-cyan-800
                        dark:border-accent/40 dark:bg-accent/10 dark:text-accent-300 dark:group-hover:border-accent/70 dark:group-hover:text-accent-200"
                >
                    PN
                </span>
                <span class="hidden sm:inline">{{ name }}</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    class="rounded-full px-3 py-1.5 text-sm transition
                        text-slate-600 hover:bg-slate-100 hover:text-slate-900
                        dark:text-slate-300 dark:hover:bg-white/[0.04] dark:hover:text-white"
                >
                    {{ link.label }}
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <a
                    v-if="cvUrl"
                    :href="cvUrl"
                    class="btn-primary hidden text-xs sm:inline-flex"
                >
                    Download CV
                </a>
                <ThemeToggle />
                <button
                    type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full transition md:hidden
                        border border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900
                        dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-300 dark:hover:border-white/20 dark:hover:text-white"
                    :aria-label="mobileOpen ? 'Close menu' : 'Open menu'"
                    :aria-expanded="mobileOpen"
                    @click="mobileOpen = !mobileOpen"
                >
                    <svg
                        v-if="!mobileOpen"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.6"
                        class="h-4 w-4"
                    >
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                    </svg>
                    <svg
                        v-else
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.6"
                        class="h-4 w-4"
                    >
                        <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </div>

        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="mobileOpen"
                class="border-b backdrop-blur md:hidden
                    border-slate-200 bg-white/95
                    dark:border-white/5 dark:bg-ink-deep/95"
            >
                <nav class="container-page flex flex-col gap-1 py-4">
                    <a
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        class="rounded-lg px-3 py-2 text-sm transition
                            text-slate-700 hover:bg-slate-100 hover:text-slate-900
                            dark:text-slate-200 dark:hover:bg-white/[0.05] dark:hover:text-white"
                        @click="closeMobile"
                    >
                        {{ link.label }}
                    </a>
                    <a
                        v-if="cvUrl"
                        :href="cvUrl"
                        class="btn-primary mt-3 justify-center"
                        @click="closeMobile"
                    >
                        Download CV
                    </a>
                </nav>
            </div>
        </transition>
    </header>
</template>
