#!/usr/bin/env node
/**
 * Create or update the repository's GitHub labels from .github/labels.json.
 * Requires the GitHub CLI (`gh`) signed in with access to the repository.
 *
 *   node scripts/sync-labels.mjs            # create/update labels
 *   node scripts/sync-labels.mjs --prune    # also delete labels not in the file
 */
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

const repo = process.env.REPO ?? 'Civic-Tech-Moncton/website';
const prune = process.argv.includes('--prune');
const labels = JSON.parse(
    readFileSync(new URL('../.github/labels.json', import.meta.url), 'utf8'),
);

const gh = (...args) =>
    execFileSync('gh', [...args, '--repo', repo], { encoding: 'utf8' });

for (const { name, color, description } of labels) {
    gh(
        'label',
        'create',
        name,
        '--color',
        color,
        '--description',
        description,
        '--force',
    );
    console.log(`✓ ${name}`);
}

if (prune) {
    const wanted = new Set(labels.map((label) => label.name));
    const existing = JSON.parse(
        gh('label', 'list', '--limit', '500', '--json', 'name'),
    );

    for (const { name } of existing) {
        if (!wanted.has(name)) {
            gh('label', 'delete', name, '--yes');
            console.log(`✗ ${name}`);
        }
    }
}
