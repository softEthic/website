# Civic Tech Moncton Website: Project Plan

> **Status:** v1.1, 2026-10-19. Foundation in place, decisions made (§11). Technical lead: Jeff ([@jeffrey0606](https://github.com/jeffrey0606))
> **Repo:** [Civic-Tech-Moncton/website](https://github.com/Civic-Tech-Moncton/website) · **Board:** [GitHub Project #4](https://github.com/orgs/Civic-Tech-Moncton/projects/4/)
> **Replaces:** the "Project Brief & Technical Charter" draft. Rui Pan's prototype ([pray9706.github.io/ctm](https://pray9706.github.io/ctm/)) remains the **visual reference for the Landing pages**, and a **flow/content reference** for Auth, Member and Admin, which are built with **shadcn/ui**.

This file is the single source of truth for **what we're building, how it's organized, and how the work is split into GitHub issues**. Every task in [§8 Task Catalogue](#8-task-catalogue) becomes one issue on the GitHub Project board, except the foundation work already done in the repo (§8.0).

**Related docs:** [FEATURE_STATUS](FEATURE_STATUS.md) (where each feature stands) · [README](../README.md) (setup) · [CONTRIBUTING](../CONTRIBUTING.md) (how to pick and ship a task) · [CONVENTIONS](CONVENTIONS.md) (how the code is organized)

---

## Table of Contents

1. [Why we're building this](#1-why-were-building-this)
2. [The four areas of the site](#2-the-four-areas-of-the-site)
3. [Sitemap](#3-sitemap)
4. [Feature spotlight: QR check-in and volunteer hours](#4-feature-spotlight-qr-check-in--volunteer-hours)
5. [Tech stack and architecture](#5-tech-stack--architecture)
6. [Data model (overview)](#6-data-model-overview)
7. [How tasks are organized](#7-how-tasks-are-organized-read-this-before-picking-an-issue)
8. [Task Catalogue](#8-task-catalogue)
9. [Milestones](#9-milestones)
10. [Contribution workflow](#10-contribution-workflow)
11. [Decisions](#11-decisions)

---

## 1. Why we're building this

Civic Tech Moncton (CTM) meets every Tuesday to build open-source tools for the community. As we grow, our admins handle most operations by hand:

| Done manually today                                                        | What the new platform does                                                                            |
| -------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| Long sign-up form, then in-person ID check, then nothing recorded anywhere | One registration flow with an account status that admins update after verifying in person             |
| Adding verified members to Slack by hand                                   | Admin approval triggers the Slack invite (tracked per member)                                         |
| No record of who came to meetups or how many hours people volunteer        | **QR check-in** at meetups; hours tracked automatically, with self-logged hours validated by an admin |
| Members don't know each other's skills or which projects need help         | Member roster with skill search; projects advertise open roles                                        |
| Website content changes need a developer                                   | A **CMS** for every public page, plus events and projects                                             |

**Goals for v1:**

1. A modern bilingual (EN/FR) public website that admins can edit without code.
2. Onboarding from registration to verification to Slack, with a recorded account status.
3. Attendance and volunteer-hour tracking that admins can trust and export.
4. One admin console that replaces the spreadsheets and manual steps.

---

## 2. The four areas of the site

The site has **four areas**. Each has its own layout and its own label (`area:*`), so a task always shows which part of the site it belongs to. There are **two visual systems**:

- **Landing:** custom marketing design based on Rui's prototype.
- **Auth, Member, Admin:** the **app UI**, built entirely from **shadcn/ui** components with one shared theme. The CTM brand color is the shadcn `--primary`, so the app still feels like CTM.

| Area                         | Code   | Who uses it                                          | Visual style                                                                         | Layout         |
| ---------------------------- | ------ | ---------------------------------------------------- | ------------------------------------------------------------------------------------ | -------------- |
| **Landing** (public website) | `LND`  | Everyone                                             | **Rui's design**: Inter/Lato, navy `#1e3a8a`, blue-600, sky `#b9ddff`, rounded cards | `PublicLayout` |
| **Auth** (register, login…)  | `AUTH` | Visitors becoming members                            | **shadcn** (centered `Card` + `Form` blocks, CTM logo)                               | `AuthLayout`   |
| **Member portal**            | `MBR`  | Verified members                                     | **shadcn** (sidebar, cards, dialogs, tables)                                         | `MemberLayout` |
| **Admin console**            | `ADM`  | Admins (and project leaders, for their own projects) | **shadcn** (sidebar, data tables, forms, charts)                                     | `AdminLayout`  |

> **Rule:** Landing components (`components/landing/`) are never used in Auth, Member or Admin, and the app areas never add custom-styled primitives. If shadcn has a component for it, use it (`pnpm dlx shadcn add …`).

Two more codes cover work that isn't a page:

| Code   | What it covers                                                                            |
| ------ | ----------------------------------------------------------------------------------------- |
| `PLT`  | Platform: repo, CI, tooling, layouts, i18n, auth backend, shared infrastructure           |
| `DATA` | Domain backend: migrations, models, enums, factories and services shared by several pages |
| `DSN`  | Design and content: mockups, style guide, copywriting, translations, media                |

> **Why a member portal when the brief doesn't list one?** QR check-in opens _the member's account_, and members need somewhere to see their hours, log extra work, edit their skills and find projects. These pages are kept separate from the admin console.

---

## 3. Sitemap

```
LANDING (public)                    AUTH                         MEMBER PORTAL (/member)            ADMIN CONSOLE (/admin)
/                Home               /register     (5 steps)      /member            Dashboard       /admin                 Dashboard
/about           About Us           /login                       /member/check-in/… Check-in (QR)   /admin/members         Members
/projects        Projects           /forgot-password             /member/hours      My Hours        /admin/verifications   Verification queue
/projects/:slug  Project detail     /reset-password/:token       /member/profile    Profile         /admin/attendance      Check-in sessions + live QR
/events          Events             /email/verify                /member/skills     Skills          /admin/hours           Hours approvals + reports
/events/:slug    Event detail       /account/pending             /member/projects   My Projects     /admin/events          Events + RSVPs
/volunteer       Volunteer          /account/unavailable         /member/explore    Explore Projects/admin/projects        Projects
/contact         Contact Us         /user/confirm-password       /member/roster     Roster          /admin/content         CMS (landing pages)
/code-of-conduct Legal pages                                     /member/playbook   Playbook        /admin/content › Media Media library
/privacy, /nda, /intellectual-property, /membership-terms          /member/settings   Settings        /admin/skills          Skill dictionary
                                                                 /member/lead/…     Leader tools    /admin/messages        Contact inbox
                                                                                                    /admin/settings        Settings, admins, audit log, health
```

---

## 4. Feature spotlight: QR check-in and volunteer hours

This is the main new feature. It replaces paper or memory-based attendance and gives every volunteer a verified record of their hours, which helps with references, school credit and programs like Tech Connect that need proof of volunteer hours.

### 4.1 Two kinds of hours

|              | **Meetup attendance** (QR)                        | **Independent work** (self check-in or log)                   |
| ------------ | ------------------------------------------------- | ------------------------------------------------------------- |
| When         | Tuesday meetups, workshops, events                | Work done outside meetups                                     |
| How          | Member scans the QR code on the admin's screen    | Member starts a timer ("Check in to work") or logs past hours |
| Validated by | The physical QR scan (validated automatically)    | **An admin** (pending until approved)                         |
| Linked to    | An _attendance session_ (and optionally an event) | Optionally a project, plus a short description                |

### 4.2 Meetup flow

```
ADMIN                                         MEMBER (phone)
─────                                         ──────────────
1. Opens /admin/attendance, starts
   today's session ("Tuesday Meetup").
2. Clicks "Show QR" → full-screen QR
   that rotates every ~30 s.
                                              3. Scans QR → opens civictechmoncton.org/c/{session}/{token}
                                              4. Not logged in? → login, then redirected back.
                                              5. "Check in to Tuesday Meetup?" → [Check in] ✓
                                              6. Leaving early? Taps [Check out]
                                                 (or scans again).
7. Live attendee list updates on the
   admin's screen.
8. Session ends → anyone still checked
   in is checked out at the session end time.
   Hours are calculated and stored.
```

**Rules:**

- **Rotating token:** the QR encodes a signed token (HMAC of session id + 30-second window). The server accepts the current window and the one before it. A screenshot sent to a group chat expires within a minute.
- **One check-in per member per session** (database unique constraint). Scanning again offers check-out.
- **Hours = `min(checkout, session end) − max(checkin, session start)`**, never negative, rounded to 5 minutes.
- **Check-in window:** sessions accept check-ins from `opens_at` to `closes_at` (default: 30 minutes before start until the session ends).
- **Fallback:** each session also has a 6-digit code that an admin can read out to members who can't scan.
- **Manual correction:** admins can add or remove attendance for a session and edit times. Every change goes to the audit log.
- **Location check:** _idea only, not in v1_ (see D9). Could later require the browser's location to be near the venue.

### 4.3 Independent work flow

```
Member → /member/hours → [Start work session]  ... later ...  [Stop] → add description + project → Submit (status: PENDING)
        or            → [Log past hours] → date, duration, project, description → Submit (status: PENDING)

Admin → /admin/hours → Pending queue → [Approve] / [Adjust & approve] / [Reject + reason] → member is notified
```

**Rules:**

- A running timer stops automatically after **8 hours** and is flagged for review.
- Past hours can be logged up to **30 days** back (configurable).
- Pending entries can be edited or cancelled by the member; approved or rejected ones can't.
- Only **approved** hours count in public stats and exports.

### 4.4 Reporting

- Member: totals by week, month and all time; history table; **export my hours** (PDF and CSV).
- Admin: totals per member, project, session or date range; attendance trend; CSV export.
- Public homepage: "**X volunteer hours this year**" impact counter (approved hours only).

---

## 5. Tech stack and architecture

| Layer           | Choice                                                                                                                                                                      |
| --------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Backend         | **Laravel 13** (PHP 8.5)                                                                                                                                                    |
| Frontend        | **React 19** via **Inertia v3**, TypeScript, React Compiler                                                                                                                 |
| Routing (typed) | **Laravel Wayfinder** (no hard-coded URLs in React)                                                                                                                         |
| Styling         | **Tailwind CSS v4**. Landing: custom components from Rui's design. Auth, Member, Admin: **shadcn/ui** (`base-nova` style, Base UI primitives). Tabler icons everywhere      |
| Auth backend    | **Laravel Fortify** (headless: we build the React screens)                                                                                                                  |
| Database        | Any of SQLite, MySQL or PostgreSQL locally (contributor's choice); production engine decided with hosting _(see [D3, D4](#11-decisions))_. Code must stay database-agnostic |
| Tests           | **Pest** (feature and unit), Larastan, Pint, `tsc`, `vp check`                                                                                                              |
| AI tooling      | Laravel Boost + Claude Code; agent guidelines committed to the repo                                                                                                         |
| i18n            | Laravel lang files (EN/FR), shared to React through Inertia props                                                                                                           |
| CMS editor      | **Tiptap** (rich text that reads and writes Markdown) and **dnd-kit** (drag to reorder) _(see [D18](#11-decisions))_                                                        |

### 5.1 Folder conventions

The full folder map, naming rules and "how do I add a page / section / translation" recipes live in **[docs/CONVENTIONS.md](CONVENTIONS.md)**. In short:

- `resources/js/pages/{landing,auth,member,admin}/`: one file per route; the folder picks the layout automatically.
- `resources/js/components/landing/`: Rui-styled landing components (Landing only). Home sections are in `components/landing/home/`.
- `resources/js/components/app/`: shadcn compositions shared by Auth, Member and Admin.
- `resources/js/components/ui/`: generated shadcn primitives (don't hand-edit).
- `app/Http/Controllers/{Landing,Auth,Member,Admin}/`, `app/Enums/`, `app/Actions/`, `app/Policies/`.
- `lang/{en,fr}/*.php`: every user-facing string.

### 5.2 Architecture rules

1. **One page component per route.** Sections are separate components (e.g. `components/landing/home/hero-section.tsx`), so section tasks never conflict with each other.
2. **Every business rule is enforced on the server** and covered by a Pest test (skill limits, application limits, check-in windows…). Client-side validation is only for UX.
3. **Landing content comes from the CMS from day one.** Each page and global is a CMS document defined in PHP (`app/Cms/`) with default content in `database/cms/`; pages receive a typed `content` prop, so building a section and making it editable never conflict.
4. **No hard-coded user-facing text.** Every string goes through `t()` and exists in both `lang/en` and `lang/fr` (a test enforces matching keys). CMS content is stored per locale (EN/FR).
5. **Authorization uses Policies.** Global role is `member` or `admin`; per-project role (`leader` or `member`) is stored on the project membership.
6. **The member portal uses real routes** under one persistent layout (no JS tab switching). Pages can be linked and bookmarked, and the layout doesn't reload between them.

---

## 6. Data model (overview)

| Table                        | Key fields                                                                                                                                                                                                                                                                                                                        | Notes                                                                                                                                                                    |
| ---------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `users`                      | first_name, last_name, email, password, phone, address, role, account_status, verification_status, locale, avatar, bio, linkedin_url, portfolio_url, is_listed_in_roster, slack_invited_at, last_active_at                                                                                                                        | `account_status`: `Pending`/`Active`/`Suspended`; `verification_status`: `PendingVerification`/`VerifiedManual`/`Rejected`. Phone and address are visible to admins only |
| `volunteer_applications`     | user (unique), contribution_idea, commits_extra_time, attends_meetups, preferred_times, availability_hours_per_week, commitment_duration, education_background, professional_experience, previous_volunteer_experience, mission_interest, impact_teams (JSON: `it`, `marketing`, `governance`, `pmo`, `other`), impact_team_other | Answers from the Join Us form; reviewed by admins at verification                                                                                                        |
| `agreement_acceptances`      | user, agreement (`intellectual_property`, `code_of_conduct`, `privacy`, `nda`, `membership_terms`), version, accepted_at                                                                                                                                                                                                          | One row per agreement accepted at registration                                                                                                                           |
| `skill_categories`, `skills` | name (EN/FR), category                                                                                                                                                                                                                                                                                                            | Global skill dictionary managed by admins                                                                                                                                |
| `user_skills`                | user, skill, proficiency, tools, is_public                                                                                                                                                                                                                                                                                        | **Max 12 per user**; hidden skills filtered with `WHERE is_public = true`                                                                                                |
| `projects`                   | slug, name, summary, body, status, repo_url, demo_url, cover                                                                                                                                                                                                                                                                      | `status`: `PLANNING`/`ACTIVE`/`COMPLETED`/`ARCHIVED`                                                                                                                     |
| `project_roles`              | project, title, skills, description, is_open                                                                                                                                                                                                                                                                                      | **Max 5 open roles per project**                                                                                                                                         |
| `project_members`            | project, user, role (`leader`/`member`), joined_at                                                                                                                                                                                                                                                                                |                                                                                                                                                                          |
| `project_applications`       | user, project_role, message, status                                                                                                                                                                                                                                                                                               | **Max 3 active applications per member**                                                                                                                                 |
| `events`                     | slug, title, body, starts_at, ends_at, venue, online_url, banner, status, tags                                                                                                                                                                                                                                                    | Only `PUBLISHED` events are public                                                                                                                                       |
| `event_hosts`, `event_rsvps` |                                                                                                                                                                                                                                                                                                                                   | RSVP for members and guests                                                                                                                                              |
| `attendance_sessions`        | title, type, event (nullable), starts_at, ends_at, opens_at, closes_at, secret, fallback_code, location                                                                                                                                                                                                                           |                                                                                                                                                                          |
| `attendances`                | session, user, checked_in_at, checked_out_at, minutes, method (`qr`/`code`/`manual`/`auto_close`)                                                                                                                                                                                                                                 | unique (session, user)                                                                                                                                                   |
| `hour_logs`                  | user, project (nullable), started_at, ended_at, minutes, description, source (`timer`/`manual`), status, reviewed_by, reviewed_at, review_note                                                                                                                                                                                    | `PENDING`/`APPROVED`/`REJECTED`                                                                                                                                          |
| `cms_documents`              | key, kind (`Page`/`Global`), draft (JSON), published (JSON), published_at, published_by, updated_by                                                                                                                                                                                                                               | One document per page or global; translated fields keep `{en, fr}`; `_sections` holds section order and visibility; list items carry `_key` and `_hidden`                |
| `media`                      | path, type, size, alt (EN/FR)                                                                                                                                                                                                                                                                                                     | Images ≤5MB (jpg/png/webp), video mp4 ≤20MB or embed URL; CMS image/video fields point to it via `src`                                                                   |
| _(globals)_                  | `site`, `announcement`                                                                                                                                                                                                                                                                                                            | Site-wide settings are CMS globals (no separate settings table)                                                                                                          |
| `contact_messages`           | name, email, subject, body, status                                                                                                                                                                                                                                                                                                |                                                                                                                                                                          |
| `audit_logs`                 | actor, action, subject, changes                                                                                                                                                                                                                                                                                                   | Every admin write                                                                                                                                                        |

---

## 7. How tasks are organized (read this before picking an issue)

### 7.1 Hierarchy: where does a task come from?

```
Area      →  Page / Module   →  Section / Feature   →  (checklist inside the issue)
LND          LND-HOME           LND-HOME-02 Volunteer CTA section
ADM          ADM-ATT            ADM-ATT-03 Live QR display screen
DATA         DATA-ATT           DATA-ATT-01 Attendance migrations & models
```

- **Page / Module issue** = a **parent issue** (e.g. `[LND-HOME] Home page`). It describes the whole page and lists its sections as **sub-issues**.
- **Section / Feature issue** = a **sub-issue** that one volunteer can finish in roughly 1–5 evenings.
- The **ID** (`LND-HOME-02`) is in the title, the branch name and the commit messages, so anyone can trace code back to the plan.

### 7.2 Issue title format

```
[LND-HOME-02] Home › Volunteer CTA section
[ADM-ATT-03]  Admin › Attendance › Live QR display screen
[DATA-ATT-01] Data › Attendance migrations & models
```

### 7.3 Labels

| Group       | Labels                                                                                                                                 | Meaning                                                                                                                |
| ----------- | -------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| **Area**    | `area:landing` `area:auth` `area:member` `area:admin` `area:platform` `area:data` `area:design`                                        | Which part of the site                                                                                                 |
| **Kind**    | `kind:page` `kind:section` `kind:feature` `kind:backend` `kind:design` `kind:content` `kind:chore` `kind:docs` `kind:spike` `kind:bug` | What sort of work. `kind:page` marks a parent issue; `kind:spike` is time-boxed research that ends in a recommendation |
| **Page**    | `page:home` `page:about` `page:events` … `page:admin-attendance` …                                                                     | Which page it belongs to (filter the board by page)                                                                    |
| **Layer**   | `layer:frontend` `layer:backend` `layer:fullstack`                                                                                     | Skills needed                                                                                                          |
| **Size**    | `size:XS` (<2h) `size:S` (1 evening) `size:M` (2–3 evenings) `size:L` (a week)                                                         | Effort estimate                                                                                                        |
| **Helpers** | `good first issue` `help wanted` `needs-design` `needs-decision` `blocked`                                                             | Status helpers                                                                                                         |

### 7.4 GitHub Project board

Board: <https://github.com/orgs/Civic-Tech-Moncton/projects/4/>

**Fields:** Status · Area · Page · Kind · Size (project fields) · **Priority** (the org-wide issue field: Urgent · High · Medium · Low) · Milestone

**Status flow:** `Backlog → Ready → In Progress → In Review → Done`

- **Ready** means the issue has acceptance criteria, its dependencies are done, and the design is available (or not needed).

**Saved views:**

- 🗺️ **By Area**: board grouped by Area
- 📄 **By Page**: table grouped by Page (what's left on a page?)
- 🎯 **Current milestone**: only the active milestone
- 🌱 **Good first issues**: `good first issue` + Ready
- 👀 **In review**: PRs waiting for review
- 🙋 **My work**: assigned to me

### 7.5 What every issue contains

```markdown
**Where:** Landing › Home › Volunteer CTA (route: /)
**Parent:** #<page issue> **Depends on:** #…
**Design:** link to Rui's prototype / Figma frame
**What to build:** …
**Acceptance criteria:**

- [ ] …
- [ ] Strings in EN/FR lang files
- [ ] Responsive (mobile → desktop) and keyboard accessible
- [ ] Pest test for any server rule

**Files you'll probably touch:** resources/js/components/landing/home/volunteer-cta-section.tsx …
```

---

## 8. Task Catalogue

> Every task below exists as a **GitHub issue** on the [board](https://github.com/orgs/Civic-Tech-Moncton/projects/4/) (Backlog), with full specs: what to build, acceptance criteria, dependencies, design and files. **The issue is the detailed source of truth**; this catalogue is the index. Search the board for an ID (e.g. `LND-HOME-02`) to find its issue. Priorities: P0 → Urgent, otherwise High for M0–M2, Medium for M3–M5, Low for M6.

Legend: **Kind** (page = parent issue) · **Layer** F/B/FS · **Size** XS/S/M/L · ⭐ = good first issue · 🔒 = core team (security- or architecture-sensitive).

### 8.0 `PLT`: Platform and foundation _(Milestone M0)_

#### ✅ Foundation: done in the initial setup (no GitHub issues)

This was done directly by the technical lead so volunteers start from a working base. It's listed here so everyone knows what exists.

| Former ID       | What's in place                                                                                                                         |
| --------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| PLT-REPO-01     | Standalone repo pushed to `Civic-Tech-Moncton/website`                                                                                  |
| PLT-REPO-02     | pnpm only (`packageManager` field, `.nvmrc`); `composer setup` uses pnpm                                                                |
| PLT-REPO-03     | AI agent guidelines committed (`AGENTS.md`, `CLAUDE.md`, Boost skills, `.ai/guidelines/ctm.md`)                                         |
| PLT-REPO-04, 05 | `README.md`, `CONTRIBUTING.md`, `CODE_OF_CONDUCT.md`, `SECURITY.md`, `LICENSE` (MIT), `docs/CONVENTIONS.md`                             |
| PLT-REPO-06     | Issue forms (page, task, bug, research) and PR template                                                                                 |
| PLT-REPO-07     | Labels created on GitHub; source of truth in `.github/labels.json` (`node scripts/sync-labels.mjs`)                                     |
| PLT-REPO-09     | `CODEOWNERS`, Dependabot for Actions, Composer and npm                                                                                  |
| PLT-CI-01       | CI on every PR: Pint, PHPStan, Pest, `tsc`, `vp check`, build                                                                           |
| PLT-APP-01      | Folder structure (see [CONVENTIONS](CONVENTIONS.md))                                                                                    |
| PLT-APP-02      | Landing theme tokens (`ctm-navy`, `ctm-sky`, `font-display`, `font-lato`, `tide-bg`), Inter + Lato fonts                                |
| PLT-APP-03      | shadcn core components installed (sidebar, card, field, input, dropdown, sheet, avatar, badge, empty, alert…); theme tuning is `DSN-09` |
| PLT-APP-04      | `PublicLayout`, `AuthLayout`, `MemberLayout`, `AdminLayout`, picked automatically from the page folder                                  |
| PLT-APP-05      | Every route in §3 exists with a placeholder page that links to its task                                                                 |
| PLT-APP-06      | EN/FR: `lang/{en,fr}`, locale cookie + switcher, `useTranslation()` / `t()`, EN↔FR key parity test                                      |
| PLT-APP-07      | `Role` enum (`member`/`admin`), `admin` middleware, Member/Admin route groups with access tests                                         |
| (dev tooling)   | Seeded admin + member accounts and a local-only `/dev/login/{member,admin}` shortcut until real login exists                            |

#### Remaining platform tasks (issues)

| ID         | Task                                                                                         | Kind    | Layer | Size |
| ---------- | -------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| PLT-CI-02  | Staging environment and auto-deploy from `main` _(blocked by D4)_                            | chore   | B     | M 🔒 |
| PLT-CI-03  | Production deploy pipeline, backups, environment secrets _(blocked by D4)_                   | chore   | B     | M 🔒 |
| PLT-APP-08 | Realistic demo dataset seeder (`DemoSeeder`); each data task seeds its own basics            | backend | B     | S    |
| PLT-APP-09 | File uploads and storage disk, image/video validation rules                                  | backend | B     | S    |
| PLT-APP-10 | Mail: branded email layout, local mail catcher, queue worker setup                           | backend | B     | S    |
| PLT-APP-11 | Error pages (404, 403, 419, 500) in landing style                                            | page    | F     | S ⭐ |
| PLT-APP-12 | SEO: `<Head>` defaults, Open Graph tags, `sitemap.xml`, `robots.txt`                         | feature | FS    | S    |
| PLT-APP-13 | Audit log service (`audit()` helper + `audit_logs` table)                                    | backend | B     | S    |
| PLT-APP-15 | French framework strings: `lang/fr` validation, passwords and pagination messages            | content | B     | S ⭐ |
| PLT-APP-16 | Dark mode toggle for the app UI (Auth, Member, Admin)                                        | feature | F     | S    |
| PLT-APP-17 | Remove the dev-login shortcut and placeholder auth routes once Fortify ships (`PLT-AUTH-01`) | chore   | FS    | XS   |
| PLT-APP-18 | Translatable model attributes (`AsTranslation` cast for EN/FR JSON columns), D11             | backend | B     | S 🔒 |
| PLT-APP-19 | Upgrade `vite-plus` (needs `vp migrate`); re-enable its Dependabot updates                   | chore   | FS    | S 🔒 |

#### `PLT-AUTH`: Auth backend

| ID          | Task                                                                                        | Kind    | Layer | Size  |
| ----------- | ------------------------------------------------------------------------------------------- | ------- | ----- | ----- |
| PLT-AUTH-01 | Install and configure Fortify (login, registration, reset, email verification, remember me) | backend | B     | S 🔒  |
| PLT-AUTH-02 | Account status gate: pending → status screen only (D19), suspended/rejected → signed out    | backend | B     | S 🔒  |
| PLT-AUTH-03 | Login rate limiting and lockout                                                             | backend | B     | XS    |
| PLT-AUTH-04 | Track `last_active_at` (for monthly active users) via middleware, throttled                 | backend | B     | XS ⭐ |

---

### 8.1 `DATA`: Domain backend _(built just before the pages that need it)_

| ID            | Task                                                                                                        | Kind    | Layer | Size  |
| ------------- | ----------------------------------------------------------------------------------------------------------- | ------- | ----- | ----- |
| DATA-USER-01  | User fields and enums (`AccountStatus`, `VerificationStatus`, `Role`): name, phone, address, profile fields | backend | B     | S 🔒  |
| DATA-USER-02  | Volunteer application answers and agreement acceptances (`volunteer_applications`, `agreement_acceptances`) | backend | B     | S 🔒  |
| DATA-SKILL-01 | Skill categories, skills, `user_skills` (+ seed from the brief's taxonomy)                                  | backend | B     | S     |
| DATA-SKILL-02 | Rules: max 12 skills per user, dictionary-only, `is_public` filter scope                                    | backend | B     | S     |
| DATA-PROJ-01  | Projects, roles, members, applications: migrations, models, factories                                       | backend | B     | M     |
| DATA-PROJ-02  | Rules: max 5 open roles per project, max 3 active applications per member, leader policy                    | backend | B     | S     |
| DATA-EVT-01   | Events, hosts, tags, RSVPs: migrations, models, `published()` scope                                         | backend | B     | S     |
| DATA-EVT-02   | `.ics` calendar export for an event                                                                         | backend | B     | XS ⭐ |
| DATA-ATT-01   | Attendance sessions and attendances: migrations, models, factories                                          | backend | B     | S 🔒  |
| DATA-ATT-02   | Rotating QR token service (HMAC, 30 s windows, ±1 tolerance) and fallback code                              | backend | B     | M 🔒  |
| DATA-ATT-03   | `CheckInMember` / `CheckOutMember` actions (window checks, uniqueness, minutes calc)                        | backend | B     | M 🔒  |
| DATA-ATT-04   | Auto-close job: check out everyone at session end; recompute minutes                                        | backend | B     | S     |
| DATA-HRS-01   | `hour_logs`: migration, model, statuses, timer start/stop, 8 h auto-stop                                    | backend | B     | M     |
| DATA-HRS-02   | Hours aggregation queries (per member, project, session, period; approved only)                             | backend | B     | M     |
| DATA-CMS-01   | CMS documents: storage, draft/publish and content resolution (language, hidden sections and items, order)   | backend | B     | M 🔒  |
| DATA-CMS-02   | CMS schema: field types, validation rules, generated TypeScript types and seeded default content            | backend | FS    | L 🔒  |
| DATA-CMS-03   | Media model, uploads, size and type limits, alt text                                                        | backend | B     | S     |
| DATA-CMS-04   | Globals: `site` settings and `announcement`, shared with every page                                         | backend | B     | S     |
| DATA-CMS-05   | Initial CMS content: schemas and default EN/FR content for the existing pages and globals                   | backend | FS    | M 🔒  |
| DATA-MSG-01   | Contact messages: model, spam protection (honeypot + throttle), admin notification                          | backend | B     | S     |
| DATA-SLACK-01 | Slack invite on approval _(v1: invite link in welcome email + "invited" flag; see D6)_                      | backend | B     | S     |

---

### 8.2 `LND`: Landing pages _(Milestone M1)_

#### `LND-SHELL`: Global header and footer · applies to every landing page

| ID           | Task                                                                               | Kind    | Layer | Size |
| ------------ | ---------------------------------------------------------------------------------- | ------- | ----- | ---- |
| LND-SHELL    | **Landing shell (parent)**                                                         | page    | F     | —    |
| LND-SHELL-01 | Header: logo, nav (Home, About, Projects, Events, Volunteer, Contact), sticky blur | section | F     | S ⭐ |
| LND-SHELL-02 | Header: language switch EN/FR and Sign in / account menu when logged in            | section | F     | S    |
| LND-SHELL-03 | Header: mobile menu (sheet)                                                        | section | F     | S ⭐ |
| LND-SHELL-04 | Footer: links, socials (Slack, GitHub, Facebook, LinkedIn, Instagram), legal, ©    | section | F     | S ⭐ |
| LND-SHELL-05 | Announcement banner (from settings, dismissible)                                   | section | FS    | S    |

#### `LND-HOME`: Home · route `/` · design: Rui `index.html`

| ID          | Task                                                                 | Kind    | Layer | Size  |
| ----------- | -------------------------------------------------------------------- | ------- | ----- | ----- |
| LND-HOME    | **Home page (parent)**                                               | page    | FS    | —     |
| LND-HOME-01 | Hero: headline, mission quote, auto-playing muted video with caption | section | F     | S     |
| LND-HOME-02 | Volunteer CTA: image + narrative + "Join our team" → `/register`     | section | F     | S ⭐  |
| LND-HOME-03 | How we operate: two media + text blocks                              | section | F     | S ⭐  |
| LND-HOME-04 | What drives us: `.tide-bg` + 3 value cards                           | section | F     | XS ⭐ |
| LND-HOME-05 | Impact counter: members, approved volunteer hours, active projects   | section | FS    | S     |
| LND-HOME-06 | Featured projects (3 cards)                                          | section | FS    | S     |
| LND-HOME-07 | Upcoming events (next 3 published) + "see all"                       | section | FS    | S     |
| LND-HOME-08 | Final CTA: "Ready to build something that matters?"                  | section | F     | XS ⭐ |

#### `LND-ABOUT`: About Us · route `/about` · _needs design_

| ID           | Task                                              | Kind    | Layer | Size |
| ------------ | ------------------------------------------------- | ------- | ----- | ---- |
| LND-ABOUT    | **About page (parent)**                           | page    | FS    | —    |
| LND-ABOUT-01 | Mission and story                                 | section | F     | S ⭐ |
| LND-ABOUT-02 | How we meet: Tuesday meetups, time, location, map | section | F     | S    |
| LND-ABOUT-03 | Organizers / core team (CMS-managed list)         | section | FS    | S    |
| LND-ABOUT-04 | Partners and sponsors logos                       | section | F     | S ⭐ |

#### `LND-PROJ`: Projects · routes `/projects`, `/projects/:slug` · _needs design_

| ID          | Task                                                                  | Kind    | Layer | Size |
| ----------- | --------------------------------------------------------------------- | ------- | ----- | ---- |
| LND-PROJ    | **Projects pages (parent)**                                           | page    | FS    | —    |
| LND-PROJ-01 | List: header, filters (status, skill), project card grid, empty state | section | FS    | M    |
| LND-PROJ-02 | Detail: overview (cover, summary, body, links: repo/demo)             | section | FS    | S    |
| LND-PROJ-03 | Detail: team (public members of the project)                          | section | FS    | S    |
| LND-PROJ-04 | Detail: open roles + "Apply" (log in → member apply flow)             | section | FS    | S    |

#### `LND-EVT`: Events · routes `/events`, `/events/:slug` · _needs design_

| ID         | Task                                                                              | Kind    | Layer | Size  |
| ---------- | --------------------------------------------------------------------------------- | ------- | ----- | ----- |
| LND-EVT    | **Events pages (parent)**                                                         | page    | FS    | —     |
| LND-EVT-01 | List: upcoming / past tabs, tag filter, paginated event cards                     | section | FS    | M     |
| LND-EVT-02 | Detail: banner, title, date and time, venue / online link, add to calendar (.ics) | section | FS    | S     |
| LND-EVT-03 | Detail: agenda and hosts                                                          | section | F     | S ⭐  |
| LND-EVT-04 | Detail: RSVP form (members one-click; guests name + email)                        | section | FS    | M     |
| LND-EVT-05 | Detail: share buttons + Open Graph image                                          | section | F     | XS ⭐ |

#### `LND-VOL`: Volunteer · route `/volunteer` · _needs design_

| ID         | Task                                                                                | Kind    | Layer | Size  |
| ---------- | ----------------------------------------------------------------------------------- | ------- | ----- | ----- |
| LND-VOL    | **Volunteer page (parent)**                                                         | page    | FS    | —     |
| LND-VOL-01 | Why volunteer (benefits, hours tracking, references)                                | section | F     | S ⭐  |
| LND-VOL-02 | How joining works: Register → Verify at a meetup → Slack → Pick a project (stepper) | section | F     | S ⭐  |
| LND-VOL-03 | Skills we need (from open project roles)                                            | section | FS    | S     |
| LND-VOL-04 | FAQ accordion                                                                       | section | F     | S ⭐  |
| LND-VOL-05 | CTA → `/register`                                                                   | section | F     | XS ⭐ |

#### `LND-CONTACT`: Contact Us · route `/contact` · _needs design_

| ID             | Task                                               | Kind    | Layer | Size |
| -------------- | -------------------------------------------------- | ------- | ----- | ---- |
| LND-CONTACT    | **Contact page (parent)**                          | page    | FS    | —    |
| LND-CONTACT-01 | Contact form (validation, honeypot, success state) | section | FS    | S    |
| LND-CONTACT-02 | Meetup location, map embed, social links           | section | F     | S ⭐ |

#### `LND-LEGAL`: Legal pages · routes `/code-of-conduct`, `/privacy`, `/intellectual-property`, `/nda`, `/membership-terms`

| ID           | Task                                                           | Kind | Layer | Size |
| ------------ | -------------------------------------------------------------- | ---- | ----- | ---- |
| LND-LEGAL-01 | Legal page template for the five agreements (content from CMS) | page | FS    | S ⭐ |

---

### 8.3 `AUTH`: Auth pages _(Milestone M2)_ · **shadcn** · fields: CTM's current Join Us form (5 steps) · layout reference: Rui `Reg-1/2/3.html`, `login.html`

#### `AUTH-UI`: Shared auth building blocks

| ID         | Task                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Kind    | Layer | Size |
| ---------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| AUTH-UI-01 | **Password field with live feedback** (D2): as the user types, a checklist ticks off each rule (8+ characters, uppercase, lowercase, number) in green or red, plus a strength meter; confirm-password shows match/mismatch; invalid fields use `data-invalid`/`aria-invalid` with a specific message; submit stays disabled until valid. Server enforces the same rules (`Password::min(8)->mixedCase()->numbers()->uncompromised()`). Reused in register, reset password and settings | feature | FS    | M    |
| AUTH-UI-02 | Field-level validation feedback pattern for all auth forms (valid/invalid states, messages on blur, server errors mapped to fields)                                                                                                                                                                                                                                                                                                                                                    | feature | F     | S    |

#### `AUTH-REG`: Register · route `/register`

| ID          | Task                                                                                                                                            | Kind    | Layer | Size |
| ----------- | ----------------------------------------------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| AUTH-REG    | **Registration flow (parent)**                                                                                                                  | page    | FS    | —    |
| AUTH-REG-01 | Five-step wizard: progress bar, back button, keeps answers between steps                                                                        | section | F     | S    |
| AUTH-REG-02 | Step 1, Personal information and account: first/last name, email, phone, address, password + confirm (`AUTH-UI-01`)                             | section | FS    | M    |
| AUTH-REG-03 | Step 2, Motivation and availability: how you'd contribute, extra time and meetup commitments, preferred times, hours per week, duration         | section | FS    | M    |
| AUTH-REG-04 | Step 3, Skills and experience: education, professional experience, top 3 skills (from the dictionary), previous volunteering                    | section | FS    | M    |
| AUTH-REG-07 | Step 4, Interests and preferences: what excites you about the mission, where you'd make the most impact (IT, Marketing, Governance, PMO, Other) | section | FS    | S    |
| AUTH-REG-08 | Step 5, Agreements: photo ID notice and the five acknowledgements (IP, Code of Conduct, Privacy, NDA, Membership Terms), submit                 | section | FS    | S    |
| AUTH-REG-05 | Success page: "Bring photo ID to the next Tuesday meetup", next meetup date, what happens next                                                  | section | F     | S ⭐ |
| AUTH-REG-06 | Backend: create the pending user, application answers, skills and agreement acceptances in one transaction; confirmation email; notify admins   | backend | B     | M 🔒 |

#### `AUTH-LOGIN`: Login and account states

| ID            | Task                                                                            | Kind    | Layer | Size  |
| ------------- | ------------------------------------------------------------------------------- | ------- | ----- | ----- |
| AUTH-LOGIN    | **Login and account states (parent)**                                           | page    | FS    | —     |
| AUTH-LOGIN-01 | Login page: email, password, remember device, links to reset and register       | section | F     | S ⭐  |
| AUTH-LOGIN-02 | Pending-verification screen ("Your account is pending in-person verification…") | section | F     | S ⭐  |
| AUTH-LOGIN-03 | Suspended / rejected account screen                                             | section | F     | XS ⭐ |
| AUTH-LOGIN-04 | Redirect after login to the intended URL (needed for QR check-in)               | feature | FS    | XS    |

#### `AUTH-PWD`: Password and email

| ID          | Task                                        | Kind | Layer | Size  |
| ----------- | ------------------------------------------- | ---- | ----- | ----- |
| AUTH-PWD-01 | Forgot password page                        | page | F     | S ⭐  |
| AUTH-PWD-02 | Reset password page (uses `AUTH-UI-01`)     | page | F     | S ⭐  |
| AUTH-PWD-03 | Verify email notice + resend                | page | F     | S ⭐  |
| AUTH-PWD-04 | Confirm password (before sensitive actions) | page | F     | XS ⭐ |

---

### 8.4 `MBR`: Member portal _(Milestones M4–M5)_ · **shadcn** · content reference: Rui `Profile.html`

#### `MBR-SHELL`: Member layout

| ID           | Task                                                                                                                        | Kind    | Layer | Size |
| ------------ | --------------------------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| MBR-SHELL-01 | Member layout: shadcn sidebar (collapses to sheet on mobile), top bar, user menu; shares building blocks with `AdminLayout` | section | F     | M    |

#### `MBR-DASH`: Dashboard · route `/member`

| ID          | Task                                                           | Kind    | Layer | Size |
| ----------- | -------------------------------------------------------------- | ------- | ----- | ---- |
| MBR-DASH    | **Member dashboard (parent)**                                  | page    | FS    | —    |
| MBR-DASH-01 | Welcome + account status + Slack join link                     | section | FS    | S ⭐ |
| MBR-DASH-02 | My hours summary (week / month / total) + "Start work session" | section | FS    | S    |
| MBR-DASH-03 | Upcoming events (with my RSVP status)                          | section | FS    | S    |
| MBR-DASH-04 | My projects and application statuses                           | section | FS    | S    |

#### `MBR-CHECKIN`: QR check-in · route `/c/{session}/{token}` → `/member/check-in/{session}`

| ID             | Task                                                                           | Kind    | Layer | Size |
| -------------- | ------------------------------------------------------------------------------ | ------- | ----- | ---- |
| MBR-CHECKIN    | **Check-in page (parent)**                                                     | page    | FS    | —    |
| MBR-CHECKIN-01 | Scan landing route: validate token, store intent, redirect via login if needed | feature | B     | S 🔒 |
| MBR-CHECKIN-02 | Confirm screen: session name, time, [Check in] button (large, mobile-first)    | section | FS    | S    |
| MBR-CHECKIN-03 | Checked-in state: live timer, [Check out] button                               | section | FS    | S    |
| MBR-CHECKIN-04 | Error states: expired code, window closed, account not active                  | section | F     | S ⭐ |
| MBR-CHECKIN-05 | Enter 6-digit code manually (fallback)                                         | section | FS    | S    |

#### `MBR-HOURS`: My Hours · route `/member/hours`

| ID           | Task                                                              | Kind    | Layer | Size |
| ------------ | ----------------------------------------------------------------- | ------- | ----- | ---- |
| MBR-HOURS    | **My hours page (parent)**                                        | page    | FS    | —    |
| MBR-HOURS-01 | Summary cards + chart (hours per week)                            | section | FS    | S    |
| MBR-HOURS-02 | History table: meetups + independent work, status badges, filters | section | FS    | M    |
| MBR-HOURS-03 | Start / stop work session timer (persistent across pages)         | feature | FS    | M    |
| MBR-HOURS-04 | Log past hours form (date, duration, project, description)        | section | FS    | S    |
| MBR-HOURS-05 | Edit / cancel pending entries                                     | feature | FS    | S    |
| MBR-HOURS-06 | Export my hours (CSV + PDF statement)                             | feature | FS    | M    |

#### `MBR-PROFILE`: Profile and skills · routes `/member/profile`, `/member/skills`

| ID             | Task                                                                                                             | Kind    | Layer | Size  |
| -------------- | ---------------------------------------------------------------------------------------------------------------- | ------- | ----- | ----- |
| MBR-PROFILE    | **Profile and skills pages (parent)**                                                                            | page    | FS    | —     |
| MBR-PROFILE-01 | Personal info form (name, phone, address, bio, links) and my volunteer details (availability, teams, experience) | section | FS    | M     |
| MBR-PROFILE-02 | Avatar upload and crop                                                                                           | section | FS    | S     |
| MBR-PROFILE-03 | Directory visibility (show me in the roster)                                                                     | section | FS    | XS ⭐ |
| MBR-PROFILE-04 | Skill cards grid (category, proficiency bar, tools, visibility switch)                                           | section | F     | S     |
| MBR-PROFILE-05 | Add / edit skill dialog (dictionary-only, proficiency, tools) + 12-card limit UI                                 | section | FS    | M     |
| MBR-PROFILE-06 | Visibility toggle saves instantly (optimistic update)                                                            | feature | FS    | S     |

#### `MBR-ROSTER`: Community roster · route `/member/roster`

| ID            | Task                                                  | Kind    | Layer | Size |
| ------------- | ----------------------------------------------------- | ------- | ----- | ---- |
| MBR-ROSTER    | **Roster page (parent)**                              | page    | FS    | —    |
| MBR-ROSTER-01 | Search + up to 3 skill tags (AND), URL-synced filters | section | FS    | M    |
| MBR-ROSTER-02 | Member card grid, server pagination 12 per page       | section | FS    | S    |
| MBR-ROSTER-03 | Member profile view (public skills, projects only)    | section | FS    | S    |

#### `MBR-PROJ`: Projects (member side) · routes `/member/projects`, `/member/explore`, `/member/lead/*`

| ID          | Task                                                                              | Kind    | Layer | Size |
| ----------- | --------------------------------------------------------------------------------- | ------- | ----- | ---- |
| MBR-PROJ    | **Member projects pages (parent)**                                                | page    | FS    | —    |
| MBR-PROJ-01 | My projects: cards with my role and status                                        | section | FS    | S ⭐ |
| MBR-PROJ-02 | Explore projects with open roles                                                  | section | FS    | S    |
| MBR-PROJ-03 | Apply dialog (message, role) + 3-active limit UI; my applications list (withdraw) | section | FS    | M    |
| MBR-PROJ-04 | Leader tools: edit my project's details                                           | section | FS    | M    |
| MBR-PROJ-05 | Leader tools: manage open roles (max 5)                                           | section | FS    | S    |
| MBR-PROJ-06 | Leader tools: review applications (accept → adds to team, decline)                | section | FS    | M    |

#### `MBR-MISC`: Playbook and settings

| ID              | Task                                                                                       | Kind | Layer | Size |
| --------------- | ------------------------------------------------------------------------------------------ | ---- | ----- | ---- |
| MBR-PLAYBOOK-01 | Playbook page: how we work (CMS content) + resource links (Slack, GitHub, Figma…)          | page | FS    | S ⭐ |
| MBR-SETTINGS-01 | Settings: language, email notifications, change password (`AUTH-UI-01`), delete my account | page | FS    | M    |

---

### 8.5 `ADM`: Admin console _(Milestones M3–M6)_ · shadcn · layout reference: Rui `admin.html`

#### `ADM-SHELL`: Admin layout

| ID           | Task                                                                                    | Kind    | Layer | Size |
| ------------ | --------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-SHELL-01 | shadcn sidebar (grouped nav with pending-count badges), top bar, breadcrumbs, dark mode | section | F     | M    |
| ADM-SHELL-02 | Reusable data table (server sorting, filtering, pagination via Inertia)                 | feature | FS    | M 🔒 |
| ADM-SHELL-03 | Command palette (⌘K) to jump to pages and members                                       | feature | F     | S    |

#### `ADM-DASH`: Dashboard · route `/admin`

| ID          | Task                                                                                                    | Kind    | Layer | Size |
| ----------- | ------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-DASH    | **Admin dashboard (parent)**                                                                            | page    | FS    | —    |
| ADM-DASH-01 | KPI cards: total members, pending verifications, monthly active users, active projects, upcoming events | section | FS    | S    |
| ADM-DASH-02 | Attendance and validated-hours trend charts (M4)                                                        | section | FS    | S    |
| ADM-DASH-03 | Skill distribution chart                                                                                | section | FS    | S    |
| ADM-DASH-04 | Pending actions list (verifications, hour approvals, applications, messages)                            | section | FS    | S    |

#### `ADM-MEM`: Members · route `/admin/members`

| ID         | Task                                                                                                      | Kind    | Layer | Size |
| ---------- | --------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-MEM    | **Members pages (parent)**                                                                                | page    | FS    | —    |
| ADM-MEM-01 | Members table: search, filters (status, skills, impact team, availability), quick filters                 | section | FS    | M    |
| ADM-MEM-02 | Member detail: profile, application answers, agreements, skills, hours, attendance, projects, admin notes | section | FS    | M    |
| ADM-MEM-03 | Actions: activate, suspend, change role, mark Slack invited                                               | feature | FS    | S    |
| ADM-MEM-04 | Export members CSV                                                                                        | feature | B     | S ⭐ |

#### `ADM-VER`: Verification queue · route `/admin/verifications`

| ID         | Task                                                               | Kind    | Layer | Size |
| ---------- | ------------------------------------------------------------------ | ------- | ----- | ---- |
| ADM-VER    | **Verification queue (parent)**                                    | page    | FS    | —    |
| ADM-VER-01 | Pending queue (oldest first) with each applicant's Join Us answers | section | FS    | S    |
| ADM-VER-02 | [Verify] / [Reject + reason] actions → status change, audit log    | feature | FS    | S 🔒 |
| ADM-VER-03 | Approval email (welcome + Slack link) and rejection email          | feature | B     | S    |
| ADM-VER-04 | "At the meetup" mobile mode: search name → verify in one tap       | section | FS    | S    |

#### `ADM-ATT`: Attendance and QR check-in · route `/admin/attendance`

| ID         | Task                                                                         | Kind    | Layer | Size |
| ---------- | ---------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-ATT    | **Attendance pages (parent)**                                                | page    | FS    | —    |
| ADM-ATT-01 | Sessions list (upcoming / past, attendee counts)                             | section | FS    | S    |
| ADM-ATT-02 | Create / edit session (+ "every Tuesday" quick template, link to event)      | section | FS    | M    |
| ADM-ATT-03 | **Live QR display**: full-screen, rotating QR + fallback code + live counter | section | FS    | M 🔒 |
| ADM-ATT-04 | Live attendee list (polling), manual add / remove / edit times               | section | FS    | M    |
| ADM-ATT-05 | Close session: summary, auto-checkout, final hours                           | feature | FS    | S    |

#### `ADM-HRS`: Volunteer hours · route `/admin/hours`

| ID         | Task                                                                             | Kind    | Layer | Size |
| ---------- | -------------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-HRS    | **Hours pages (parent)**                                                         | page    | FS    | —    |
| ADM-HRS-01 | Pending approvals queue (filters: member, project, date)                         | section | FS    | M    |
| ADM-HRS-02 | Approve / adjust & approve / reject with note; bulk approve; member notification | feature | FS    | M    |
| ADM-HRS-03 | Reports: by member / project / session / period + CSV export                     | section | FS    | M    |

#### `ADM-EVT`: Events · route `/admin/events`

| ID         | Task                                                                                             | Kind    | Layer | Size |
| ---------- | ------------------------------------------------------------------------------------------------ | ------- | ----- | ---- |
| ADM-EVT    | **Events admin (parent)**                                                                        | page    | FS    | —    |
| ADM-EVT-01 | Events table (status, date, RSVPs)                                                               | section | FS    | S    |
| ADM-EVT-02 | Create / edit event form: EN/FR fields, banner, venue/online, agenda, hosts, tags, draft/publish | section | FS    | L    |
| ADM-EVT-03 | RSVP list + CSV export                                                                           | section | FS    | S    |

#### `ADM-PROJ`: Projects · route `/admin/projects`

| ID          | Task                                                                | Kind    | Layer | Size |
| ----------- | ------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-PROJ    | **Projects admin (parent)**                                         | page    | FS    | —    |
| ADM-PROJ-01 | Projects table                                                      | section | FS    | S    |
| ADM-PROJ-02 | Create / edit project: details, cover, links, status, featured flag | section | FS    | M    |
| ADM-PROJ-03 | Team and leaders management; applications overview                  | section | FS    | M    |

#### `ADM-CMS`: Website content · route `/admin/content`

| ID         | Task                                                                                                                                                       | Kind    | Layer | Size |
| ---------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ------- | ----- | ---- |
| ADM-CMS    | **CMS (parent)**                                                                                                                                           | page    | FS    | —    |
| ADM-CMS-01 | Pages and globals list (status, draft changes)                                                                                                             | section | FS    | S    |
| ADM-CMS-02 | Path-based document editor generated from the schema (`/admin/content/{document}/{path}`): EN/FR tabs, hide/reorder sections, CRUD/reorder/hide list items | section | FS    | L 🔒 |
| ADM-CMS-03 | Draft preview, publish and discard                                                                                                                         | feature | FS    | M    |
| ADM-CMS-04 | Image and video fields with the media library (≤5MB images; embed or mp4 ≤20MB)                                                                            | section | FS    | M    |
| ADM-CMS-05 | Site settings global in the editor                                                                                                                         | section | FS    | S    |
| ADM-CMS-06 | Announcement banner global with live preview                                                                                                               | section | FS    | S ⭐ |

#### `ADM-LIB`: Media, skills, messages

| ID           | Task                                                                                                   | Kind | Layer | Size |
| ------------ | ------------------------------------------------------------------------------------------------------ | ---- | ----- | ---- |
| ADM-MEDIA-01 | Media library as the **Media tab of `/admin/content`**: grid, upload, alt text EN/FR, delete if unused | page | FS    | M    |
| ADM-SKILL-01 | Skill dictionary: categories and skills CRUD, merge duplicates                                         | page | FS    | M    |
| ADM-MSG-01   | Contact inbox: list, read / archive, reply by email                                                    | page | FS    | S    |

#### `ADM-SET`: Settings · route `/admin/settings`

| ID         | Task                                                                                | Kind    | Layer | Size  |
| ---------- | ----------------------------------------------------------------------------------- | ------- | ----- | ----- |
| ADM-SET-01 | Site settings card linking to the `site` global editor                              | section | FS    | XS ⭐ |
| ADM-SET-02 | Admins and roles management                                                         | section | FS    | S 🔒  |
| ADM-SET-03 | Audit log viewer (filter by actor, action, date)                                    | section | FS    | S     |
| ADM-SET-04 | System health: app version, queue, failed jobs, storage, last backup                | section | FS    | S     |
| ADM-SET-05 | Email previews: every email the platform sends, in EN and FR (requested 2026-10-27) | section | FS    | S     |

---

### 8.6 `DSN`: Design and content _(runs alongside each milestone)_

| ID     | Task                                                                                                                        | Kind    | Size  |
| ------ | --------------------------------------------------------------------------------------------------------------------------- | ------- | ----- |
| DSN-01 | Landing style guide from Rui's prototype (colors, type scale, spacing, buttons, cards)                                      | design  | S     |
| DSN-02 | Landing designs: About, Projects (list + detail), Events (list + detail), Volunteer, Contact                                | design  | L     |
| DSN-03 | Auth wireframes from shadcn blocks (5-step registration, login, pending, reset)                                             | design  | S     |
| DSN-04 | Member portal wireframes from shadcn blocks (dashboard, check-in mobile screens, hours, roster, projects)                   | design  | M     |
| DSN-09 | App theme: pick CTM `--primary` and shadcn tokens (light/dark), checked for contrast                                        | design  | XS ⭐ |
| DSN-05 | Collect photos and videos (with consent), logo files, OG image                                                              | content | M     |
| DSN-06 | Final English copy for all landing pages and emails                                                                         | content | M     |
| DSN-07 | French translation pass (landing, auth, member, emails)                                                                     | content | M     |
| DSN-08 | Legal texts: Code of Conduct, Privacy Policy, Intellectual Property, NDA, Membership Terms (collect CTM's current versions) | content | M     |

---

## 9. Milestones

| #      | Milestone               | Goal / exit criteria                                                                                                                     | Main codes                                                                                                                                       |
| ------ | ----------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| **M0** | **Foundation** ✅       | Repo, CI, layouts, i18n, route map: **done** (§8.0). Remaining: theme tuning, style guide, error pages, French framework strings         | `DSN-01`, `DSN-09`, `PLT-APP-11`, `PLT-APP-15`                                                                                                   |
| **M1** | **Public website**      | All landing pages live with CMS-ready content, EN/FR, responsive                                                                         | `LND-*` (except `LND-HOME-05`), `DATA-CMS-01/02/04/05`, `DATA-EVT-*`, `DATA-PROJ-01`, `DATA-MSG-01`, `PLT-APP-12/18`, `DSN-02/05/06`             |
| **M2** | **Join & sign in**      | Visitors can register, pending accounts only see their status, password reset works                                                      | `AUTH-*`, `PLT-AUTH-*`, `PLT-APP-10/17`, `DATA-USER-01/02`, `DATA-SKILL-01`, `DSN-03`                                                            |
| **M3** | **Admin core**          | Admins verify members and manage members, events, projects, skills and messages, and **edit the website in the CMS editor** (with media) | `ADM-SHELL/DASH/MEM/VER/EVT/PROJ`, `ADM-CMS-*`, `ADM-MEDIA-01`, `ADM-SKILL-01`, `ADM-MSG-01`, `DATA-SLACK-01`, `DATA-CMS-03`, `PLT-APP-09/13/16` |
| **M4** | **Check-in & hours** ⭐ | First real Tuesday meetup run with QR check-in; self-logged hours approved by admins                                                     | `DATA-ATT-*`, `DATA-HRS-*`, `MBR-SHELL/CHECKIN/HOURS/DASH`, `ADM-ATT/HRS`, `ADM-DASH-02`, `LND-HOME-05`, `DSN-04`                                |
| **M5** | **Member community**    | Profiles, skills, roster, project applications and leader tools                                                                          | `MBR-PROFILE/ROSTER/PROJ`, `MBR-PLAYBOOK-01`, `MBR-SETTINGS-01`, `MBR-DASH-04`, `DATA-SKILL-02`, `DATA-PROJ-02`, `PLT-APP-08`                    |
| **M6** | **Launch**              | Legal texts; French complete; settings pages; production launch                                                                          | `ADM-SET-*`, `DSN-07/08`, `PLT-CI-02/03`                                                                                                         |

Milestones can overlap: frontend volunteers can work on M1 sections while the core team works on M2 and M3 backend.

---

## 10. Contribution workflow

The full guide is **[CONTRIBUTING.md](../CONTRIBUTING.md)**. In short:

1. **Pick** an issue in _Ready_ (start with 🌱 _Good first issues_), comment to get assigned. One active issue per person.
2. **Branch** `<kind>/<ID>-<short-name>`, e.g. `section/LND-HOME-02-volunteer-cta`.
3. **Commit** `feat(LND-HOME-02): add volunteer CTA section`.
4. **PR** titled `[LND-HOME-02] Home › Volunteer CTA section`, with `Closes #<issue>` and screenshots.
5. **Done** = acceptance criteria met, CI green, EN + FR strings, responsive and accessible, server rules tested, one approving review.

---

## 11. Decisions

Decided by the technical lead on 2026-10-19. Change one only by opening a `kind:spike` issue with the reason.

| #   | Decision                                                                  | Outcome                                                                                                                                                                                                                                                                                                                                                                                                      |
| --- | ------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| D1  | Online ID verification (ID upload + facial match from the original brief) | ✅ **Out of scope for v1.** Verification happens in person at meetups; **no ID images are stored**. Revisit after launch.                                                                                                                                                                                                                                                                                    |
| D2  | Password policy                                                           | ✅ Min 8 characters with uppercase, lowercase and a number, plus Laravel's `uncompromised()` check. **The UI shows live feedback** as the user types (rule checklist, strength meter, valid/invalid field states): see `AUTH-UI-01`.                                                                                                                                                                         |
| D3  | Database                                                                  | ✅ Not fixed yet. Contributors use whichever they prefer locally (SQLite is the default in `.env.example`; MySQL and PostgreSQL work too). **Code must stay database-agnostic**: Eloquent/query builder only, no engine-specific SQL. CI runs on SQLite.                                                                                                                                                     |
| D4  | Hosting                                                                   | 🚧 **Staging** (approved 2026-11-10): self-hosted [Coolify](https://coolify.io), PostgreSQL, Mailpit as the test inbox. The app ships as a Docker image built on [`serversideup/php`](https://serversideup.net/open-source/docker-php/) (`Dockerfile`, `compose.deploy.yaml`; see README › Deployment). **Production** is decided later and still blocks `PLT-CI-03`.                                        |
| D5  | GitHub location                                                           | ✅ Org [Civic-Tech-Moncton](https://github.com/Civic-Tech-Moncton), repo [website](https://github.com/Civic-Tech-Moncton/website), board [Project #4](https://github.com/orgs/Civic-Tech-Moncton/projects/4/).                                                                                                                                                                                               |
| D6  | Slack onboarding                                                          | ✅ v1: Slack invite link in the approval email + "invited" flag on the member (`DATA-SLACK-01`). Slack API automation is a later idea.                                                                                                                                                                                                                                                                       |
| D7  | AI agent guidelines in repo                                               | ✅ Committed (`AGENTS.md`, `CLAUDE.md`, Boost skills, `.ai/guidelines/`).                                                                                                                                                                                                                                                                                                                                    |
| D8  | Can pending members check in at their first meetup?                       | ✅ No. They're verified at the meetup first (`ADM-VER-04` makes it one tap), then they check in.                                                                                                                                                                                                                                                                                                             |
| D9  | Check-in location check                                                   | 💡 Idea only; **not part of v1** and no tasks are planned for it.                                                                                                                                                                                                                                                                                                                                            |
| D10 | License                                                                   | ✅ MIT.                                                                                                                                                                                                                                                                                                                                                                                                      |
| D11 | CMS approach                                                              | ✅ Pages and globals are schema-driven CMS documents defined in PHP (fields, nested groups, reusable types, lists, sections) with generated TypeScript types. Editors edit fields in **EN/FR**, **hide and reorder sections**, and **add / edit / remove / reorder / hide list items**. No page builder: new section types are a code change. Projects, events, skills and members stay in their own tables. |
| D12 | Public hours counter                                                      | ✅ Approved hours only, as an aggregate total (no individual names).                                                                                                                                                                                                                                                                                                                                         |
| D13 | Join Us form fields                                                       | ✅ Registration follows CTM's current 5-step Join Us form (`AUTH-REG`), plus a **password** in step 1 so members can sign in.                                                                                                                                                                                                                                                                                |
| D14 | Skills at registration                                                    | ✅ "Top three skills" is a pick of 1–3 from the skill dictionary (not free text); members can add up to 12 later in their profile.                                                                                                                                                                                                                                                                           |
| D15 | Availability and commitment                                               | ✅ Availability is a number of hours per week (1–40); commitment duration is Short-term / Long-term / Not sure.                                                                                                                                                                                                                                                                                              |
| D16 | Phone and address                                                         | ✅ Required at registration, visible to organizers only, never in roster or public data; covered by the privacy statement.                                                                                                                                                                                                                                                                                   |
| D17 | Legal documents                                                           | ✅ Members accept five documents (IP, Code of Conduct, Privacy, NDA, Membership Terms), recorded per version. CTM's existing versions are collected and moved into the CMS (`DSN-08`).                                                                                                                                                                                                                       |
| D18 | CMS editor libraries                                                      | ✅ Approved 2026-10-26: **Tiptap** (`@tiptap/react`, `@tiptap/starter-kit`, `@tiptap/markdown`, `@tiptap/pm`, pinned) for Markdown fields, edited as rich text and stored as Markdown; **dnd-kit** (`@dnd-kit/core`, `sortable`, `modifiers`, `utilities`) for drag-to-reorder of sections and list items, with keyboard support.                                                                            |
| D19 | Pending members at sign-in                                                | ✅ Decided 2026-11-17: pending members **can sign in**, but only see their status screen (email confirmed or not, with a resend link; what to bring to the meetup; sign out). Every member and admin route still requires an active account. Suspended and rejected accounts stay signed out. Admins land on the admin console after sign-in.                                                                |
