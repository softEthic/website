# Civic Tech Moncton Website

Open-source volunteer project. Read `docs/PROJECT_PLAN.md` (what we build and the task IDs) and `docs/CONVENTIONS.md` (how code is organized) before making changes.

## Areas and styling

- Four areas, each with a page folder and a layout chosen automatically in `resources/js/app.tsx`: `pages/landing` → `PublicLayout`, `pages/auth` → `AuthLayout`, `pages/member` → `MemberLayout`, `pages/admin` → `AdminLayout`.
- **Landing** uses Rui's custom design (`components/landing/`, tokens `ctm-navy`, `ctm-sky`, `font-display`, `font-lato`, `tide-bg`). Never use landing components in other areas.
- **Auth, Member and Admin** use shadcn/ui only (`components/ui/`, compositions in `components/app/`). Follow the shadcn rules: semantic tokens, `FieldGroup`/`Field` for forms, `gap-*` instead of `space-*`, Base UI `render` prop instead of `asChild`. Add components with `pnpm dlx shadcn@latest add <name>` and make sure imports use `@/lib/utils`.
- Icons: `@tabler/icons-react` everywhere.
- For shadcn work, use the **shadcn MCP server** (configured in `.mcp.json`, `.codex/config.toml`, `opencode.json`, `.factory/mcp.json`) to search, view and add registry components, the **shadcn skill** (`.claude/skills/shadcn`, `.agents/skills/shadcn`), and the docs index at https://ui.shadcn.com/llms.txt. Check a component's docs before using it.

## Rules

- Before writing or specifying anything that touches Laravel, Inertia, Fortify, Pest, Wayfinder or Tailwind, look it up with `search-docs` and implement the documented way. Never improvise an API from memory. Generate classes with `php artisan make:* --no-interaction` and publish framework files with their documented commands.

- Every user-facing string goes through `useTranslation().t('group.key')` and must exist in both `lang/en/*.php` and `lang/fr/*.php` (a test checks the keys match). New groups must be added to `App\Support\Translations::FRONTEND_GROUPS`.
- Use Wayfinder route functions (`@/routes/...`) for URLs; never hard-code paths.
- Business rules (limits, statuses, permissions) are enforced on the server with a Pest test. Client validation is UX only.
- Member data (`User`): never mass-assign or expose statuses, role, phone, address or rejection reason; change statuses in a dedicated action with `forceFill()` + `Audit::record()` and a test (see `docs/CONVENTIONS.md` › Work with members).
- Code must stay database-agnostic (SQLite, MySQL and PostgreSQL): Eloquent / query builder only.
- Placeholder pages and sections reference their task ID (e.g. `LND-HOME-02`). When building one, replace the placeholder and keep the ID in the commit message: `feat(LND-HOME-02): …`.
- Use pnpm (not npm or yarn).
