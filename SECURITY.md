# Security Policy

This platform stores personal information about our volunteers (names, emails, skills, attendance and hours), so we take security reports seriously.

## Reporting a vulnerability

**Please don't open a public issue.** Instead, report it privately through GitHub:

1. Go to the repository's **Security** tab.
2. Click **Report a vulnerability**.
3. Describe the problem, how to reproduce it, and its possible impact.

If you don't see that button (it's only available once the repository is public), send a private message to a maintainer listed in [`.github/CODEOWNERS`](.github/CODEOWNERS) in the CTM Slack instead.

A maintainer will acknowledge the report within a few days and keep you updated until it's fixed. Please give us reasonable time to fix the issue before disclosing it publicly.

## Supported versions

Only the latest code on `main` (and whatever is deployed from it) receives security fixes.

## For contributors

- Never commit secrets (`.env`, API keys, tokens). Use `.env.example` for new settings.
- Never commit real member data, even in seeders or tests. Use factories and fake data.
- Changes to authentication, authorization, check-in tokens or personal data (🔒 tasks in the plan) need a core-team review.
