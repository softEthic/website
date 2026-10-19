# Contributing

Thanks for helping build the Civic Tech Moncton website! This guide covers how to pick up work and get it merged. New to the codebase? Read [README](README.md) to get it running, then [docs/CONVENTIONS.md](docs/CONVENTIONS.md) for where code goes.

By taking part you agree to follow our [Code of Conduct](CODE_OF_CONDUCT.md).

## 1. How tasks are organized

Every task comes from [docs/PROJECT_PLAN.md](docs/PROJECT_PLAN.md) and has an **ID** that shows where it belongs:

```
Area  →  Page        →  Section / Feature
LND      LND-HOME       LND-HOME-02  Volunteer CTA section
ADM      ADM-ATT        ADM-ATT-03   Live QR display screen
```

| Code   | Area                                             |
| ------ | ------------------------------------------------ |
| `LND`  | Landing (public website, Rui's design)           |
| `AUTH` | Register, login, password (shadcn)               |
| `MBR`  | Member portal (shadcn)                           |
| `ADM`  | Admin console (shadcn)                           |
| `DATA` | Backend models and rules shared by several pages |
| `PLT`  | Platform: tooling, infrastructure                |
| `DSN`  | Design and content                               |

- A **page issue** (`kind:page`) is the parent; its **sections** are sub-issues you can pick independently.
- Labels tell you more: `area:*` (which part of the site), `page:*` (which page), `kind:*` (section, feature, backend…), `layer:*` (frontend/backend), `size:*` (XS < 2h, S = an evening, M = 2–3 evenings, L = a week).
- `kind:spike` means **research**: investigate for a fixed time and post a recommendation, not code.
- In the code, unbuilt pages and sections show their task ID and link to the issue.

## 2. Pick a task

1. Open the [project board](https://github.com/orgs/Civic-Tech-Moncton/projects/4/) and look in **Ready**. First time? Filter by `good first issue`.
2. Comment **"I'd like to take this"**. A maintainer assigns you. Please wait for the assignment so two people don't do the same work.
3. **One active task at a time.** If you get stuck or busy, say so in the issue; unassigning is completely fine.

Issues marked 🔒 in the plan (security or architecture) are for the core team, but questions and reviews are welcome.

## 3. Branch, commit, PR

**Branch** from `main`:

```
<kind>/<ID>-<short-name>
section/LND-HOME-02-volunteer-cta
backend/DATA-ATT-02-qr-tokens
fix/MBR-HOURS-02-totals-rounding
```

**Commits** use [Conventional Commits](https://www.conventionalcommits.org/) with the task ID as the scope:

```
feat(LND-HOME-02): add volunteer CTA section
fix(MBR-HOURS-02): round totals to 5 minutes
test(DATA-ATT-03): cover check-in window edges
```

**Pull request:**

- Title: `[LND-HOME-02] Home › Volunteer CTA section`
- Body: `Closes #<issue number>`, what changed, and **screenshots (mobile + desktop)** for any UI.
- Open it as a **draft** early if you want feedback.

## 4. Definition of done

Before asking for review, check:

- [ ] The issue's acceptance criteria are met
- [ ] `composer ci:check` passes locally (same as CI)
- [ ] No hard-coded text: strings are in `lang/en` **and** `lang/fr`. If you can't translate, copy the English text and add `// TODO-FR` next to the key
- [ ] Works on mobile and desktop, usable with the keyboard
- [ ] Server rules (limits, permissions, statuses) have Pest tests
- [ ] Landing work follows Rui's design; Auth, Member and Admin use shadcn components only

Every PR needs **one approving review** and green CI. 🔒 tasks need a core-team review.

## 5. Reporting bugs and ideas

- **Bug:** open an issue with the _Bug report_ template.
- **Idea or new feature:** open a discussion in Slack or an issue. New features are added to the plan first so they get an ID.
- **Security issue:** don't open a public issue; see [SECURITY.md](SECURITY.md).

## 6. Getting help

Ask in the issue, in the CTM Slack, or at a Tuesday meetup. Nobody expects you to know everything; questions make the project better.
