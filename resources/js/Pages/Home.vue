<script setup lang="ts">
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';

import NavBar from '@/Components/ui/NavBar.vue';
import HeroSection from '@/Components/sections/HeroSection.vue';
import AboutSection from '@/Components/sections/AboutSection.vue';
import ExperienceTimeline from '@/Components/sections/ExperienceTimeline.vue';
import SkillsGrid from '@/Components/sections/SkillsGrid.vue';
import EducationSection from '@/Components/sections/EducationSection.vue';
import PortfolioSection from '@/Components/sections/PortfolioSection.vue';
import ContactSection from '@/Components/sections/ContactSection.vue';
import FooterSection from '@/Components/sections/FooterSection.vue';
import ChatWidget from '@/Components/chat/ChatWidget.vue';

import type { HomePageProps } from '@/types/profile';

const props = defineProps<HomePageProps>();

const pageTitle = computed(
    () => `${props.profile.name} — ${props.profile.title.split('|')[0].trim()}`,
);

const pageDescription = computed(() =>
    (props.profile.tagline ?? props.profile.summary).slice(0, 200),
);

const ogImage = computed(
    () => props.profile.og_image_path ?? props.profile.avatar_path ?? null,
);
</script>

<template>
    <Head>
        <title>{{ pageTitle }}</title>
        <meta name="description" :content="pageDescription" />
        <meta name="author" :content="profile.name" />
        <meta property="og:type" content="profile" />
        <meta property="og:title" :content="pageTitle" />
        <meta property="og:description" :content="pageDescription" />
        <meta v-if="ogImage" property="og:image" :content="ogImage" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="pageTitle" />
        <meta name="twitter:description" :content="pageDescription" />
        <meta v-if="ogImage" name="twitter:image" :content="ogImage" />
    </Head>

    <NavBar :name="profile.name" :cv-url="cv?.download_url ?? null" />

    <main class="relative">
        <HeroSection :profile="profile" :cv="cv" />
        <AboutSection :profile="profile" />
        <ExperienceTimeline :experiences="experiences" />
        <SkillsGrid :groups="skill_groups" />
        <EducationSection :entries="education" />
        <PortfolioSection :projects="projects" />
        <ContactSection :profile="profile" />
    </main>

    <FooterSection :profile="profile" />

    <ChatWidget :avatar-url="profile.avatar_path" :profile-name="profile.name" />
</template>
