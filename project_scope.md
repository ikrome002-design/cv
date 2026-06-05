# Paul Nderitu — Personal Website (MVP)

A local-first, polished personal website for **Paul Nderitu** — Founder & Lead Software Architect. Built as a single Laravel monolith that serves an Inertia.js + Vue 3 (TypeScript) frontend on top of database-backed CV content.

## Stack

| Layer        | Choice                                                     |
| ------------ | ---------------------------------------------------------- |
| Backend      | Laravel 11 (PHP 8.2+)                                      |
| Frontend     | Inertia.js + Vue 3 (TypeScript)                            |
| Styling      | Tailwind CSS 3 with custom palette + animations            |
| Bundler      | Vite 5                                                     |
| Database     | SQLite (default) · PostgreSQL via Docker Compose (optional)|
| Auth         | Laravel Sanctum (installed, reserved for future admin)     |
| Future API   | `routes/api.php` is reserved for external REST consumers   |

No jQuery. No Bootstrap. All UI is component-driven Vue.

## Prerequisites

- **PHP 8.2 or newer** with these extensions: `openssl`, `mbstring`, `fileinfo`, `curl`, `intl`, `sodium`, `zip`, `pdo_sqlite`, `sqlite3` (and `pdo_pgsql` if using Postgres).
- **Composer 2.x**.
- **Node 20 LTS or newer** and **npm 10+**.
- (Optional) **Docker Desktop** if you want to run the production-like Postgres profile.

## First-time Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

# SQLite (default) — zero external services required.
touch database/database.sqlite        # macOS/Linux
# or, on Windows PowerShell:
# New-Item -ItemType File -Path database\database.sqlite -Force

php artisan migrate --seed
```

The `migrate --seed` step runs the two seeders shipped with the project:

- `ProfileSeeder` — populates `profiles`, `experiences`, `skill_categories`, `skills`, `education_entries`, and `projects` from Paul's CV.
- `CvAssetSeeder` — registers `storage/app/private/cv/paul-nderitu-cv-2026.pdf` as the current downloadable CV.

## Run Locally

Two processes, two terminals:

```bash
# Terminal 1 — Laravel app
php artisan serve

# Terminal 2 — Vite dev server (HMR for Vue + Tailwind)
npm run dev
```

Open <http://127.0.0.1:8000>.

## Optional: Production-like Postgres

```bash
docker compose up -d postgres
```

Then in `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=paul_site
DB_USERNAME=paul_site
DB_PASSWORD=paul_site_password
```

Re-run `php artisan migrate --seed`.

## "Paul" Digital-Twin Chat (OpenRouter)

A floating chat widget on the home page (`resources/js/Components/chat/ChatWidget.vue`) lets visitors ask questions about Paul's professional background. The implementation is intentionally simple and secure:

- **Server-side only.** The `OPENROUTER_API_KEY` never leaves the backend. The browser hits `POST /chat`; Laravel calls OpenRouter from `App\Services\OpenRouterClient`.
- **Default model:** `openai/gpt-oss-120b` (configurable via `OPENROUTER_MODEL`). On accounts with no paid credit balance, set `OPENROUTER_MODEL=openai/gpt-oss-120b:free` — it's the same 117B MoE model on OpenRouter's free routing.
- **CA bundle on Windows.** Portable/XAMPP PHP often ships without a default trust store, which produces `cURL error 60`. Set `OPENROUTER_CA_BUNDLE` to a `cacert.pem` (e.g. `C:/xampp/apache/bin/curl-ca-bundle.crt`). Linux/macOS can leave it blank.
- **Scope guardrails.** The system prompt is rebuilt from the DB on every request (`App\Support\PaulPersonaPrompt`) and instructs the model to answer ONLY questions about Paul and to politely redirect everything else. There is no other "memory" — conversation history is sent by the client on each turn (last 12 messages, capped at 4000 chars each).
- **Rate limiting.** `throttle:20,1` per IP. Beyond that, the widget surfaces a friendly "slow down" message.
- **UX.** Single in-flight request at a time (Send button disables, typing indicator shows); error states render inline; `Esc` closes the panel; mobile uses a bottom sheet with a backdrop; desktop uses an anchored 26 rem panel.
- **Disabled fallback.** If `OPENROUTER_API_KEY` is missing, `chat.enabled` is false in the Inertia payload and the widget does not render. The endpoint also returns `503` so any direct POSTs fail safely.

## Dark Mode

- `tailwind.config.js` uses `darkMode: 'class'`.
- `resources/views/app.blade.php` ships **no** hardcoded `dark` class on `<html>`. Instead, an inline pre-paint script in `<head>` reads `localStorage['pn-theme']` (falling back to `prefers-color-scheme`) and applies the class before the first paint — this prevents the white→dark flash on hard reloads.
- `resources/js/composables/useTheme.ts` is the single source of truth for runtime toggling. It hydrates from the classList already set by the pre-paint script, watches the reactive `theme`, and persists every change.
- Every component uses paired `light + dark:` variants. Centralized utilities like `.card-surface`, `.btn-primary`, `.btn-ghost`, `.eyebrow`, `.input-field`, `.chip` live in `resources/css/app.css` so component templates stay readable.

## Routes

| Method | Path           | Purpose                                                                                                  |
| ------ | -------------- | -------------------------------------------------------------------------------------------------------- |
| GET    | `/`            | Inertia-rendered single-page CV (Home.vue)                                                               |
| GET    | `/cv`          | Stream the current CV PDF + increment download count                                                     |
| POST   | `/contact`     | Persist a `ContactMessage` (validated)                                                                   |
| POST   | `/chat`        | "Paul" digital twin — proxies to OpenRouter (rate-limited 20/min/IP, CSRF-protected, server-side key)    |
| GET    | `/robots.txt`  | Search engine policy                                                                                     |
| GET    | `/sitemap.xml` | Single-URL sitemap (ready to expand for blog/case studies)                                               |
| GET    | `/up`          | Laravel health endpoint                                                                                  |

## Tests

```bash
php artisan test
```

21 feature tests cover home rendering, CV download (happy path + 2 failure cases), contact form (valid + 3 validation cases), robots.txt/sitemap.xml, page-view tracking, and the `/chat` endpoint (system-prompt scoping, history forwarding, missing-key/upstream-failure/empty-content failure modes, validation, and the Inertia-shared `chat` props). The chat tests use `Http::fake()` so the suite never hits OpenRouter.

```bash
npm run type-check   # vue-tsc
npm run build        # production Vite build
```

## Manual Smoke Checklist

After `php artisan serve` + `npm run dev`, verify on the live page at `/`:

- [ ] Hero renders Paul's name, title, tagline, and portrait with cyan glow.
- [ ] **Desktop (≥1024px)**: hero is two-column (text left, portrait right).
- [ ] **Tablet (≥640px)**: layout stays readable; nav links visible.
- [ ] **Mobile (<640px)**: nav collapses to a hamburger; portrait stacks above text.
- [ ] Dark/Light toggle (top-right button) flips both `<html class="dark|light">` and `localStorage['pn-theme']` and survives a hard refresh (an inline pre-paint script in `app.blade.php` re-applies the saved theme before the first paint, so there is no FOUC).
- [ ] **"Paul" chat widget** (bottom-right floating button) — opens a popup, sends a question, and gets a reply from OpenRouter; off-topic prompts get politely redirected; the Send button is disabled while a request is in flight (prevents duplicate submissions).
- [ ] Scroll-triggered reveals fire smoothly on Experience, Skills, Education, Portfolio, Contact.
- [ ] `Download CV` button streams `Paul_Nderitu_CV.pdf` and `cv_assets.download_count` increments (`php artisan tinker --execute="echo App\Models\CvAsset::current()->first()->download_count;"`).
- [ ] Contact form validation: empty submission shows three inline errors.
- [ ] Contact form happy path: stores a row in `contact_messages` and shows the success banner.
- [ ] `/robots.txt` and `/sitemap.xml` respond with the expected MIME types.
- [ ] `prefers-reduced-motion: reduce` (DevTools → Rendering → Emulate CSS media) disables animations.

## Project Layout

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ChatController.php
│   │   ├── ContactController.php
│   │   ├── CvDownloadController.php
│   │   └── PublicSiteController.php
│   ├── Middleware/
│   │   ├── HandleInertiaRequests.php
│   │   └── TrackPageView.php
│   └── Requests/
│       ├── ChatRequest.php
│       └── StoreContactMessageRequest.php
├── Models/                          # ContactMessage, CvAsset, EducationEntry, Experience,
│                                    # PageView, Profile, Project, Skill, SkillCategory
├── Services/
│   └── OpenRouterClient.php         # Server-side wrapper around OpenRouter chat completions
└── Support/
    ├── PaulPersonaPrompt.php        # Rebuilds the chat system prompt from the DB
    └── ProfilePayload.php           # Single source of truth for Inertia data

database/
├── migrations/
│   └── 2026_05_22_140001_create_profiles_table.php  ... (9 tables)
└── seeders/
    ├── CvAssetSeeder.php
    ├── DatabaseSeeder.php
    └── ProfileSeeder.php

resources/
├── css/app.css
├── js/
│   ├── app.ts
│   ├── bootstrap.ts
│   ├── Components/
│   │   ├── chat/          # ChatWidget.vue (floating "Paul" popup)
│   │   ├── sections/      # Hero, About, Experience, Skills, Education, Portfolio, Contact, Footer
│   │   └── ui/            # NavBar, Section, Reveal, ThemeToggle
│   ├── composables/useTheme.ts
│   ├── Pages/Home.vue
│   └── types/profile.ts   # End-to-end TypeScript shape
└── views/app.blade.php

routes/
├── api.php   # Reserved for future REST surface
└── web.php

tests/Feature/
├── ChatEndpointTest.php
├── ContactSubmissionTest.php
├── CvDownloadTest.php
└── HomePageTest.php
```

## What's Scaffolded but Not Built (by design)

These are explicit MVP non-goals — the database, routes, or files are in place so the feature can be added without restructuring.

- **Admin dashboard** — Sanctum is installed; `routes/api.php` is reserved; no admin UI yet.
- **Blog / thought leadership** — not modelled; add a `posts` table + admin CRUD when ready.
- **Case study pages** — `projects` is in place; only the placeholder grid is rendered.
- **Testimonials** — not modelled.
- **Email delivery for the contact form** — messages persist to `contact_messages`. To enable email, dispatch a `Mailable` from `ContactController::store`.
- **CV upload UI** — `cv_assets` versioning schema is in place; new versions are added via seeder or `artisan tinker` for now.
- **Analytics dashboard** — `page_views` are captured by the `TrackPageView` middleware; no chart UI yet.

## Updating Paul's CV Content

All CV-driven content lives in the database. The fastest path during MVP:

1. Edit `database/seeders/ProfileSeeder.php`.
2. Run `php artisan db:seed --class=ProfileSeeder` (the seeder uses `updateOrCreate`, so it's idempotent).

Future admin UI will perform the same writes via Eloquent.

## Replacing the CV PDF

1. Drop the new PDF into `storage/app/private/cv/`.
2. Update `CvAssetSeeder.php` with the new filename + `version_label`.
3. Run `php artisan db:seed --class=CvAssetSeeder`. Older rows have `is_current` flipped off automatically.

## License

Source code is for Paul Nderitu's personal use. CV content and the portrait are Paul's personal property.
