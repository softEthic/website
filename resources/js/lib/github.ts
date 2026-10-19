export const GITHUB_REPO_URL = 'https://github.com/Civic-Tech-Moncton/website';

/**
 * Link to the GitHub issue(s) for a task ID from docs/PROJECT_PLAN.md,
 * e.g. `LND-HOME-01`. Issues are titled `[LND-HOME-01] …`.
 */
export function taskUrl(task: string): string {
    const query = `is:issue "[${task}]"`;

    return `${GITHUB_REPO_URL}/issues?q=${encodeURIComponent(query)}`;
}
