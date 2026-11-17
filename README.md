# Civic Tech Moncton: Website

The new [Civic Tech Moncton](https://github.com/Civic-Tech-Moncton) platform:

- a **bilingual (EN/FR) public website** that admins can edit,
- **registration and in-person verification** for new volunteers,
- **QR check-in at meetups** with automatic volunteer-hour tracking,
- a **member portal** (hours, skills, projects, roster),
- an **admin console** that replaces today's manual work.

Built by CTM volunteers. New contributors are welcome; start with [CONTRIBUTING.md](CONTRIBUTING.md).

| Doc                                                                     | What it's for                                        |
| ----------------------------------------------------------------------- | ---------------------------------------------------- |
| [docs/PROJECT_PLAN.md](docs/PROJECT_PLAN.md)                            | What we're building, the sitemap, every task and ID  |
| [docs/FEATURE_STATUS.md](docs/FEATURE_STATUS.md)                        | Where every page and feature stands, by area         |
| [CONTRIBUTING.md](CONTRIBUTING.md)                                      | How to pick a task, branch, commit and open a PR     |
| [docs/CONVENTIONS.md](docs/CONVENTIONS.md)                              | Where code goes and how to add pages, sections, text |
| [Project board](https://github.com/orgs/Civic-Tech-Moncton/projects/4/) | All tasks and their status                           |

## Tech stack

Laravel 13 (PHP 8.5) · Inertia v3 · React 19 + TypeScript · Tailwind CSS v4 · shadcn/ui (Base UI) · Wayfinder · Pest

## Getting started

### Requirements

- PHP **8.5** with Composer 2 (via [Laravel Herd](https://herd.laravel.com), Homebrew, or your OS package manager)
- Node **22+** and **pnpm** (`corepack enable` sets up the pinned pnpm version)
- A database: SQLite works out of the box; MySQL or PostgreSQL are fine too

### Install

```bash
git clone git@github.com:Civic-Tech-Moncton/website.git
cd website
composer setup          # installs PHP + JS deps, creates .env, migrates, links storage, builds assets
php artisan db:seed     # demo accounts and website content (see below)
composer dev            # app server, queue worker, logs, Vite (and Mailpit when installed)
```

Open <http://localhost:8000>.

### Demo accounts

The seeder creates two accounts (password `password`):

| Role   | Email                          |
| ------ | ------------------------------ |
| Admin  | `admin@civictechmoncton.test`  |
| Member | `member@civictechmoncton.test` |

Real login isn't built yet (`AUTH-LOGIN`). Until then, when `APP_ENV=local` you can sign in instantly at:

- <http://localhost:8000/dev/login/member>: member portal
- <http://localhost:8000/dev/login/admin>: admin console

### Uploads

Admins upload images (JPG, PNG, WebP up to 5 MB) and videos (MP4 up to 20 MB) to the media library. Locally they're stored on the `public` disk (`storage/app/public`, served through the `public/storage` link that `composer setup` creates with `php artisan storage:link`); set `MEDIA_DISK` to an S3-compatible disk in production.

PHP's own limits must allow these sizes. If uploads fail, raise them in your `php.ini` (`php --ini` shows where it is; Herd has them in its PHP settings):

```ini
upload_max_filesize = 25M
post_max_size = 30M
```

### Email

Emails (password reset, email verification, Join Us confirmations, later hours notifications) are queued and sent by the queue worker that `composer dev` runs. Locally they go to **[Mailpit](https://mailpit.axllent.org/)**, a mail catcher that keeps every email in a web inbox instead of delivering it.

1. **Install Mailpit once:** `brew install mailpit` on macOS (see [its install guide](https://mailpit.axllent.org/docs/install/) for Linux and Windows).
2. **Run `composer dev`.** When Mailpit is installed, it starts as a fifth process called `mail`, next to `server`, `queue`, `logs` and `vite` (`php artisan dev:list` shows them).
3. **Open the inbox** at <http://localhost:8025>. `.env.example` already sends mail there (`MAIL_MAILER=smtp`, `MAIL_PORT=1025`).

To try it, request a password reset at <http://localhost:8000/forgot-password> for `admin@civictechmoncton.test`.

Other options:

- **Docker instead of installing:** `docker run -p 1025:1025 -p 8025:8025 axllent/mailpit`.
- **Laravel Herd:** use Herd's mail service and copy its port into `MAIL_PORT`.
- **No mail catcher:** set `MAIL_MAILER=log` and read the emails in `storage/logs/laravel.log`.

After changing `MAIL_*` in `.env`, restart `composer dev`: the queue worker keeps the settings it started with.

**Preview every email without sending it:** admins have **Settings › Emails** (`/admin/settings`), and locally you can also open <http://localhost:8000/dev/mail> without signing in. It lists each email the app sends, with English and French links that render it in the browser. Edit and refresh to tweak the design.

| Email                     | Sent when                                                                |
| ------------------------- | ------------------------------------------------------------------------ |
| Password reset            | someone uses "Forgot your password?"                                     |
| Confirm your email        | a member registers (and on "Send the link again")                        |
| We received your request  | a member submits Join Us                                                 |
| Someone wants to join     | a member submits Join Us (to every active organizer)                     |
| Welcome (member verified) | an organizer verifies a member (sign-in link, Slack invite, first steps) |
| Registration declined     | an organizer rejects a registration (reason, who to contact)             |

Templates live in `resources/views/vendor/mail` (CTM theme: `html/themes/ctm.css`) and `resources/views/vendor/notifications/email.blade.php`; each email is a class in `app/Notifications`, and the wording lives in `lang/{en,fr}/mail.php`. Each member gets emails in their own language.

### Using another database

SQLite is the default. To use MySQL or PostgreSQL, set `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, etc. in `.env` and run `php artisan migrate --seed`. Code must work on all three.

### Editor setup (VS Code)

Opening the project in VS Code prompts you to install the recommended extensions (`.vscode/extensions.json`): **Intelephense** (PHP), **Laravel**, **Tailwind CSS IntelliSense** and **EditorConfig**. The shared `.vscode/settings.json` sets Intelephense to PHP 8.5 so modern syntax isn't flagged.

Uninstall the old **PHP IntelliSense** extension (`zobo.php-intellisense`) if you have it: it doesn't understand PHP 8.3+ and shows false errors.

## Deployment

Staging runs on [Coolify](https://coolify.io) with PostgreSQL (decision D4). Everything the server needs is in the repo:

| File                  | What it does                                                                                                                                                                                   |
| --------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `Dockerfile`          | Builds the image: Composer and pnpm dependencies, then `pnpm run build` (Wayfinder needs PHP, so both run in one stage). The runtime is Nginx + PHP-FPM from `serversideup/php:8.5-fpm-nginx`. |
| `compose.deploy.yaml` | The stack: `app` (web, port 8080) and `queue` (sends the queued emails), sharing one list of environment variables and a `media` volume for uploads.                                           |

On every start, `app` links storage, runs `migrate --force` and `optimize` (serversideup's [Laravel automations](https://serversideup.net/open-source/docker-php/docs/laravel/laravel-automations)), then runs `CmsSeeder` and `SkillSeeder`. Both only add what's missing (a new CMS page, a new skill) and never overwrite what admins edited, so they're safe on every deploy. `queue` starts once `app` is healthy (`/up`), so it never runs before the migrations.

### Set up in Coolify

1. **PostgreSQL:** add a PostgreSQL database resource. Use its **internal** host for `DB_HOST`.
2. **Mailpit:** add the Mailpit service and set **Network › Connect to the predefined Coolify network**, then restart it. `MAIL_HOST` is its container name (e.g. `mailpit-<id>`), port `1025`.
3. **The app:** add the repo as an application with the **Docker Compose** build pack and `/compose.deploy.yaml` as the compose file. Turn on **Connect to the predefined Coolify network** so it reaches PostgreSQL and Mailpit. Give the `app` service your domain on port 8080 (e.g. `https://staging.example.org:8080`).
4. **Environment variables:** copy [`.env.staging.example`](.env.staging.example) into the resource's Environment Variables and replace every `CHANGE_ME` and `example.org` value. Write values plainly, with no `<…>` or quotes around them. Coolify also lists every variable from `compose.deploy.yaml`. Required: `APP_KEY` (`php artisan key:generate --show`), `APP_URL` (the exact https URL), `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `MAIL_HOST`, `MAIL_FROM_ADDRESS`. The rest have staging defaults (`APP_ENV=staging`, `APP_DEBUG=false`, logs to stderr, secure cookies).
5. **Deploy.** The website content and the skill dictionary are added automatically (see above). Don't run the full `db:seed` on staging: its demo accounts use the password `password`. Never load real member data into staging.

6. **First organizer:** register through Join Us, then make that account an active admin from the `app` terminal:

    ```bash
    php artisan tinker --execute 'App\Models\User::where("email", "you@example.org")->firstOrFail()->forceFill(["role" => "admin", "account_status" => "active", "verification_status" => "verified_manual", "verified_at" => now()])->save();'
    ```

    From then on, new members are verified from **Admin › Verifications**.

Uploads live in the `media` volume. To use S3-compatible storage instead, set `MEDIA_DISK=s3` and the `AWS_*` variables.

## Everyday commands

| Command                | What it does                                             |
| ---------------------- | -------------------------------------------------------- |
| `composer dev`         | Run everything for local development (incl. Mailpit)     |
| `composer test`        | Pint (style), PHPStan (static analysis) and Pest (tests) |
| `composer lint`        | Auto-fix PHP code style                                  |
| `pnpm run check`       | Lint and format check for JS/TS/CSS                      |
| `pnpm run check:fix`   | Auto-fix JS/TS/CSS formatting and lint                   |
| `pnpm run types:check` | TypeScript type check                                    |
| `composer ci:check`    | Everything CI runs                                       |
| `composer docs:status` | Regenerate `docs/FEATURE_STATUS.md` from the board       |

## Project layout

```
app/                     Laravel backend (controllers per area, enums, middleware)
lang/{en,fr}/            All user-facing text, English and French
resources/js/
  pages/{landing,auth,member,admin}/   One file per route
  layouts/                              Picked automatically from the page folder
  components/landing/                   Landing (Rui's design)
  components/app/  components/ui/       Auth, Member, Admin (shadcn)
routes/web.php           Route map; each route notes its task ID
docs/                    Plan, conventions and feature status
scripts/                 Maintenance scripts (feature status)
```

Details in [docs/CONVENTIONS.md](docs/CONVENTIONS.md).

## AI coding assistants

The repo ships with shared guidelines for AI assistants (`AGENTS.md`, `CLAUDE.md`, and skills in `.claude/`, `.agents/`). They're generated by [Laravel Boost](https://github.com/laravel/boost); project-specific rules live in `.ai/guidelines/ctm.md`. After changing those rules, run `php artisan boost:update`.

Two MCP servers are configured for Claude Code (`.mcp.json`), Codex (`.codex/config.toml`), OpenCode (`opencode.json`) and Factory (`.factory/mcp.json`):

- **Laravel Boost**: project-aware Laravel tools and version-matched docs search.
- **shadcn**: search, view and add shadcn/ui components ([docs](https://ui.shadcn.com/docs/mcp)). The shadcn skill is installed too (`skills-lock.json`; update with `pnpm dlx skills update`), and the docs index for assistants is at <https://ui.shadcn.com/llms.txt>.

These files are managed by their tools, so they're excluded from our formatter and linter.


## Environment Configuration

When configuring environment variables, enter values without angle brackets (< >) or quotation marks.

- Use CHANGE_ME for secret and host placeholders.
- Use example.org for example email addresses and URLs.

Example:

MAIL_FROM_ADDRESS=hello@example.org

## License

[MIT](LICENSE) © Civic Tech Moncton contributors
