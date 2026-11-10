<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Seeder;

/**
 * The skill dictionary from the brief, in English and French (DATA-SKILL-01).
 * Safe to run on every deploy: missing categories and skills are created by
 * slug, and rows that already exist are never changed, so admins' edits stay
 * (ADM-SKILL-01).
 */
class SkillSeeder extends Seeder
{
    /**
     * @var array<string, array{name: array{en: string, fr: string}, skills: array<string, array{en: string, fr: string}>}>
     */
    public const array TAXONOMY = [
        'tech-development' => [
            'name' => ['en' => 'Tech & Development', 'fr' => 'Technologie et développement'],
            'skills' => [
                'frontend-dev' => ['en' => 'Frontend Dev', 'fr' => 'Développement frontend'],
                'backend-dev' => ['en' => 'Backend Dev', 'fr' => 'Développement backend'],
                'cloud-infra' => ['en' => 'Cloud & Infra', 'fr' => 'Infonuagique et infrastructure'],
                'data-analytics' => ['en' => 'Data Analytics', 'fr' => 'Analyse de données'],
            ],
        ],
        'design' => [
            'name' => ['en' => 'Design', 'fr' => 'Design'],
            'skills' => [
                'ui-ux-design' => ['en' => 'UI/UX Design', 'fr' => 'Design UI/UX'],
                'graphic-design' => ['en' => 'Graphic Design', 'fr' => 'Design graphique'],
            ],
        ],
        'management-outreach' => [
            'name' => ['en' => 'Management & Outreach', 'fr' => 'Gestion et rayonnement'],
            'skills' => [
                'project-management' => ['en' => 'Project Management', 'fr' => 'Gestion de projet'],
                'copywriting' => ['en' => 'Copywriting', 'fr' => 'Rédaction'],
                'community-outreach' => ['en' => 'Community Outreach', 'fr' => 'Rayonnement communautaire'],
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryOrder = 0;

        foreach (self::TAXONOMY as $categorySlug => $category) {
            $model = SkillCategory::query()->firstOrCreate(
                ['slug' => $categorySlug],
                ['name' => $category['name'], 'sort_order' => $categoryOrder++],
            );

            $skillOrder = 0;

            foreach ($category['skills'] as $skillSlug => $name) {
                Skill::query()->firstOrCreate(
                    ['slug' => $skillSlug],
                    ['skill_category_id' => $model->id, 'name' => $name, 'sort_order' => $skillOrder++],
                );
            }
        }
    }
}
