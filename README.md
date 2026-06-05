# Paul

Paul is a developer curriculum vitae website for **Paul Nderitu**, Founder & Lead Software Architect.

The project is a polished, local-first MVP personal website built as a Laravel monolith serving an Inertia.js + Vue 3 frontend. It presents Paul’s professional profile, career journey, skills, education, project placeholders, downloadable CV, contact form, dark/light mode, and an OpenRouter-powered Digital Twin chat that answers questions about Paul’s professional background.

## Short Description

A Laravel 11, Inertia.js, Vue 3, TypeScript, and Tailwind CSS developer CV website for Paul Nderitu, featuring a dynamic CV profile, downloadable CV, contact form, dark mode, and OpenRouter-powered Digital Twin chat.

## Project Status

This project is an **MVP**.

It is designed to be clean, scalable, and ready for future expansion, but it is not intended to be a full personal-brand SaaS platform yet.

The current MVP focuses on:

- Presenting Paul’s CV professionally
- Running locally during development
- Using a modern Laravel + Vue stack
- Keeping the frontend component-driven
- Avoiding outdated frontend patterns such as jQuery
- Supporting future dynamic features without major restructuring

## Features

### Current MVP Features

- Professional single-page CV website
- Founder & Lead Software Architect positioning
- Database-backed profile/CV content
- Career journey / experience section
- Skills and technology stack section
- Education section
- Portfolio/project placeholder section
- Downloadable CV
- Contact form with validation
- Contact message persistence
- Dark/light mode toggle
- Theme persistence through localStorage
- Responsive design for desktop, tablet, and mobile
- Scroll-triggered UI animations
- SEO-ready `robots.txt`
- SEO-ready `sitemap.xml`
- OpenRouter-powered Digital Twin chat
- Server-side AI API handling
- Laravel feature tests
- TypeScript checking
- Production frontend build support

### Digital Twin Chat

The website includes a floating chat widget called **Paul**.

Visitors can ask career-related questions such as:

- What is Paul’s professional background?
- What technologies does Paul work with?
- What kind of roles is Paul suited for?
- Summarize Paul’s career journey.
- What makes Paul a strong software architect?

The Digital Twin is scoped to Paul’s professional background and should politely redirect unrelated questions.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 11 |
| PHP Version | PHP 8.2+ |
| Frontend | Inertia.js + Vue 3 |
| Frontend Language | TypeScript |
| Styling | Tailwind CSS 3 |
| Bundler | Vite 5 |
| Database | SQLite by default |
| Optional Database | PostgreSQL through Docker Compose |
| Auth | Laravel Sanctum installed and reserved for future admin features |
| AI Provider | OpenRouter |
| Default AI Model | `openai/gpt-oss-120b` |
| API Style | Laravel web routes now, `routes/api.php` reserved for future REST consumers |

## Architecture Notes

This project is built as a single Laravel monolith.

Laravel handles:

- Routing
- Controllers
- Validation
- Database models
- Seeders
- CV download handling
- Contact form persistence
- OpenRouter server-side integration

Inertia.js bridges the Laravel backend and Vue frontend.

Vue 3 handles:

- Page rendering
- Component-based UI
- Chat widget interaction
- Theme toggle behavior
- Responsive frontend experience

Tailwind CSS handles:

- Layout
- Design system
- Dark mode variants
- Utility classes
- Custom UI styling
- Responsive behavior

## No jQuery / No Bootstrap

This project intentionally avoids jQuery and Bootstrap.

All UI is built with Vue components and Tailwind CSS. This keeps the frontend modern, maintainable, scalable, and aligned with component-based application architecture.

## Requirements

Install the following before running the project:

- PHP 8.2 or newer
- Composer 2.x
- Node.js 20 LTS or newer
- npm 10 or newer
- SQLite support for PHP
- Optional: Docker Desktop for PostgreSQL

Required PHP extensions:

```text
openssl
mbstring
fileinfo
curl
intl
sodium
zip
pdo_sqlite
sqlite3
