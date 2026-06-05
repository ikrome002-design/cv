<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { ChatMessage, SharedAppProps } from '@/types/profile';

interface Props {
    avatarUrl?: string | null;
    profileName: string;
}

const props = defineProps<Props>();

const page = usePage<SharedAppProps>();

const enabled = computed(() => page.props.chat?.enabled === true);
const endpoint = computed(() => page.props.chat?.endpoint ?? '/chat');

const open = ref(false);
const isSending = ref(false);
const error = ref<string | null>(null);
const input = ref('');
const messages = ref<ChatMessage[]>([]);
const scroller = ref<HTMLDivElement | null>(null);
const inputRef = ref<HTMLTextAreaElement | null>(null);

const greeting = computed<ChatMessage>(() => ({
    role: 'assistant',
    content: `Hi — I'm Paul, a digital twin trained on ${props.profileName}'s professional background. Ask me about his experience, skills, projects, or how to get in touch.`,
}));

const visibleMessages = computed<ChatMessage[]>(() => [greeting.value, ...messages.value]);

const canSend = computed(
    () => enabled.value && input.value.trim().length > 0 && !isSending.value,
);

const getCsrf = (): string => {
    if (typeof document === 'undefined') return '';
    const el = document.querySelector('meta[name="csrf-token"]');
    if (el) return el.getAttribute('content') ?? '';
    const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
};

const scrollToEnd = async () => {
    await nextTick();
    if (scroller.value) {
        scroller.value.scrollTop = scroller.value.scrollHeight;
    }
};

const sendMessage = async () => {
    if (!canSend.value) return;

    const userText = input.value.trim();
    input.value = '';
    error.value = null;

    const history = messages.value.slice(-12).map((m) => ({
        role: m.role,
        content: m.content,
    }));

    messages.value.push({ role: 'user', content: userText });
    isSending.value = true;
    await scrollToEnd();

    try {
        const res = await fetch(endpoint.value, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-XSRF-TOKEN': getCsrf(),
            },
            credentials: 'same-origin',
            body: JSON.stringify({ message: userText, history }),
        });

        if (!res.ok) {
            let detail = '';
            try {
                const body = await res.json();
                detail =
                    body.error ||
                    body.message ||
                    (body.errors
                        ? Object.values(body.errors as Record<string, string[]>).flat().join(' ')
                        : '');
            } catch {
                detail = '';
            }
            if (res.status === 429) {
                throw new Error('You\'re sending messages a bit fast. Please wait a moment and try again.');
            }
            throw new Error(detail || `Request failed (HTTP ${res.status}).`);
        }

        const data = (await res.json()) as { reply?: string };
        if (!data.reply) {
            throw new Error('The assistant did not return a message.');
        }
        messages.value.push({ role: 'assistant', content: data.reply });
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Something went wrong. Please try again.';
    } finally {
        isSending.value = false;
        await scrollToEnd();
    }
};

const handleKeydown = (event: KeyboardEvent) => {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
};

const toggle = async () => {
    open.value = !open.value;
    if (open.value) {
        await nextTick();
        inputRef.value?.focus();
        await scrollToEnd();
    }
};

const close = () => {
    open.value = false;
};

const onEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape' && open.value) close();
};

watch(messages, () => scrollToEnd(), { deep: true });

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('keydown', onEscape);
    }
});

onBeforeUnmount(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('keydown', onEscape);
    }
});
</script>

<template>
    <div v-if="enabled" class="pointer-events-none fixed inset-0 z-50">
        <!-- Launcher button -->
        <button
            type="button"
            class="pointer-events-auto fixed bottom-5 right-5 inline-flex h-14 w-14 items-center justify-center rounded-full font-semibold transition
                bg-accent text-ink-deep shadow-lg shadow-accent/30 hover:scale-105 hover:shadow-accent/40
                dark:shadow-accent/40
                focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent
                sm:bottom-6 sm:right-6"
            :class="open ? 'opacity-0 pointer-events-none' : ''"
            :aria-label="`Open chat with Paul`"
            @click="toggle"
        >
            <span
                class="absolute inline-flex h-14 w-14 animate-pulse-ring rounded-full"
                aria-hidden="true"
            />
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="h-6 w-6"
            >
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
            </svg>
        </button>

        <!-- Backdrop (mobile only) -->
        <transition
            enter-active-class="transition-opacity duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="open"
                class="pointer-events-auto fixed inset-0 bg-slate-900/40 backdrop-blur-sm sm:hidden dark:bg-black/60"
                @click="close"
            />
        </transition>

        <!-- Panel -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-4 opacity-0 sm:translate-y-2"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-2 opacity-0"
        >
            <section
                v-if="open"
                role="dialog"
                aria-modal="false"
                aria-labelledby="chat-paul-title"
                class="pointer-events-auto fixed inset-x-0 bottom-0 z-50 flex flex-col overflow-hidden shadow-2xl
                    border border-slate-200 bg-white text-slate-900
                    dark:border-white/10 dark:bg-ink-soft dark:text-slate-100
                    sm:bottom-6 sm:right-6 sm:inset-x-auto sm:w-[26rem] sm:rounded-2xl
                    max-h-[85vh] sm:max-h-[36rem]"
            >
                <!-- Header -->
                <header
                    class="flex items-center justify-between gap-3 border-b px-4 py-3
                        border-slate-200 bg-white
                        dark:border-white/10 dark:bg-ink-deep/80"
                >
                    <div class="flex items-center gap-3">
                        <span
                            class="relative inline-flex h-9 w-9 items-center justify-center overflow-hidden rounded-full
                                border border-slate-200 bg-slate-100
                                dark:border-white/10 dark:bg-white/[0.05]"
                        >
                            <img
                                v-if="avatarUrl"
                                :src="avatarUrl"
                                :alt="`Portrait of ${profileName}`"
                                class="h-full w-full object-cover"
                                width="36"
                                height="36"
                                loading="lazy"
                            />
                            <span
                                class="absolute -bottom-0 -right-0 inline-block h-2.5 w-2.5 rounded-full
                                    bg-emerald-500 ring-2 ring-white dark:ring-ink-soft"
                                aria-label="Online"
                            />
                        </span>
                        <div>
                            <h2 id="chat-paul-title" class="text-sm font-semibold">
                                Chat with Paul
                            </h2>
                            <p class="text-[11px] font-mono uppercase tracking-[0.18em] text-muted">
                                Digital twin · {{ profileName }}
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full transition
                            text-slate-500 hover:bg-slate-100 hover:text-slate-900
                            dark:text-slate-400 dark:hover:bg-white/[0.06] dark:hover:text-white"
                        aria-label="Close chat"
                        @click="close"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            class="h-4 w-4"
                        >
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                        </svg>
                    </button>
                </header>

                <!-- Messages -->
                <div
                    ref="scroller"
                    class="flex-1 space-y-3 overflow-y-auto px-4 py-4 text-sm
                        bg-slate-50 dark:bg-ink-deep/40"
                >
                    <div
                        v-for="(m, i) in visibleMessages"
                        :key="i"
                        class="flex"
                        :class="m.role === 'user' ? 'justify-end' : 'justify-start'"
                    >
                        <div
                            class="max-w-[85%] whitespace-pre-wrap break-words rounded-2xl px-3.5 py-2.5 leading-relaxed shadow-sm"
                            :class="
                                m.role === 'user'
                                    ? 'bg-accent text-ink-deep rounded-br-sm'
                                    : 'border border-slate-200 bg-white text-slate-800 rounded-bl-sm dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-100'
                            "
                        >
                            {{ m.content }}
                        </div>
                    </div>
                    <div v-if="isSending" class="flex justify-start">
                        <div
                            class="inline-flex items-center gap-1 rounded-2xl rounded-bl-sm px-3.5 py-2.5
                                border border-slate-200 bg-white
                                dark:border-white/10 dark:bg-white/[0.04]"
                            aria-live="polite"
                            aria-label="Paul is typing"
                        >
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400 dark:bg-slate-300 [animation-delay:-0.2s]" />
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400 dark:bg-slate-300 [animation-delay:-0.1s]" />
                            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400 dark:bg-slate-300" />
                        </div>
                    </div>
                </div>

                <!-- Error -->
                <p
                    v-if="error"
                    role="alert"
                    class="border-t px-4 py-2 text-xs
                        border-rose-200 bg-rose-50 text-rose-700
                        dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200"
                >
                    {{ error }}
                </p>

                <!-- Composer -->
                <form
                    class="flex items-end gap-2 border-t px-3 py-3
                        border-slate-200 bg-white
                        dark:border-white/10 dark:bg-ink-soft"
                    @submit.prevent="sendMessage"
                >
                    <label class="sr-only" for="paul-chat-input">Message Paul</label>
                    <textarea
                        id="paul-chat-input"
                        ref="inputRef"
                        v-model="input"
                        rows="1"
                        :disabled="isSending"
                        placeholder="Ask about Paul's experience, skills, projects…"
                        class="input-field max-h-32 resize-none py-2 text-sm"
                        @keydown="handleKeydown"
                    />
                    <button
                        type="submit"
                        class="btn-primary h-10 shrink-0 px-4 text-xs"
                        :disabled="!canSend"
                        :aria-disabled="!canSend"
                    >
                        <svg
                            v-if="!isSending"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="h-4 w-4"
                        >
                            <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                        </svg>
                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4 animate-spin"
                        >
                            <path
                                d="M21 12a9 9 0 1 1-6.219-8.56"
                                stroke-linecap="round"
                            />
                        </svg>
                        <span class="sr-only">Send</span>
                    </button>
                </form>
            </section>
        </transition>
    </div>
</template>
