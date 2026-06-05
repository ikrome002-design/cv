import { onMounted, ref, watch } from 'vue';

type Theme = 'dark' | 'light';

const STORAGE_KEY = 'pn-theme';

const isBrowser = typeof window !== 'undefined';

/**
 * Read the theme that the pre-paint inline script in `app.blade.php` already
 * applied to the <html> element. That script is the source of truth for the
 * initial paint, so this composable just syncs to it.
 */
function readFromRoot(): Theme {
    if (!isBrowser) return 'dark';
    if (document.documentElement.classList.contains('light')) return 'light';
    return 'dark';
}

function getStored(): Theme | null {
    if (!isBrowser) return null;
    try {
        const stored = window.localStorage.getItem(STORAGE_KEY);
        return stored === 'dark' || stored === 'light' ? stored : null;
    } catch {
        return null;
    }
}

function persist(next: Theme): void {
    if (!isBrowser) return;
    try {
        window.localStorage.setItem(STORAGE_KEY, next);
    } catch {
        // localStorage may be unavailable (private mode, disabled cookies).
        // Theme will still apply for the current session.
    }
}

export function useTheme() {
    const theme = ref<Theme>('dark');

    const apply = (next: Theme) => {
        if (!isBrowser) return;
        const root = document.documentElement;
        root.classList.toggle('dark', next === 'dark');
        root.classList.toggle('light', next === 'light');
        root.style.colorScheme = next;
        persist(next);
    };

    onMounted(() => {
        const stored = getStored();
        theme.value = stored ?? readFromRoot();
        apply(theme.value);
    });

    watch(theme, (next) => apply(next));

    const toggle = () => {
        theme.value = theme.value === 'dark' ? 'light' : 'dark';
    };

    return { theme, toggle };
}
