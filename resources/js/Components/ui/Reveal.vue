<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue';

interface Props {
    /** Delay in ms before the fade-in begins after intersection. */
    delay?: number;
    /** Root-margin tweak for IntersectionObserver. */
    rootMargin?: string;
    /** Disable the reveal animation entirely (renders content immediately). */
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    delay: 0,
    rootMargin: '0px 0px -10% 0px',
    disabled: false,
});

const root = ref<HTMLElement | null>(null);
const visible = ref(false);
let observer: IntersectionObserver | null = null;

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

onMounted(() => {
    if (props.disabled || prefersReducedMotion() || !root.value) {
        visible.value = true;
        return;
    }
    observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                setTimeout(() => (visible.value = true), props.delay);
                observer?.disconnect();
            }
        },
        { rootMargin: props.rootMargin, threshold: 0.05 },
    );
    observer.observe(root.value);
});

onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <div
        ref="root"
        class="transition-all duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
        :class="
            visible
                ? 'translate-y-0 opacity-100'
                : 'translate-y-3 opacity-0'
        "
    >
        <slot />
    </div>
</template>
