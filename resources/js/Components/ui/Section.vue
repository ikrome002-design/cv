<script setup lang="ts">
interface Props {
    id: string;
    eyebrow?: string;
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <section
        :id="id"
        class="container-page scroll-mt-24 py-20 sm:py-24 lg:py-28"
    >
        <header class="mb-12 max-w-3xl">
            <span v-if="eyebrow" class="eyebrow">
                <span class="h-1 w-1 rounded-full bg-cyan-600 dark:bg-accent"></span>
                {{ eyebrow }}
            </span>
            <h2 class="section-heading mt-4">{{ title }}</h2>
            <p v-if="description" class="section-subheading">
                {{ description }}
            </p>
        </header>
        <slot />
    </section>
</template>
