<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Section from '@/Components/ui/Section.vue';
import Reveal from '@/Components/ui/Reveal.vue';
import type { Profile, SharedAppProps } from '@/types/profile';

interface Props {
    profile: Profile;
}

defineProps<Props>();

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const submitted = ref(false);

const page = usePage<SharedAppProps>();

const flashStatus = computed(() => page.props.flash?.contact_status ?? null);

watch(flashStatus, (status) => {
    if (status === 'sent') {
        submitted.value = true;
        form.reset();
    }
});

const submit = () => {
    submitted.value = false;
    form.post('/contact', {
        preserveScroll: true,
        onError: () => {
            submitted.value = false;
        },
    });
};
</script>

<template>
    <Section
        id="contact"
        eyebrow="Get in Touch"
        title="Let's build something that compounds."
        description="Project enquiries, founder conversations, recruiter outreach — drop a note."
    >
        <Reveal>
            <div class="grid gap-10 lg:grid-cols-[1fr_1.2fr]">
                <aside class="space-y-6">
                    <div class="card-surface p-6">
                        <p class="label-mono">Direct</p>
                        <p class="mt-3 text-sm text-secondary">
                            For the fastest reply, email is best.
                        </p>
                        <a
                            :href="`mailto:${profile.email}`"
                            class="mt-4 block text-lg font-semibold text-primary hover:text-cyan-700 dark:hover:text-accent-300"
                        >
                            {{ profile.email }}
                        </a>
                        <p v-if="profile.phone" class="mt-3 text-sm text-muted">
                            <span class="label-mono">Phone</span>
                            <span class="ml-2">{{ profile.phone }}</span>
                        </p>
                        <p v-if="profile.location" class="mt-2 text-sm text-muted">
                            <span class="label-mono">Based in</span>
                            <span class="ml-2">{{ profile.location }}</span>
                        </p>
                    </div>
                </aside>

                <form
                    class="card-surface space-y-5 p-6 sm:p-8"
                    novalidate
                    @submit.prevent="submit"
                >
                    <div
                        v-if="submitted"
                        class="rounded-xl px-4 py-3 text-sm
                            border border-cyan-200 bg-cyan-50 text-cyan-800
                            dark:border-accent/30 dark:bg-accent/10 dark:text-accent-200"
                        role="status"
                    >
                        Thanks — your message is saved. Paul will respond by email shortly.
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm">
                            <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-muted">Name</span>
                            <input
                                v-model="form.name"
                                type="text"
                                name="name"
                                autocomplete="name"
                                required
                                class="input-field mt-2"
                                placeholder="Your name"
                            />
                            <span v-if="form.errors.name" class="mt-1 block text-xs text-rose-600 dark:text-rose-300">
                                {{ form.errors.name }}
                            </span>
                        </label>
                        <label class="block text-sm">
                            <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-muted">Email</span>
                            <input
                                v-model="form.email"
                                type="email"
                                name="email"
                                autocomplete="email"
                                required
                                class="input-field mt-2"
                                placeholder="you@company.com"
                            />
                            <span v-if="form.errors.email" class="mt-1 block text-xs text-rose-600 dark:text-rose-300">
                                {{ form.errors.email }}
                            </span>
                        </label>
                    </div>

                    <label class="block text-sm">
                        <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-muted">Subject</span>
                        <input
                            v-model="form.subject"
                            type="text"
                            name="subject"
                            class="input-field mt-2"
                            placeholder="What is this about? (optional)"
                        />
                        <span v-if="form.errors.subject" class="mt-1 block text-xs text-rose-600 dark:text-rose-300">
                            {{ form.errors.subject }}
                        </span>
                    </label>

                    <label class="block text-sm">
                        <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-muted">Message</span>
                        <textarea
                            v-model="form.message"
                            name="message"
                            rows="5"
                            required
                            class="input-field mt-2"
                            placeholder="Tell me about the project, role, or idea..."
                        />
                        <span v-if="form.errors.message" class="mt-1 block text-xs text-rose-600 dark:text-rose-300">
                            {{ form.errors.message }}
                        </span>
                    </label>

                    <div class="flex items-center justify-between gap-4">
                        <p class="text-xs text-faint">Your message is stored privately. No spam.</p>
                        <button type="submit" class="btn-primary" :disabled="form.processing">
                            <span v-if="form.processing">Sending…</span>
                            <span v-else>Send message</span>
                        </button>
                    </div>
                </form>
            </div>
        </Reveal>
    </Section>
</template>
